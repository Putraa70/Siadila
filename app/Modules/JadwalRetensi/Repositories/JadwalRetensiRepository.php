<?php

namespace App\Modules\JadwalRetensi\Repositories;

use App\Models\JadwalRetensi;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class JadwalRetensiRepository
{
    public function paginate(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        return JadwalRetensi::query()
            ->withCount('klasifikasiArsips')
            ->when(($filters['trashed'] ?? '') === 'with', fn (Builder $query) => $query->withTrashed())
            ->when(($filters['trashed'] ?? '') === 'only', fn (Builder $query) => $query->onlyTrashed())
            ->when($filters['search'] ?? null, function (Builder $query, string $search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('kode', 'like', "%{$search}%")
                        ->orWhere('nama', 'like', "%{$search}%")
                        ->orWhere('nasib_akhir', 'like', "%{$search}%");
                });
            })
            ->when($filters['status'] ?? null, fn (Builder $query, string $status) => $query->where('status', $status))
            ->when($filters['nasib_akhir'] ?? null, fn (Builder $query, string $nasib) => $query->where('nasib_akhir', $nasib))
            ->orderBy('kode')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function create(array $attributes): JadwalRetensi
    {
        return JadwalRetensi::query()->create($attributes);
    }

    public function update(JadwalRetensi $jadwalRetensi, array $attributes): JadwalRetensi
    {
        $jadwalRetensi->update($attributes);

        return $jadwalRetensi->refresh();
    }

    public function delete(JadwalRetensi $jadwalRetensi): void
    {
        $jadwalRetensi->delete();
    }

    public function restore(int $id): JadwalRetensi
    {
        $jadwalRetensi = JadwalRetensi::withTrashed()->findOrFail($id);
        $jadwalRetensi->restore();

        return $jadwalRetensi->refresh();
    }

    public function options(): Collection
    {
        return JadwalRetensi::query()
            ->where('status', 'active')
            ->orderBy('kode')
            ->get(['id', 'kode', 'nama', 'retensi_aktif_tahun', 'retensi_inaktif_tahun', 'nasib_akhir']);
    }
}
