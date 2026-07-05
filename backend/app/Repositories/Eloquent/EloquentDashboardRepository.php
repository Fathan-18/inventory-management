<?php

namespace App\Repositories\Eloquent;

use App\Models\Category;
use App\Models\Department;
use App\Models\Inventory;
use App\Models\Member;
use App\Repositories\Contracts\DashboardRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;

class EloquentDashboardRepository implements DashboardRepositoryInterface
{
    public function getTotalMembers(): int
    {
        return Member::count();
    }

    public function getTotalInventory(): int
    {
        return (int) Inventory::sum('quantity');
    }

    public function getTotalCategories(): int
    {
        return Category::count();
    }

    public function getTotalDepartments(): int
    {
        return Department::count();
    }

    public function getAssignedInventory(): int
    {
        return (int) Inventory::whereNotNull('member_id')->sum('quantity');
    }

    public function getUnassignedInventory(): int
    {
        return (int) Inventory::whereNull('member_id')->sum('quantity');
    }

    public function getInventoryByCategory(): SupportCollection
    {
        return Inventory::selectRaw('category_id, sum(quantity) as count')
            ->with('category:id,name')
            ->groupBy('category_id')
            ->get();
    }

    public function getInventoryByStatus(): SupportCollection
    {
        return Inventory::selectRaw('inventory_status_id, sum(quantity) as count')
            ->with('inventoryStatus:id,name')
            ->groupBy('inventory_status_id')
            ->get();
    }

    public function getRecentInventories(int $limit = 5): Collection
    {
        return Inventory::with(['category:id,name', 'inventoryStatus:id,name', 'member:id,name', 'images'])
            ->latest()
            ->take($limit)
            ->get();
    }

    public function getRecentMembers(int $limit = 5): Collection
    {
        return Member::with(['department:id,name', 'position:id,name'])
            ->latest()
            ->take($limit)
            ->get();
    }
}
