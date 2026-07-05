<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Report\InventoryReportRequest;
use App\Services\ReportService;
use App\Utils\ApiResponse;
use Illuminate\Http\JsonResponse;

class ReportController extends Controller
{
    public function __construct(
        private readonly ReportService $reportService
    ) {}

    /**
     * Get inventory report with summary.
     */
    public function inventory(InventoryReportRequest $request): JsonResponse
    {
        $filters = $request->validated();
        $perPage = (int) $request->input('per_page', 15);
        
        $data = $this->reportService->getInventoryReport($filters, $perPage);

        return ApiResponse::success(
            $data,
            'Inventory report retrieved successfully'
        );
    }
}
