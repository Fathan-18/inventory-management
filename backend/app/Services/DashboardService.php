<?php

namespace App\Services;

use App\Repositories\Contracts\DashboardRepositoryInterface;
use Carbon\Carbon;

class DashboardService
{
    public function __construct(
        private readonly DashboardRepositoryInterface $dashboardRepository
    ) {}

    public function getSummary(): array
    {
        $inventoryByCategory = $this->dashboardRepository->getInventoryByCategory()->map(function ($item) {
            return [
                'label' => $item->category ? $item->category->name : 'Tanpa Kategori',
                'value' => (int) $item->count,
            ];
        });

        $inventoryByStatus = $this->dashboardRepository->getInventoryByStatus()->map(function ($item) {
            return [
                'label' => $item->inventoryStatus ? $item->inventoryStatus->name : 'Tanpa Status',
                'value' => (int) $item->count,
            ];
        });

        return [
            'summary' => [
                'total_members' => $this->dashboardRepository->getTotalMembers(),
                'total_inventory' => $this->dashboardRepository->getTotalInventory(),
                'total_categories' => $this->dashboardRepository->getTotalCategories(),
                'total_departments' => $this->dashboardRepository->getTotalDepartments(),
                'assigned_inventory' => $this->dashboardRepository->getAssignedInventory(),
                'unassigned_inventory' => $this->dashboardRepository->getUnassignedInventory(),
            ],
            'charts' => [
                'by_category' => $inventoryByCategory,
                'by_status' => $inventoryByStatus,
            ],
            'recent' => [
                'inventories' => $this->dashboardRepository->getRecentInventories(),
                'members' => $this->dashboardRepository->getRecentMembers(),
            ],
            'generated_at' => Carbon::now()->toIso8601String(),
        ];
    }
}
