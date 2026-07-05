<?php

namespace App\Services;

use App\Http\Resources\Api\V1\InventoryResource;
use App\Http\Resources\Api\V1\MemberResource;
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
                'total_members'      => $this->dashboardRepository->getTotalMembers(),
                'total_inventory'    => $this->dashboardRepository->getTotalInventory(),
                'total_categories'   => $this->dashboardRepository->getTotalCategories(),
                'total_departments'  => $this->dashboardRepository->getTotalDepartments(),
                'assigned_inventory'   => $this->dashboardRepository->getAssignedInventory(),
                'unassigned_inventory' => $this->dashboardRepository->getUnassignedInventory(),
            ],
            'charts' => [
                'by_category' => $inventoryByCategory->values(),
                'by_status'   => $inventoryByStatus->values(),
            ],
            'recent' => [
                'inventories' => InventoryResource::collection($this->dashboardRepository->getRecentInventories()),
                'members'     => MemberResource::collection($this->dashboardRepository->getRecentMembers()),
            ],
        ];
    }

    public function getGeneratedAt(): string
    {
        return Carbon::now()->toIso8601String();
    }
}
