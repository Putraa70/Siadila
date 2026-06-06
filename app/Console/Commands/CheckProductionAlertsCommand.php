<?php

namespace App\Console\Commands;

use App\Models\SystemHealthLog;
use App\Support\Alert\AlertService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CheckProductionAlertsCommand extends Command
{
    protected $signature = 'siadila:check-alerts';

    protected $description = 'Check production signals and notify SIADILA operators.';

    public function handle(AlertService $alerts): int
    {
        $failedJobs = DB::table('failed_jobs')->where('failed_at', '>=', now()->subMinutes(15))->count();

        if ($failedJobs > 0) {
            $alerts->notify('QUEUE_FAILURE', 'Terdapat failed queue job dalam 15 menit terakhir.', ['failed_jobs' => $failedJobs]);
        }

        $latest = SystemHealthLog::query()->latest('created_at')->first();

        if ($latest && $latest->queue_status !== 'UP') {
            $alerts->notify('QUEUE_DEGRADED', 'Queue status tidak UP.', ['queue_status' => $latest->queue_status]);
        }

        $this->info('Production alert check finished.');

        return self::SUCCESS;
    }
}
