<?php

namespace App\Modules\Monitoring\Services;

use App\Models\SystemHealthLog;
use App\Modules\Monitoring\Repositories\MonitoringRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class MonitoringService
{
    public function __construct(private readonly MonitoringRepository $monitoring) {}

    public function executive(array $filters = []): array
    {
        return Cache::remember('phase9.executive.'.md5(json_encode($filters)), 300, fn () => [
            'metrics' => $this->monitoring->executiveMetrics($filters),
            'charts' => $this->monitoring->chartData(),
        ]);
    }

    public function analytics(): array
    {
        return Cache::remember('phase9.analytics', 300, fn () => $this->monitoring->analytics());
    }

    public function audit(array $filters = []): LengthAwarePaginator
    {
        return $this->monitoring->auditLogs($filters, (int) ($filters['per_page'] ?? 15));
    }

    public function activity(): array
    {
        return Cache::remember('phase9.activity.today', 120, fn () => $this->monitoring->activityToday());
    }

    public function systemHealth(): array
    {
        $latest = $this->monitoring->latestHealth() ?? $this->recordHealth();

        return [
            'latest' => $latest,
            'widgets' => [
                'storageUsage' => $latest->storage_usage,
                'queueStatus' => $latest->queue_status,
                'databaseStatus' => $latest->database_status,
                'ocrQueue' => $latest->queue_status,
                'searchQueue' => $latest->queue_status,
            ],
        ];
    }

    public function recordHealth(): SystemHealthLog
    {
        $total = disk_total_space(base_path()) ?: 1;
        $free = disk_free_space(base_path()) ?: 0;

        return SystemHealthLog::query()->create([
            'cpu_usage' => 0,
            'memory_usage' => round(memory_get_usage(true) / max((int) ini_get('memory_limit') * 1024 * 1024, 1) * 100, 2),
            'storage_usage' => round((($total - $free) / $total) * 100, 2),
            'database_status' => $this->databaseStatus(),
            'queue_status' => 'OK',
            'created_at' => now(),
        ]);
    }

    private function databaseStatus(): string
    {
        try {
            DB::select('select 1');

            return 'OK';
        } catch (\Throwable) {
            return 'DOWN';
        }
    }
}
