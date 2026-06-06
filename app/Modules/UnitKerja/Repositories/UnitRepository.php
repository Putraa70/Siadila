<?php

namespace App\Modules\UnitKerja\Repositories;

use App\Models\Unit;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class UnitRepository
{
    public function paginate(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        return Unit::query()
            ->with(['parent:id,kode,nama'])
            ->when(($filters['trashed'] ?? '') === 'with', fn (Builder $query) => $query->withTrashed())
            ->when(($filters['trashed'] ?? '') === 'only', fn (Builder $query) => $query->onlyTrashed())
            ->when($filters['search'] ?? null, function (Builder $query, string $search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('kode', 'like', "%{$search}%")
                        ->orWhere('nama', 'like', "%{$search}%")
                        ->orWhere('tipe', 'like', "%{$search}%");
                });
            })
            ->when($filters['status'] ?? null, fn (Builder $query, string $status) => $query->where('status', $status))
            ->orderBy('kode')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function create(array $attributes): Unit
    {
        return Unit::query()->create($attributes);
    }

    public function update(Unit $unit, array $attributes): Unit
    {
        $unit->update($attributes);

        return $unit->refresh();
    }

    public function delete(Unit $unit): void
    {
        $unit->delete();
    }

    public function restore(int $id): Unit
    {
        $unit = Unit::withTrashed()->findOrFail($id);
        $unit->restore();

        return $unit->refresh();
    }

    public function options(?int $exceptId = null): Collection
    {
        return Unit::query()
            ->when($exceptId, fn (Builder $query, int $id) => $query->whereKeyNot($id))
            ->where('status', 'active')
            ->orderBy('kode')
            ->get(['id', 'kode', 'nama', 'parent_id']);
    }

    public function tree(): Collection
    {
        return Unit::query()
            ->whereNull('parent_id')
            ->with('childrenRecursive')
            ->orderBy('kode')
            ->get();
    }
}
