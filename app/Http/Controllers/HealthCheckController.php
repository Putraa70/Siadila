<?php

namespace App\Http\Controllers;

use App\Support\Health\HealthCheckService;
use Illuminate\Http\JsonResponse;

class HealthCheckController extends Controller
{
    public function __invoke(HealthCheckService $health): JsonResponse
    {
        $payload = $health->check();

        return response()->json($payload, $payload['status'] === 'DOWN' ? 503 : 200);
    }
}
