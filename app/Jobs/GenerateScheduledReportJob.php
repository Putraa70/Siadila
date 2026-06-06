<?php

namespace App\Jobs;

use App\Models\ScheduledReport;
use App\Modules\Laporan\Services\ReportService;
use App\Notifications\ScheduledReportGeneratedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Notification;

class GenerateScheduledReportJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public ScheduledReport $scheduledReport) {}

    public function handle(ReportService $reports): void
    {
        $export = $reports->generateScheduled($this->scheduledReport);

        Notification::route('mail', $this->scheduledReport->email_tujuan)
            ->notify(new ScheduledReportGeneratedNotification($this->scheduledReport, $export['filename']));
    }
}
