<?php

namespace App\Console\Commands;

use App\Support\Alert\AlertService;
use App\Support\Health\HealthCheckService;
use Illuminate\Console\Command;

class RecordSystemHealthCommand extends Command
{
    protected $signature = 'siadila:record-health';

    protected $description = 'Record SIADILA production health metrics.';

    public function handle(HealthCheckService $health, AlertService $alerts): int
    {
        $log = $health->recordSystemHealth();
        $payload = $health->check();

        if ($payload['status'] !== 'UP') {
            $alerts->notify('SYSTEM_HEALTH', 'SIADILA health check is '.$payload['status'], $payload['checks']);
        }

        if ((float) $log->storage_usage >= (float) config('siadila.production.disk_critical_percentage')) {
            $alerts->notify('DISK_FULL', 'Disk usage melewati ambang batas kritis.', ['storage_usage' => $log->storage_usage]);
        }

        if ((float) $log->memory_usage >= (float) config('siadila.production.memory_critical_percentage')) {
            $alerts->notify('MEMORY_CRITICAL', 'Memory usage melewati ambang batas kritis.', ['memory_usage' => $log->memory_usage]);
        }

        $this->info('System health recorded: '.$payload['status']);

        return self::SUCCESS;
    }
}
