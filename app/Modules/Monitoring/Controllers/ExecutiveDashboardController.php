<?php

namespace App\Modules\Monitoring\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Monitoring\Services\MonitoringService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ExecutiveDashboardController extends Controller
{
    public function __invoke(Request $request, MonitoringService $monitoring): Response
    {
        $filters = $request->only(['tahun', 'unit_id', 'klasifikasi_arsip_id', 'tipe_arsip']);

        activity('dashboard')
            ->event('viewed')
            ->withProperties(['filters' => array_filter($filters)])
            ->log('View Dashboard');

        return Inertia::render('Executive/Dashboard', [
            'dashboard' => $monitoring->executive(array_filter($filters)),
            'filters' => $filters,
        ]);
    }
}
