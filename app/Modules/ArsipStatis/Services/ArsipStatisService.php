<?php

namespace App\Modules\ArsipStatis\Services;

use App\Jobs\DeleteOpenSearchDocumentJob;
use App\Jobs\IndexOpenSearchJob;
use App\Models\Arsip;
use App\Models\ArsipFile;
use App\Models\KlasifikasiArsip;
use App\Models\Unit;
use App\Modules\ArsipDinamis\DTOs\ArsipData;
use App\Modules\ArsipStatis\Repositories\ArsipStatisRepository;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\Activitylog\Models\Activity;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ArsipStatisService
{
    public function __construct(private readonly ArsipStatisRepository $arsips) {}

    public function paginate(array $filters = []): LengthAwarePaginator
    {
        return $this->arsips->paginate($filters, (int) ($filters['per_page'] ?? 10));
    }

    public function create(ArsipData $data): Arsip
    {
        $arsip = DB::transaction(function () use ($data): Arsip {
            $attributes = $data->attributes();
            $attributes['uuid'] = (string) Str::uuid();
            $attributes['created_by'] = auth()->id();
            $attributes['tipe_arsip'] = 'STATIS';
            $attributes['nomor_arsip'] = $this->generateNomorArsip($data->unitId);
            $attributes['retensi_due_at'] = $this->calculateRetentionDueAt(
                $data->klasifikasiArsipId,
                $data->tanggalSurat,
                $data->tanggalTerima,
            );
            $attributes['ocr_status'] = 'PENDING';

            $arsip = $this->arsips->create($attributes);
            $this->audit($arsip, 'created', 'Create Arsip Statis');

            if ($this->klasifikasiHasRetention($attributes['klasifikasi_arsip_id'])) {
                app(\App\Modules\Retensi\Services\RetensiService::class)->createForArsip($arsip);
            }

            return $arsip;
        });

        IndexOpenSearchJob::dispatch($arsip->id)->onQueue('indexing');

        return $arsip;
    }

    public function update(Arsip $arsip, ArsipData $data): Arsip
    {
        $updated = DB::transaction(function () use ($arsip, $data): Arsip {
            $attributes = $data->attributes();
            $attributes['tipe_arsip'] = 'STATIS';
            $attributes['retensi_due_at'] = $this->calculateRetentionDueAt(
                $data->klasifikasiArsipId,
                $data->tanggalSurat,
                $data->tanggalTerima,
            );

            $updated = $this->arsips->update($this->arsips->findStaticOrFail($arsip), $attributes);
            $this->audit($updated, 'updated', 'Update Arsip Statis');

            return $updated;
        });

        IndexOpenSearchJob::dispatch($updated->id)->onQueue('indexing');

        return $updated;
    }

    public function delete(Arsip $arsip): void
    {
        DB::transaction(function () use ($arsip): void {
            $statis = $this->arsips->findStaticOrFail($arsip);
            $this->arsips->delete($statis);
            $this->audit($statis, 'deleted', 'Delete Arsip Statis');
        });

        DeleteOpenSearchDocumentJob::dispatch($arsip->id)->onQueue('indexing');
    }

    public function restore(int $id): Arsip
    {
        return DB::transaction(function () use ($id): Arsip {
            $arsip = $this->arsips->restore($id);
            $this->audit($arsip, 'restored', 'Restore Arsip Statis');

            return $arsip;
        });
    }

    public function detail(Arsip $arsip): Arsip
    {
        $statis = $this->arsips->findStaticOrFail($arsip);

        return $statis->load([
            'unit:id,kode,nama',
            'klasifikasiArsip.jadwalRetensi:id,kode,nama,retensi_aktif_tahun,retensi_inaktif_tahun,nasib_akhir',
            'creator:id,name,email',
            'files' => fn ($query) => $query->with('uploader:id,name')->latest(),
            'versions' => fn ($query) => $query->with(['file:id,original_name', 'creator:id,name'])->latest('version_number'),
        ]);
    }

    public function download(ArsipFile $file): StreamedResponse
    {
        abort_unless($file->arsip?->tipe_arsip === 'STATIS', 404);

        activity('arsip-statis')
            ->performedOn($file->arsip)
            ->causedBy(auth()->user())
            ->event('file_downloaded')
            ->log('Download File Arsip Statis');

        return Storage::disk($file->disk)->download($file->path, $file->original_name);
    }

    public function auditTrail(Arsip $arsip): array
    {
        return Activity::query()
            ->where('subject_type', $arsip::class)
            ->where('subject_id', $arsip->id)
            ->with('causer:id,name')
            ->latest()
            ->limit(25)
            ->get()
            ->map(fn (Activity $activity): array => [
                'id' => $activity->id,
                'event' => $activity->event,
                'description' => $activity->description,
                'causer' => $activity->causer?->name,
                'created_at' => $activity->created_at?->toDateTimeString(),
            ])
            ->all();
    }

    public function unitOptions(): array
    {
        return Unit::query()
            ->where('status', 'active')
            ->orderBy('kode')
            ->get(['id', 'kode', 'nama'])
            ->map(fn (Unit $unit): array => ['label' => "{$unit->kode} - {$unit->nama}", 'value' => $unit->id])
            ->all();
    }

    public function klasifikasiOptions(): array
    {
        return KlasifikasiArsip::query()
            ->with('jadwalRetensi:id,kode,nama,retensi_aktif_tahun,retensi_inaktif_tahun,nasib_akhir')
            ->where('status', 'active')
            ->orderBy('kode')
            ->get(['id', 'kode', 'nama', 'jadwal_retensi_id'])
            ->map(fn (KlasifikasiArsip $klasifikasi): array => [
                'label' => "{$klasifikasi->kode} - {$klasifikasi->nama}",
                'value' => $klasifikasi->id,
                'retensi' => $klasifikasi->jadwalRetensi,
            ])
            ->all();
    }

    public function options(): array
    {
        return [
            'statuses' => [
                ['label' => 'Aktif', 'value' => 'AKTIF'],
                ['label' => 'Inaktif', 'value' => 'INAKTIF'],
                ['label' => 'Terindeks', 'value' => 'TERINDEKS'],
            ],
            'accessLevels' => [
                ['label' => 'Publik', 'value' => 'PUBLIK'],
                ['label' => 'Internal', 'value' => 'INTERNAL'],
                ['label' => 'Rahasia', 'value' => 'RAHASIA'],
                ['label' => 'Sangat Rahasia', 'value' => 'SANGAT_RAHASIA'],
            ],
            'types' => [
                ['label' => 'Statis', 'value' => 'STATIS'],
            ],
        ];
    }

    private function generateNomorArsip(int $unitId): string
    {
        $unit = Unit::query()->findOrFail($unitId);
        $date = now();
        $prefix = sprintf('STATIS/%s/%s/%s/', Str::upper($unit->kode), $date->format('Y'), $date->format('m'));
        $number = $this->arsips->nextNumberForPrefix($prefix);

        return $prefix.str_pad((string) $number, 6, '0', STR_PAD_LEFT);
    }

    private function calculateRetentionDueAt(int $klasifikasiId, ?string $tanggalSurat, ?string $tanggalTerima): ?string
    {
        $klasifikasi = KlasifikasiArsip::query()
            ->with('jadwalRetensi')
            ->findOrFail($klasifikasiId);

        if (! $klasifikasi->jadwalRetensi) {
            return null;
        }

        $baseDate = CarbonImmutable::parse($tanggalSurat ?: $tanggalTerima ?: now());

        return $baseDate
            ->addYears($klasifikasi->jadwalRetensi->totalRetensiTahun())
            ->toDateString();
    }

    private function klasifikasiHasRetention(int $klasifikasiId): bool
    {
        return KlasifikasiArsip::query()
            ->whereKey($klasifikasiId)
            ->whereNotNull('jadwal_retensi_id')
            ->exists();
    }

    private function audit(Arsip $arsip, string $event, string $message): void
    {
        activity('arsip-statis')
            ->performedOn($arsip)
            ->causedBy(auth()->user())
            ->event($event)
            ->log($message);
    }
}
