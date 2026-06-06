<?php

namespace App\Modules\ArsipVital\Services;

use App\Models\Arsip;
use App\Models\RecoveryLog;
use Illuminate\Support\Facades\DB;

class RecoveryService
{
    public function __construct(private readonly SecurityAlertService $alerts) {}

    public function request(Arsip $arsip, int $userId, string $alasan): RecoveryLog
    {
        abort_unless($arsip->isVital(), 404);

        return DB::transaction(function () use ($arsip, $userId, $alasan): RecoveryLog {
            $log = RecoveryLog::query()->create([
                'arsip_id' => $arsip->id,
                'requested_by' => $userId,
                'alasan' => $alasan,
                'status' => 'REQUESTED',
            ]);

            activity('recovery')->performedOn($arsip)->causedBy(auth()->user())->event('requested')->log('Request Recovery');
            $this->alerts->notify('RECOVERY_REQUEST', 'Permintaan recovery arsip vital.', $arsip);

            return $log;
        });
    }

    public function approve(RecoveryLog $recovery, int $approverId): RecoveryLog
    {
        abort_if((int) $recovery->requested_by === $approverId, 403, 'Requester tidak boleh menyetujui recovery sendiri.');

        return DB::transaction(function () use ($recovery, $approverId): RecoveryLog {
            $recovery->update(['approved_by' => $approverId, 'status' => 'APPROVED']);
            activity('recovery')->performedOn($recovery->arsip)->causedBy(auth()->user())->event('approved')->log('Approve Recovery');

            return $recovery->refresh();
        });
    }

    public function recovered(RecoveryLog $recovery, int $actorId): RecoveryLog
    {
        return DB::transaction(function () use ($recovery): RecoveryLog {
            $recovery->update(['status' => 'RECOVERED']);
            activity('recovery')->performedOn($recovery->arsip)->causedBy(auth()->user())->event('recovered')->log('Recovery Selesai');
            $this->alerts->notify('RECOVERY_DONE', 'Recovery arsip vital dilakukan.', $recovery->arsip);

            return $recovery->refresh();
        });
    }
}
