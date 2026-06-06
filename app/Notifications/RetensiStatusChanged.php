<?php

namespace App\Notifications;

use App\Models\Retensi;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;

class RetensiStatusChanged extends Notification
{
    use Queueable;

    public function __construct(private readonly Retensi $retensi, private readonly string $type) {}

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toDatabase($notifiable): array
    {
        return [
            'retensi_id' => $this->retensi->id,
            'arsip_id' => $this->retensi->arsip_id,
            'type' => $this->type,
            'status' => $this->retensi->status,
        ];
    }
}
