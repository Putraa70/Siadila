<?php

namespace App\Modules\Disposisi\Repositories;

use App\Models\Disposisi;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class DisposisiRepository
{
    public function paginate(array $filters = [], int $perPage = 10, ?User $user = null): LengthAwarePaginator
    {
        return Disposisi::query()
            ->with([
                'arsip:id,nomor_arsip,judul',
                'fromUser:id,name',
                'toUser:id,name',
                'fromUnit:id,kode,nama',
                'toUnit:id,kode,nama',
            ])
            ->when($user, fn (Builder $query) => $this->applyVisibility($query, $user))
            ->when($filters['search'] ?? null, function (Builder $query, string $search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->whereHas('arsip', fn (Builder $query) => $query
                        ->where('nomor_arsip', 'like', "%{$search}%")
                        ->orWhere('judul', 'like', "%{$search}%")
                    )
                    ->orWhere('instruksi', 'like', "%{$search}%")
                    ->orWhere('catatan', 'like', "%{$search}%")
                    ->orWhereHas('fromUser', fn (Builder $query) => $query->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('toUser', fn (Builder $query) => $query->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($filters['status'] ?? null, fn (Builder $query, string $status) => $query->where('status', $status))
            ->when($filters['prioritas'] ?? null, fn (Builder $query, string $prioritas) => $query->where('prioritas', $prioritas))
            ->when($filters['unit_id'] ?? null, fn (Builder $query, string $unitId) => $query->where(function (Builder $query) use ($unitId): void {
                $query->where('from_unit_id', $unitId)
                    ->orWhere('to_unit_id', $unitId);
            }))
            ->when($filters['from_date'] ?? null, fn (Builder $query, string $fromDate) => $query->whereDate('created_at', '>=', $fromDate))
            ->when($filters['to_date'] ?? null, fn (Builder $query, string $toDate) => $query->whereDate('created_at', '<=', $toDate))
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function tasksForUser(User $user, array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        return Disposisi::query()
            ->with([
                'arsip:id,nomor_arsip,judul',
                'fromUser:id,name',
                'fromUnit:id,kode,nama',
                'toUnit:id,kode,nama',
            ])
            ->where('to_user_id', $user->id)
            ->when($filters['search'] ?? null, function (Builder $query, string $search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->whereHas('arsip', fn (Builder $query) => $query
                        ->where('nomor_arsip', 'like', "%{$search}%")
                        ->orWhere('judul', 'like', "%{$search}%")
                    )
                    ->orWhere('instruksi', 'like', "%{$search}%")
                    ->orWhere('catatan', 'like', "%{$search}%");
                });
            })
            ->when($filters['status'] ?? null, fn (Builder $query, string $status) => $query->where('status', $status))
            ->when($filters['prioritas'] ?? null, fn (Builder $query, string $prioritas) => $query->where('prioritas', $prioritas))
            ->when($filters['unit_id'] ?? null, fn (Builder $query, string $unitId) => $query->where('to_unit_id', $unitId))
            ->when($filters['from_date'] ?? null, fn (Builder $query, string $fromDate) => $query->whereDate('created_at', '>=', $fromDate))
            ->when($filters['to_date'] ?? null, fn (Builder $query, string $toDate) => $query->whereDate('created_at', '<=', $toDate))
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function create(array $attributes): Disposisi
    {
        return Disposisi::query()->create($attributes);
    }

    public function update(Disposisi $disposisi, array $attributes): Disposisi
    {
        $disposisi->update($attributes);

        return $disposisi->refresh();
    }

    public function findByArsip(int $arsipId)
    {
        return Disposisi::query()
            ->with(['logs.actor:id,name'])
            ->where('arsip_id', $arsipId)
            ->orderBy('created_at')
            ->get();
    }

    public function markOverdue(): void
    {
        Disposisi::query()
            ->whereIn('status', [Disposisi::STATUS_PENDING, Disposisi::STATUS_DIPROSES])
            ->whereDate('due_at', '<', now()->toDateString())
            ->update(['status' => Disposisi::STATUS_OVERDUE]);
    }

    private function applyVisibility(Builder $query, User $user): Builder
    {
        if ($user->hasRole(['Super Admin', 'Arsiparis', 'Pimpinan'])) {
            return $query;
        }

        if ($user->hasRole('Admin Unit')) {
            return $query->where(function (Builder $query) use ($user): void {
                $query->where('from_unit_id', $user->unit_id)
                    ->orWhere('to_unit_id', $user->unit_id);
            });
        }

        return $query->where(function (Builder $query) use ($user): void {
            $query->where('from_user_id', $user->id)
                ->orWhere('to_user_id', $user->id);
        });
    }
}
