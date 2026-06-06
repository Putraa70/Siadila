<?php

namespace App\Modules\Monitoring\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Monitoring\Services\MonitoringService;
use Inertia\Inertia;
use Inertia\Response;

class AnalyticsController extends Controller
{
    public function __invoke(MonitoringService $monitoring): Response
    {
        activity('analytics')
            ->event('viewed')
            ->log('View Analytics');

        return Inertia::render('Analytics/Index', [
            'analytics' => $monitoring->analytics(),
        ]);
    }
}
