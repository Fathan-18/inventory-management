<?php

namespace App\Services;

use App\Http\Resources\Api\V1\InventoryResource;
use App\Repositories\Contracts\ReportRepositoryInterface;

class ReportService
{
    public function __construct(
        private readonly ReportRepositoryInterface $reportRepository
    ) {}

    /**
     * Get inventory report data and summary based on filters.
     *
     * @param array $filters
     * @param int $perPage
     * @return array
     */
    public function getInventoryReport(array $filters, int $perPage = 15): array
    {
        $summary = $this->reportRepository->getInventoryReportSummary($filters);
        $paginator = $this->reportRepository->getInventoryReport($filters, $perPage);
        
        $resourceCollection = InventoryResource::collection($paginator);
        $resourceResponse = $resourceCollection->response()->getData(true);

        return [
            'summary' => $summary,
            'report' => [
                'data' => $resourceResponse['data'],
                'meta' => $resourceResponse['meta'],
                'links' => $resourceResponse['links'],
            ],
        ];
    }
}
