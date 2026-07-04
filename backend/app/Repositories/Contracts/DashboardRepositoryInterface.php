<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;

interface DashboardRepositoryInterface
{
    public function getTotalMembers(): int;
    public function getTotalInventory(): int;
    public function getTotalCategories(): int;
    public function getTotalDepartments(): int;
    public function getAssignedInventory(): int;
    public function getUnassignedInventory(): int;
    public function getInventoryByCategory(): SupportCollection;
    public function getInventoryByStatus(): SupportCollection;
    public function getRecentInventories(int $limit = 5): Collection;
    public function getRecentMembers(int $limit = 5): Collection;
}
