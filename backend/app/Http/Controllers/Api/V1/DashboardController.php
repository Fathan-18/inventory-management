<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Utils\ApiResponse;
use App\Services\DashboardService;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function __construct(
        private readonly DashboardService $dashboardService
    ) {}

    public function summary(): JsonResponse
    {
        $data = $this->dashboardService->getSummary();

        return response()->json([
            'success'      => true,
            'message'      => 'Dashboard summary retrieved successfully',
            'generated_at' => $this->dashboardService->getGeneratedAt(),
            'data'         => $data,
        ]);
    }
}
