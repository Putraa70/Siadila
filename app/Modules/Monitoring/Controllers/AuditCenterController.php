<?php

namespace App\Modules\Monitoring\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Monitoring\Services\MonitoringService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AuditCenterController extends Controller
{
    public function __invoke(Request $request, MonitoringService $monitoring): Response
    {
        $filters = $request->only(['search', 'user_id', 'module', 'action', 'from_date', 'to_date', 'per_page']);

        return Inertia::render('Audit/Index', [
            'auditLogs' => $monitoring->audit(array_filter($filters)),
            'filters' => $filters,
        ]);
    }
}
