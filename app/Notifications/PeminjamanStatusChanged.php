<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PeminjamanStatusChanged extends Notification
{
    use Queueable;

    public function __construct(protected $peminjaman, protected $message)
    {
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'peminjaman_id' => $this->peminjaman->id,
            'nomor_arsip' => $this->peminjaman->arsip?->nomor_arsip,
            'message' => $this->message,
        ];
    }
}
