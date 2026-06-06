<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ProductionAlertNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly string $type,
        private readonly string $message,
        private readonly array $metadata = []
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("SIADILA Production Alert: {$this->type}")
            ->line($this->message)
            ->line('Waktu: '.now()->toDateTimeString());
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => $this->type,
            'message' => $this->message,
            'metadata' => $this->metadata,
            'created_at' => now()->toDateTimeString(),
        ];
    }
}
