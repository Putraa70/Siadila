<?php

namespace App\Modules\ArsipVital\Repositories;

use App\Models\AccessLog;
use App\Models\AccessRequest;
use App\Models\Arsip;
use App\Models\BackupLog;
use App\Models\RecoveryLog;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class ArsipVitalRepository
{
    public function paginate(array $filters = [], int $perPage = 10, ?User $user = null): LengthAwarePaginator
    {
        return Arsip::query()
            ->with(['unit:id,kode,nama', 'klasifikasiArsip:id,kode,nama', 'primaryFile:id,arsip_id,original_name,size'])
            ->where('tipe_arsip', 'VITAL')
            ->when(($filters['trashed'] ?? '') === 'with', fn (Builder $query) => $query->withTrashed())
            ->when(($filters['trashed'] ?? '') === 'only', fn (Builder $query) => $query->onlyTrashed())
            ->when($user?->hasRole('Admin Unit'), fn ($query) => $query->where('unit_id', $user->unit_id))
            ->when($filters['search'] ?? null, function ($query, string $search): void {
                $query->where(fn ($query) => $query
                    ->where('nomor_arsip', 'like', "%{$search}%")
                    ->orWhere('judul', 'like', "%{$search}%")
                    ->orWhere('kategori_arsip', 'like', "%{$search}%"));
            })
            ->when($filters['kategori_arsip'] ?? null, fn ($query, string $kategori) => $query->where('kategori_arsip', $kategori))
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function findVitalOrFail(Arsip $arsip): Arsip
    {
        return Arsip::query()
            ->where('tipe_arsip', 'VITAL')
            ->whereKey($arsip->id)
            ->firstOrFail();
    }

    public function create(array $attributes): Arsip
    {
        return Arsip::query()->create($attributes);
    }

    public function update(Arsip $arsip, array $attributes): Arsip
    {
        $arsip->update($attributes);

        return $arsip->refresh();
    }

    public function archive(Arsip $arsip): void
    {
        $arsip->delete();
    }

    public function restore(int $id): Arsip
    {
        $arsip = Arsip::withTrashed()
            ->where('tipe_arsip', 'VITAL')
            ->findOrFail($id);
        $arsip->restore();

        return $arsip->refresh();
    }

    public function nextNumberForPrefix(string $prefix): int
    {
        return Arsip::withTrashed()
            ->where('nomor_arsip', 'like', "{$prefix}%")
            ->lockForUpdate()
            ->count() + 1;
    }

    public function accessRequests(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        return AccessRequest::query()
            ->with(['arsip:id,nomor_arsip,judul', 'requester:id,name', 'approver:id,name'])
            ->when($filters['status'] ?? null, fn ($query, string $status) => $query->where('status', $status))
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function accessLogs(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return AccessLog::query()
            ->with(['arsip:id,nomor_arsip,judul', 'user:id,name'])
            ->when($filters['aksi'] ?? null, fn ($query, string $aksi) => $query->where('aksi', $aksi))
            ->latest('created_at')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function backups(int $perPage = 15): LengthAwarePaginator
    {
        return BackupLog::query()->latest('created_at')->paginate($perPage)->withQueryString();
    }

    public function recoveries(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return RecoveryLog::query()
            ->with(['arsip:id,nomor_arsip,judul', 'requester:id,name', 'approver:id,name'])
            ->when($filters['status'] ?? null, fn ($query, string $status) => $query->where('status', $status))
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }
}
