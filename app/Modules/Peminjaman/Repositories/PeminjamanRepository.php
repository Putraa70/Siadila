<?php

namespace App\Modules\Peminjaman\Repositories;

use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class PeminjamanRepository
{
    public function paginate(array $filters = [], int $perPage = 15, ?User $user = null): LengthAwarePaginator
    {
        return Peminjaman::query()
            ->with(['arsip:id,nomor_arsip,judul,unit_id', 'requestedBy:id,name,unit_id', 'approvedBy:id,name'])
            ->when($user, fn (Builder $query) => $this->applyVisibility($query, $user))
            ->when($filters['status'] ?? null, fn ($query, string $status) => $query->where('status', $status))
            ->when($filters['search'] ?? null, function ($query, string $search): void {
                $query->whereHas('arsip', function ($query) use ($search): void {
                    $query->where('nomor_arsip', 'like', "%{$search}%")
                        ->orWhere('judul', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function create(array $data): Peminjaman
    {
        return Peminjaman::query()->create($data);
    }

    public function find(int $id): ?Peminjaman
    {
        return Peminjaman::query()->find($id);
    }

    public function update(Peminjaman $peminjaman, array $data): Peminjaman
    {
        $peminjaman->fill($data);
        $peminjaman->save();
        return $peminjaman;
    }

    public function getActiveOverdue()
    {
        return Peminjaman::query()
            ->where('status', Peminjaman::STATUS_DIPINJAM)
            ->where('tanggal_jatuh_tempo', '<', now())
            ->get();
    }

    private function applyVisibility(Builder $query, User $user): Builder
    {
        if ($user->hasRole(['Super Admin', 'Arsiparis'])) {
            return $query;
        }

        if ($user->hasRole('Admin Unit')) {
            return $query->where(function (Builder $query) use ($user): void {
                $query->whereHas('arsip', fn (Builder $query) => $query->where('unit_id', $user->unit_id))
                    ->orWhereHas('requestedBy', fn (Builder $query) => $query->where('unit_id', $user->unit_id));
            });
        }

        return $query->where('requested_by', $user->id);
    }
}
