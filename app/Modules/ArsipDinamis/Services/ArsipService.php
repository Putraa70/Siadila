<?php

namespace App\Modules\ArsipDinamis\Services;

use App\Jobs\DeleteOpenSearchDocumentJob;
use App\Jobs\IndexOpenSearchJob;
use App\Models\Arsip;
use App\Models\KlasifikasiArsip;
use App\Models\Unit;
use App\Modules\ArsipDinamis\DTOs\ArsipData;
use App\Modules\ArsipDinamis\Repositories\ArsipRepository;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Spatie\Activitylog\Models\Activity;

class ArsipService
{
    public function __construct(private readonly ArsipRepository $arsips) {}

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
            $attributes['nomor_arsip'] = $this->generateNomorArsip($data->unitId);
            $attributes['retensi_due_at'] = $this->calculateRetentionDueAt(
                $data->klasifikasiArsipId,
                $data->tanggalSurat,
                $data->tanggalTerima,
            );
            $attributes['ocr_status'] = 'PENDING';

            $arsip = $this->arsips->create($attributes);
            $this->audit($arsip, 'created', 'Create Arsip Dinamis');

            // generate Retensi record for this arsip if klasifikasi has jadwal
            $kl = KlasifikasiArsip::query()->with('jadwalRetensi')->find($attributes['klasifikasi_arsip_id']);
            if ($kl && $kl->jadwalRetensi) {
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
            $attributes['retensi_due_at'] = $this->calculateRetentionDueAt(
                $data->klasifikasiArsipId,
                $data->tanggalSurat,
                $data->tanggalTerima,
            );

            $updated = $this->arsips->update($arsip, $attributes);
            $this->audit($updated, 'updated', 'Update Arsip Dinamis');

            return $updated;
        });

        IndexOpenSearchJob::dispatch($updated->id)->onQueue('indexing');

        return $updated;
    }

    public function delete(Arsip $arsip): void
    {
        DB::transaction(function () use ($arsip): void {
            $this->arsips->delete($arsip);
            $this->audit($arsip, 'deleted', 'Delete Arsip Dinamis');
        });

        DeleteOpenSearchDocumentJob::dispatch($arsip->id)->onQueue('indexing');
    }

    public function restore(int $id): Arsip
    {
        return DB::transaction(function () use ($id): Arsip {
            $arsip = $this->arsips->restore($id);
            $this->audit($arsip, 'restored', 'Restore Arsip Dinamis');

            return $arsip;
        });
    }

    public function detail(Arsip $arsip): Arsip
    {
        return $arsip->load([
            'unit:id,kode,nama',
            'klasifikasiArsip.jadwalRetensi:id,kode,nama,retensi_aktif_tahun,retensi_inaktif_tahun,nasib_akhir',
            'creator:id,name,email',
            'files' => fn ($query) => $query->with('uploader:id,name')->latest(),
            'versions' => fn ($query) => $query->with(['file:id,original_name', 'creator:id,name'])->latest('version_number'),
        ]);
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
                ['label' => 'Draft', 'value' => 'DRAFT'],
                ['label' => 'Aktif', 'value' => 'AKTIF'],
                ['label' => 'Inaktif', 'value' => 'INAKTIF'],
            ],
            'types' => [
                ['label' => 'Dinamis', 'value' => 'DINAMIS'],
            ],
            'accessLevels' => [
                ['label' => 'Publik', 'value' => 'PUBLIK'],
                ['label' => 'Internal', 'value' => 'INTERNAL'],
                ['label' => 'Rahasia', 'value' => 'RAHASIA'],
                ['label' => 'Sangat Rahasia', 'value' => 'SANGAT_RAHASIA'],
            ],
        ];
    }

    private function generateNomorArsip(int $unitId): string
    {
        $unit = Unit::query()->findOrFail($unitId);
        $date = now();
        $prefix = sprintf('ARSIP/%s/%s/%s/', Str::upper($unit->kode), $date->format('Y'), $date->format('m'));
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

    private function audit(Arsip $arsip, string $event, string $message): void
    {
        activity('arsip-dinamis')
            ->performedOn($arsip)
            ->causedBy(auth()->user())
            ->event($event)
            ->log($message);
    }
}
