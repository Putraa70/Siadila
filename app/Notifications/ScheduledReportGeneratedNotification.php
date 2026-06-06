<?php

namespace App\Notifications;

use App\Models\ScheduledReport;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ScheduledReportGeneratedNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly ScheduledReport $scheduledReport,
        private readonly string $filename
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('SIADILA Scheduled Report')
            ->line("Laporan {$this->scheduledReport->nama} berhasil dibuat.")
            ->line("File: {$this->filename}");
    }
}
