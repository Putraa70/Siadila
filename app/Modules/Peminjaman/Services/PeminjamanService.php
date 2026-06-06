<?php

namespace App\Modules\Peminjaman\Services;

use App\Models\Peminjaman;
use App\Models\User;
use App\Modules\Peminjaman\Repositories\PeminjamanRepository;
use App\Modules\Peminjaman\Repositories\PeminjamanLogRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class PeminjamanService
{
    public function __construct(
        protected PeminjamanRepository $repo,
        protected PeminjamanLogRepository $logRepo
    ) {}

    public function paginate(array $filters = [], int $perPage = 15, ?User $user = null): LengthAwarePaginator
    {
        return $this->repo->paginate($filters, $perPage, $user);
    }

    public function create(array $data): Peminjaman
    {
        return DB::transaction(function () use ($data): Peminjaman {
            $data['status'] = Peminjaman::STATUS_REQUESTED;
            $peminjaman = $this->repo->create($data);
            $this->logStatus($peminjaman, null, Peminjaman::STATUS_REQUESTED, $data['catatan'] ?? $data['tujuan'], $data['requested_by']);

            return $peminjaman;
        });
    }

    public function approve(Peminjaman $peminjaman, $approverId): Peminjaman
    {
        abort_if((int) $peminjaman->requested_by === (int) $approverId, 403, 'Requester tidak boleh menyetujui peminjaman sendiri.');

        return DB::transaction(function () use ($peminjaman, $approverId): Peminjaman {
            $fromStatus = $peminjaman->status;
            $updated = $this->repo->update($peminjaman, [
                'status' => Peminjaman::STATUS_DIPINJAM,
                'approved_by' => $approverId,
                'tanggal_pinjam' => now()->toDateString(),
            ]);

            $this->logStatus($updated, $fromStatus, Peminjaman::STATUS_DIPINJAM, 'Peminjaman disetujui.', $approverId);

            return $updated;
        });
    }

    public function reject(Peminjaman $peminjaman, $actorId, $catatan = null): Peminjaman
    {
        abort_if((int) $peminjaman->requested_by === (int) $actorId, 403, 'Requester tidak boleh menolak peminjaman sendiri.');

        return DB::transaction(function () use ($peminjaman, $actorId, $catatan): Peminjaman {
            $fromStatus = $peminjaman->status;
            $updated = $this->repo->update($peminjaman, [
                'status' => Peminjaman::STATUS_REJECTED,
                'approved_by' => $actorId,
                'catatan' => $catatan,
            ]);

            $this->logStatus($updated, $fromStatus, Peminjaman::STATUS_REJECTED, $catatan ?? 'Peminjaman ditolak.', $actorId);

            return $updated;
        });
    }

    public function markReturned(Peminjaman $peminjaman, $actorId, $catatan = null): Peminjaman
    {
        return DB::transaction(function () use ($peminjaman, $actorId, $catatan): Peminjaman {
            $fromStatus = $peminjaman->status;
            $updated = $this->repo->update($peminjaman, [
                'status' => Peminjaman::STATUS_DIKEMBALIKAN,
                'tanggal_kembali' => now()->toDateString(),
                'catatan' => $catatan,
            ]);

            $this->logStatus($updated, $fromStatus, Peminjaman::STATUS_DIKEMBALIKAN, $catatan ?? 'Arsip dikembalikan.', $actorId);

            return $updated;
        });
    }

    public function evaluateLate(): int
    {
        $overdue = $this->repo->getActiveOverdue();
        foreach ($overdue as $p) {
            $fromStatus = $p->status;
            $updated = $this->repo->update($p, ['status' => Peminjaman::STATUS_TERLAMBAT]);
            $this->logStatus($updated, $fromStatus, Peminjaman::STATUS_TERLAMBAT, 'Auto-marked late by scheduler', null);
        }

        return $overdue->count();
    }

    private function logStatus(Peminjaman $peminjaman, ?string $fromStatus, string $toStatus, ?string $catatan, ?int $actorId): void
    {
        $this->logRepo->create([
            'peminjaman_id' => $peminjaman->id,
            'actor_id' => $actorId,
            'from_status' => $fromStatus,
            'to_status' => $toStatus,
            'catatan' => $catatan,
            'created_at' => now(),
        ]);

        activity('peminjaman')
            ->performedOn($peminjaman)
            ->causedBy($actorId ? \App\Models\User::query()->find($actorId) : null)
            ->event('status-change')
            ->log($catatan ?? $toStatus);
    }
}
