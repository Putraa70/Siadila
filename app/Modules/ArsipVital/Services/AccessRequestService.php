<?php

namespace App\Modules\ArsipVital\Services;

use App\Models\AccessRequest;
use App\Models\Arsip;
use Illuminate\Support\Facades\DB;

class AccessRequestService
{
    public function __construct(
        private readonly AccessLogService $logs,
        private readonly SecurityAlertService $alerts,
    ) {}

    public function request(Arsip $arsip, int $userId, string $alasan): AccessRequest
    {
        abort_unless($arsip->isVital(), 404);

        return DB::transaction(function () use ($arsip, $userId, $alasan): AccessRequest {
            $request = AccessRequest::query()->create([
                'arsip_id' => $arsip->id,
                'requested_by' => $userId,
                'alasan' => $alasan,
                'status' => AccessRequest::STATUS_MENUNGGU,
            ]);

            $this->logs->record($arsip, auth()->user(), 'REQUEST_ACCESS', request());
            $this->alerts->notify('REQUEST_ACCESS', 'Permintaan akses arsip vital baru.', $arsip);

            return $request;
        });
    }

    public function approve(AccessRequest $accessRequest, int $approverId, int $hours = 24): AccessRequest
    {
        abort_if((int) $accessRequest->requested_by === $approverId, 403, 'Requester tidak boleh menyetujui akses sendiri.');

        return DB::transaction(function () use ($accessRequest, $approverId, $hours): AccessRequest {
            $accessRequest->update([
                'approved_by' => $approverId,
                'status' => AccessRequest::STATUS_DISETUJUI,
                'approved_at' => now(),
                'expired_at' => now()->addHours($hours),
            ]);

            $this->logs->record($accessRequest->arsip, auth()->user(), 'APPROVE_ACCESS', request());
            $this->alerts->notify('APPROVE_ACCESS', 'Permintaan akses arsip vital disetujui.', $accessRequest->arsip);

            return $accessRequest->refresh();
        });
    }

    public function reject(AccessRequest $accessRequest, int $approverId): AccessRequest
    {
        abort_if((int) $accessRequest->requested_by === $approverId, 403, 'Requester tidak boleh menolak akses sendiri.');

        return DB::transaction(function () use ($accessRequest, $approverId): AccessRequest {
            $accessRequest->update([
                'approved_by' => $approverId,
                'status' => AccessRequest::STATUS_DITOLAK,
                'approved_at' => now(),
            ]);

            $this->logs->record($accessRequest->arsip, auth()->user(), 'REJECT_ACCESS', request());
            $this->alerts->notify('REJECT_ACCESS', 'Permintaan akses arsip vital ditolak.', $accessRequest->arsip);

            return $accessRequest->refresh();
        });
    }

    public function hasActiveAccess(Arsip $arsip, int $userId): bool
    {
        return AccessRequest::query()
            ->where('arsip_id', $arsip->id)
            ->where('requested_by', $userId)
            ->where('status', AccessRequest::STATUS_DISETUJUI)
            ->where('expired_at', '>', now())
            ->exists();
    }
}
