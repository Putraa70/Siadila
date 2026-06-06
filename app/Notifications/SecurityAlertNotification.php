<?php

namespace App\Notifications;

use App\Models\Arsip;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class SecurityAlertNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly string $event,
        private readonly string $message,
        private readonly ?Arsip $arsip = null,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'event' => $this->event,
            'message' => $this->message,
            'arsip_id' => $this->arsip?->id,
            'nomor_arsip' => $this->arsip?->nomor_arsip,
        ];
    }
}
