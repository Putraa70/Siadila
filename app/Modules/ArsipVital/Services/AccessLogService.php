<?php

namespace App\Modules\ArsipVital\Services;

use App\Models\AccessLog;
use App\Models\Arsip;
use App\Models\User;
use Illuminate\Http\Request;

class AccessLogService
{
    public function record(Arsip $arsip, ?User $user, string $aksi, ?Request $request = null): AccessLog
    {
        $log = AccessLog::query()->create([
            'arsip_id' => $arsip->id,
            'user_id' => $user?->id,
            'aksi' => $aksi,
            'ip_address' => $request?->ip(),
            'user_agent' => $request?->userAgent(),
            'created_at' => now(),
        ]);

        activity('arsip-vital')
            ->performedOn($arsip)
            ->causedBy($user)
            ->event($aksi)
            ->log("Arsip Vital {$aksi}");

        return $log;
    }
}
