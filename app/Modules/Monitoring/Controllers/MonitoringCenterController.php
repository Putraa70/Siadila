<?php

namespace App\Modules\Monitoring\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Monitoring\Services\MonitoringService;
use Inertia\Inertia;
use Inertia\Response;

class MonitoringCenterController extends Controller
{
    public function __invoke(MonitoringService $monitoring): Response
    {
        $monitoring->recordHealth();

        return Inertia::render('Monitoring/Index', [
            'activity' => $monitoring->activity(),
            'systemHealth' => $monitoring->systemHealth(),
        ]);
    }
}
