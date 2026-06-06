<?php

namespace App\Support\Health;

use App\Models\SystemHealthLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Storage;

class HealthCheckService
{
    public function check(): array
    {
        $checks = [
            'database' => $this->database(),
            'redis' => $this->redis(),
            'queue' => $this->queue(),
            'opensearch' => $this->opensearch(),
            'storage' => $this->storage(),
        ];

        return [
            'status' => $this->overallStatus($checks),
            'checked_at' => now()->toIso8601String(),
            'checks' => $checks,
        ];
    }

    public function recordSystemHealth(): SystemHealthLog
    {
        $health = $this->check();
        $total = disk_total_space(base_path()) ?: 1;
        $free = disk_free_space(base_path()) ?: 0;

        return SystemHealthLog::query()->create([
            'cpu_usage' => $this->cpuUsage(),
            'memory_usage' => $this->memoryUsage(),
            'storage_usage' => round((($total - $free) / $total) * 100, 2),
            'database_status' => $health['checks']['database']['status'],
            'queue_status' => $health['checks']['queue']['status'],
            'created_at' => now(),
        ]);
    }

    private function database(): array
    {
        try {
            DB::select('select 1');

            return ['status' => 'UP', 'message' => 'Database reachable'];
        } catch (\Throwable $exception) {
            return ['status' => 'DOWN', 'message' => $exception->getMessage()];
        }
    }

    private function redis(): array
    {
        try {
            $response = Redis::connection()->ping();

            return ['status' => 'UP', 'message' => (string) $response];
        } catch (\Throwable $exception) {
            return ['status' => 'DOWN', 'message' => $exception->getMessage()];
        }
    }

    private function queue(): array
    {
        try {
            $connection = Queue::connection(config('queue.default'));

            return [
                'status' => $connection ? 'UP' : 'DEGRADED',
                'message' => 'Queue connection: '.config('queue.default'),
            ];
        } catch (\Throwable $exception) {
            return ['status' => 'DOWN', 'message' => $exception->getMessage()];
        }
    }

    private function opensearch(): array
    {
        $host = rtrim((string) config('services.opensearch.host'), '/');

        if ($host === '') {
            return ['status' => 'DEGRADED', 'message' => 'OpenSearch host is not configured'];
        }

        try {
            $response = Http::timeout(2)->get($host);

            return [
                'status' => $response->successful() ? 'UP' : 'DEGRADED',
                'message' => 'HTTP '.$response->status(),
            ];
        } catch (\Throwable $exception) {
            return ['status' => 'DOWN', 'message' => $exception->getMessage()];
        }
    }

    private function storage(): array
    {
        try {
            $probe = 'health/'.now()->format('YmdHis').'.txt';
            Storage::disk(config('filesystems.default'))->put($probe, 'ok');
            Storage::disk(config('filesystems.default'))->delete($probe);

            return ['status' => 'UP', 'message' => 'Storage writable'];
        } catch (\Throwable $exception) {
            return ['status' => 'DOWN', 'message' => $exception->getMessage()];
        }
    }

    private function overallStatus(array $checks): string
    {
        $statuses = collect($checks)->pluck('status');

        if ($statuses->contains('DOWN')) {
            return 'DOWN';
        }

        if ($statuses->contains('DEGRADED')) {
            return 'DEGRADED';
        }

        return 'UP';
    }

    private function memoryUsage(): float
    {
        $limit = trim((string) ini_get('memory_limit'));

        if ($limit === '-1') {
            return 0.0;
        }

        $bytes = $this->toBytes($limit);

        return round(memory_get_usage(true) / max($bytes, 1) * 100, 2);
    }

    private function cpuUsage(): float
    {
        if (function_exists('sys_getloadavg')) {
            $load = sys_getloadavg();

            return round(min(($load[0] ?? 0) * 100, 100), 2);
        }

        return 0.0;
    }

    private function toBytes(string $value): int
    {
        $unit = strtolower(substr($value, -1));
        $number = (int) $value;

        return match ($unit) {
            'g' => $number * 1024 * 1024 * 1024,
            'm' => $number * 1024 * 1024,
            'k' => $number * 1024,
            default => $number,
        };
    }
}
