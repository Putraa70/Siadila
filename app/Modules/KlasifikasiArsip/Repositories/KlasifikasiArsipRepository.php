<?php

namespace App\Modules\KlasifikasiArsip\Repositories;

use App\Models\KlasifikasiArsip;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class KlasifikasiArsipRepository
{
    public function paginate(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        return KlasifikasiArsip::query()
            ->with(['parent:id,kode,nama', 'jadwalRetensi:id,kode,nama,nasib_akhir'])
            ->when(($filters['trashed'] ?? '') === 'with', fn (Builder $query) => $query->withTrashed())
            ->when(($filters['trashed'] ?? '') === 'only', fn (Builder $query) => $query->onlyTrashed())
            ->when($filters['search'] ?? null, function (Builder $query, string $search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('kode', 'like', "%{$search}%")
                        ->orWhere('nama', 'like', "%{$search}%")
                        ->orWhere('deskripsi', 'like', "%{$search}%");
                });
            })
            ->when($filters['status'] ?? null, fn (Builder $query, string $status) => $query->where('status', $status))
            ->when($filters['jadwal_retensi_id'] ?? null, fn (Builder $query, int|string $id) => $query->where('jadwal_retensi_id', $id))
            ->orderBy('kode')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function create(array $attributes): KlasifikasiArsip
    {
        return KlasifikasiArsip::query()->create($attributes);
    }

    public function update(KlasifikasiArsip $klasifikasiArsip, array $attributes): KlasifikasiArsip
    {
        $klasifikasiArsip->update($attributes);

        return $klasifikasiArsip->refresh();
    }

    public function delete(KlasifikasiArsip $klasifikasiArsip): void
    {
        $klasifikasiArsip->delete();
    }

    public function restore(int $id): KlasifikasiArsip
    {
        $klasifikasiArsip = KlasifikasiArsip::withTrashed()->findOrFail($id);
        $klasifikasiArsip->restore();

        return $klasifikasiArsip->refresh();
    }

    public function options(?int $exceptId = null): Collection
    {
        return KlasifikasiArsip::query()
            ->when($exceptId, fn (Builder $query, int $id) => $query->whereKeyNot($id))
            ->where('status', 'active')
            ->orderBy('kode')
            ->get(['id', 'kode', 'nama', 'parent_id']);
    }

    public function tree(): Collection
    {
        return KlasifikasiArsip::query()
            ->whereNull('parent_id')
            ->with(['childrenRecursive', 'jadwalRetensi:id,kode,nama'])
            ->orderBy('kode')
            ->get();
    }
}
