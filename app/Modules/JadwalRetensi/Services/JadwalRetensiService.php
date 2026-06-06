<?php

namespace App\Modules\JadwalRetensi\Services;

use App\Models\JadwalRetensi;
use App\Modules\JadwalRetensi\DTOs\JadwalRetensiData;
use App\Modules\JadwalRetensi\Repositories\JadwalRetensiRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class JadwalRetensiService
{
    public function __construct(private readonly JadwalRetensiRepository $jadwalRetensis) {}

    public function paginate(array $filters = []): LengthAwarePaginator
    {
        return $this->jadwalRetensis->paginate($filters, (int) ($filters['per_page'] ?? 10));
    }

    public function create(JadwalRetensiData $data): JadwalRetensi
    {
        return DB::transaction(function () use ($data): JadwalRetensi {
            $jadwalRetensi = $this->jadwalRetensis->create($data->attributes());
            $this->audit($jadwalRetensi, 'created', 'Create JRA');

            return $jadwalRetensi;
        });
    }

    public function update(JadwalRetensi $jadwalRetensi, JadwalRetensiData $data): JadwalRetensi
    {
        return DB::transaction(function () use ($jadwalRetensi, $data): JadwalRetensi {
            $updated = $this->jadwalRetensis->update($jadwalRetensi, $data->attributes());
            $this->audit($updated, 'updated', 'Update JRA');

            return $updated;
        });
    }

    public function delete(JadwalRetensi $jadwalRetensi): void
    {
        DB::transaction(function () use ($jadwalRetensi): void {
            $this->jadwalRetensis->delete($jadwalRetensi);
            $this->audit($jadwalRetensi, 'deleted', 'Delete JRA');
        });
    }

    public function restore(int $id): JadwalRetensi
    {
        return DB::transaction(function () use ($id): JadwalRetensi {
            $jadwalRetensi = $this->jadwalRetensis->restore($id);
            $this->audit($jadwalRetensi, 'restored', 'Restore JRA');

            return $jadwalRetensi;
        });
    }

    public function options(): array
    {
        return $this->jadwalRetensis->options()
            ->map(fn (JadwalRetensi $jadwalRetensi): array => [
                'label' => "{$jadwalRetensi->kode} - {$jadwalRetensi->nama}",
                'value' => $jadwalRetensi->id,
                'retensi' => "{$jadwalRetensi->retensi_aktif_tahun}+{$jadwalRetensi->retensi_inaktif_tahun} tahun",
                'nasib_akhir' => $jadwalRetensi->nasib_akhir,
            ])
            ->all();
    }

    public function nasibAkhirOptions(): array
    {
        return [
            ['label' => 'Permanen', 'value' => 'PERMANEN'],
            ['label' => 'Musnah', 'value' => 'MUSNAH'],
            ['label' => 'Dinilai Kembali', 'value' => 'DINILAI_KEMBALI'],
        ];
    }

    private function audit(JadwalRetensi $jadwalRetensi, string $event, string $message): void
    {
        activity('jadwal-retensi')
            ->performedOn($jadwalRetensi)
            ->causedBy(auth()->user())
            ->event($event)
            ->log($message);
    }
}
