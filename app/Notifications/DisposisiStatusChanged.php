<?php

namespace App\Notifications;

use App\Models\Disposisi;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;

class DisposisiStatusChanged extends Notification
{
    use Queueable;

    public function __construct(private readonly Disposisi $disposisi, private readonly string $event)
    {
    }

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toDatabase($notifiable): array
    {
        $message = match ($this->event) {
            'new' => 'Disposisi baru telah dibuat.',
            'approved' => 'Disposisi telah disetujui.',
            'rejected' => 'Disposisi ditolak.',
            'forwarded' => 'Disposisi telah diteruskan.',
            'completed' => 'Disposisi selesai.',
            default => 'Status disposisi berubah.',
        };

        return [
            'disposisi_id' => $this->disposisi->id,
            'arsip_id' => $this->disposisi->arsip_id,
            'status' => $this->disposisi->status,
            'event' => $this->event,
            'message' => $message,
            'title' => 'Disposisi',
            'created_at' => now(),
        ];
    }
}
