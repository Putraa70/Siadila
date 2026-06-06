<?php

namespace Tests\Feature;

use App\Models\SystemHealthLog;
use App\Support\Alert\AlertService;
use App\Support\Health\HealthCheckService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Tests\TestCase;

class Phase10ProductionReadinessTest extends TestCase
{
    use RefreshDatabase;

    public function test_health_endpoint_returns_status_payload_and_security_headers(): void
    {
        $this->mock(HealthCheckService::class, function ($mock) {
            $mock->shouldReceive('check')->once()->andReturn([
                'status' => 'UP',
                'checked_at' => now()->toIso8601String(),
                'checks' => [
                    'database' => ['status' => 'UP', 'message' => 'Database reachable'],
                    'redis' => ['status' => 'UP', 'message' => 'PONG'],
                    'queue' => ['status' => 'UP', 'message' => 'Queue connection: sync'],
                    'opensearch' => ['status' => 'UP', 'message' => 'HTTP 200'],
                    'storage' => ['status' => 'UP', 'message' => 'Storage writable'],
                ],
            ]);
        });

        $this->getJson(route('health'))
            ->assertOk()
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertJsonPath('status', 'UP')
            ->assertJsonStructure([
                'status',
                'checked_at',
                'checks' => ['database', 'redis', 'queue', 'opensearch', 'storage'],
            ]);
    }

    public function test_record_health_command_persists_metrics_without_alert_for_up_status(): void
    {
        $log = new SystemHealthLog([
            'cpu_usage' => 1,
            'memory_usage' => 10,
            'storage_usage' => 20,
            'database_status' => 'UP',
            'queue_status' => 'UP',
            'created_at' => now(),
        ]);

        $this->mock(HealthCheckService::class, function ($mock) use ($log) {
            $mock->shouldReceive('recordSystemHealth')->once()->andReturn($log);
            $mock->shouldReceive('check')->once()->andReturn([
                'status' => 'UP',
                'checks' => [],
            ]);
        });

        $this->mock(AlertService::class, function ($mock) {
            $mock->shouldNotReceive('notify');
        });

        $this->artisan('siadila:record-health')
            ->expectsOutput('System health recorded: UP')
            ->assertExitCode(0);
    }

    protected function tearDown(): void
    {
        Mockery::close();

        parent::tearDown();
    }
}
