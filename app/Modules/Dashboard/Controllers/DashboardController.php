<?php

namespace App\Modules\Dashboard\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Dashboard\Services\DashboardService;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __construct(private readonly DashboardService $dashboard) {}

    public function __invoke(): Response
    {
        return Inertia::render('Dashboard', [
            'metrics' => $this->dashboard->phaseOneMetrics(request()->user()),
        ]);
    }
}
