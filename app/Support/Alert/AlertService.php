<?php

namespace App\Support\Alert;

use App\Models\User;
use App\Notifications\ProductionAlertNotification;
use Illuminate\Support\Facades\Notification;

class AlertService
{
    public function notify(string $type, string $message, array $metadata = []): void
    {
        $recipients = User::query()
            ->where('status', 'active')
            ->role(['Super Admin', 'Arsiparis', 'Pimpinan'])
            ->get();

        if ($recipients->isEmpty()) {
            return;
        }

        Notification::send($recipients, new ProductionAlertNotification($type, $message, $metadata));

        activity('alerting')
            ->event('sent')
            ->withProperties(['type' => $type, 'metadata' => $metadata])
            ->log($message);
    }
}
