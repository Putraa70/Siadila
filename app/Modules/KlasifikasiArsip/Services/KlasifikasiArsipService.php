<?php

namespace App\Modules\KlasifikasiArsip\Services;

use App\Models\KlasifikasiArsip;
use App\Modules\JadwalRetensi\Services\JadwalRetensiService;
use App\Modules\KlasifikasiArsip\DTOs\KlasifikasiArsipData;
use App\Modules\KlasifikasiArsip\Repositories\KlasifikasiArsipRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class KlasifikasiArsipService
{
    public function __construct(
        private readonly KlasifikasiArsipRepository $klasifikasis,
        private readonly JadwalRetensiService $jadwalRetensis,
    ) {}

    public function paginate(array $filters = []): LengthAwarePaginator
    {
        return $this->klasifikasis->paginate($filters, (int) ($filters['per_page'] ?? 10));
    }

    public function create(KlasifikasiArsipData $data): KlasifikasiArsip
    {
        return DB::transaction(function () use ($data): KlasifikasiArsip {
            $klasifikasi = $this->klasifikasis->create($data->attributes());
            $this->audit($klasifikasi, 'created', 'Create Klasifikasi');

            return $klasifikasi;
        });
    }

    public function update(KlasifikasiArsip $klasifikasiArsip, KlasifikasiArsipData $data): KlasifikasiArsip
    {
        return DB::transaction(function () use ($klasifikasiArsip, $data): KlasifikasiArsip {
            $updated = $this->klasifikasis->update($klasifikasiArsip, $data->attributes());
            $this->audit($updated, 'updated', 'Update Klasifikasi');

            return $updated;
        });
    }

    public function delete(KlasifikasiArsip $klasifikasiArsip): void
    {
        DB::transaction(function () use ($klasifikasiArsip): void {
            $this->klasifikasis->delete($klasifikasiArsip);
            $this->audit($klasifikasiArsip, 'deleted', 'Delete Klasifikasi');
        });
    }

    public function restore(int $id): KlasifikasiArsip
    {
        return DB::transaction(function () use ($id): KlasifikasiArsip {
            $klasifikasi = $this->klasifikasis->restore($id);
            $this->audit($klasifikasi, 'restored', 'Restore Klasifikasi');

            return $klasifikasi;
        });
    }

    public function parentOptions(?int $exceptId = null): array
    {
        return $this->klasifikasis->options($exceptId)
            ->map(fn (KlasifikasiArsip $klasifikasi): array => [
                'label' => "{$klasifikasi->kode} - {$klasifikasi->nama}",
                'value' => $klasifikasi->id,
            ])
            ->all();
    }

    public function jadwalRetensiOptions(): array
    {
        return $this->jadwalRetensis->options();
    }

    public function tree(): array
    {
        return $this->klasifikasis->tree()->toArray();
    }

    private function audit(KlasifikasiArsip $klasifikasiArsip, string $event, string $message): void
    {
        activity('klasifikasi-arsip')
            ->performedOn($klasifikasiArsip)
            ->causedBy(auth()->user())
            ->event($event)
            ->log($message);
    }
}
