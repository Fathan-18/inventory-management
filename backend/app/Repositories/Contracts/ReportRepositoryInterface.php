<?php

namespace App\Repositories\Contracts;

use Illuminate\Pagination\LengthAwarePaginator;

interface ReportRepositoryInterface
{
    /**
     * Get paginated inventory report based on filters.
     *
     * @param array $filters
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getInventoryReport(array $filters, int $perPage = 15): LengthAwarePaginator;

    /**
     * Get summary metrics for the inventory report based on filters.
     *
     * @param array $filters
     * @return array
     */
    public function getInventoryReportSummary(array $filters): array;

    /**
     * Get all inventory report data based on filters without pagination (for export).
     *
     * @param array $filters
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getInventoryReportAll(array $filters);
}
