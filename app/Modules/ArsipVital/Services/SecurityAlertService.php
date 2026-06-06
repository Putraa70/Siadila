<?php

namespace App\Modules\ArsipVital\Services;

use App\Models\Arsip;
use App\Models\User;
use App\Notifications\SecurityAlertNotification;
use Illuminate\Support\Facades\Notification;

class SecurityAlertService
{
    public function notify(string $event, string $message, ?Arsip $arsip = null): void
    {
        $recipients = User::role(['Super Admin', 'Arsiparis', 'Pimpinan'])->get();

        if ($recipients->isNotEmpty()) {
            Notification::send($recipients, new SecurityAlertNotification($event, $message, $arsip));
        }
    }
}
