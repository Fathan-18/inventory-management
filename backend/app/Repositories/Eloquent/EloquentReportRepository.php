<?php

namespace App\Repositories\Eloquent;

use App\Models\Inventory;
use App\Repositories\Contracts\ReportRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class EloquentReportRepository implements ReportRepositoryInterface
{
    public function getInventoryReport(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        return $this->buildBaseQuery($filters)
            ->with(['category', 'inventoryStatus', 'member.department', 'images'])
            ->latest('inventories.created_at')
            ->paginate($perPage);
    }

    public function getInventoryReportAll(array $filters)
    {
        return $this->buildBaseQuery($filters)
            ->with(['category', 'inventoryStatus', 'member.department']) // Images might not be needed for excel, but keeping query consistent is fine, actually let's not load images to save memory
            ->latest('inventories.created_at')
            ->get();
    }

    public function getInventoryReportSummary(array $filters): array
    {
        $query = $this->buildBaseQuery($filters);

        // Using aggregate functions for summary
        $totalItems = $query->sum('inventories.quantity');
        $totalValue = $query->sum('inventories.purchase_price');
        
        // Count assigned vs unassigned based on the filtered query
        $totalAssigned = (clone $query)->whereNotNull('inventories.member_id')->sum('inventories.quantity');
        $totalUnassigned = (clone $query)->whereNull('inventories.member_id')->sum('inventories.quantity');

        return [
            'total_items' => (int) $totalItems,
            'total_value' => (float) $totalValue,
            'total_assigned' => (int) $totalAssigned,
            'total_unassigned' => (int) $totalUnassigned,
        ];
    }

    /**
     * Build the base query for inventory reports with all filters applied.
     */
    private function buildBaseQuery(array $filters): Builder
    {
        $query = Inventory::query()
            ->leftJoin('members', 'members.id', '=', 'inventories.member_id')
            ->select('inventories.*'); // Avoid id collision

        if (!empty($filters['search'])) {
            $search = '%' . $filters['search'] . '%';
            $query->where(function ($q) use ($search) {
                $q->where('inventories.name', 'LIKE', $search)
                  ->orWhere('inventories.code', 'LIKE', $search)
                  ->orWhere('inventories.serial_number', 'LIKE', $search)
                  ->orWhere('members.name', 'LIKE', $search);
            });
        }

        if (!empty($filters['category_id'])) {
            $query->where('inventories.category_id', $filters['category_id']);
        }

        if (!empty($filters['inventory_status_id'])) {
            $query->where('inventories.inventory_status_id', $filters['inventory_status_id']);
        }

        if (!empty($filters['department_id'])) {
            $query->where('members.department_id', $filters['department_id']);
        }

        if (!empty($filters['assignment_status'])) {
            if ($filters['assignment_status'] === 'assigned') {
                $query->whereNotNull('inventories.member_id');
            } elseif ($filters['assignment_status'] === 'unassigned') {
                $query->whereNull('inventories.member_id');
            }
        }

        if (!empty($filters['purchase_date_start'])) {
            $query->whereDate('inventories.purchase_date', '>=', $filters['purchase_date_start']);
        }

        if (!empty($filters['purchase_date_end'])) {
            $query->whereDate('inventories.purchase_date', '<=', $filters['purchase_date_end']);
        }

        return $query;
    }
}
