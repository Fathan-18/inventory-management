<?php

namespace App\Repositories\Eloquent;

use App\Models\Inventory;
use App\Repositories\Contracts\InventoryRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class EloquentInventoryRepository implements InventoryRepositoryInterface
{
    public function paginate(array $filters, int $perPage): LengthAwarePaginator
    {
        $query = Inventory::query()
            ->with(['category', 'inventoryStatus', 'member.department', 'images'])
            ->leftJoin('members', 'members.id', '=', 'inventories.member_id')
            ->select('inventories.*'); // To avoid id collision with joined table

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

        return $query->orderBy('inventories.created_at', 'desc')->paginate($perPage);
    }

    public function find(int $id): ?Inventory
    {
        return Inventory::query()
            ->with(['category', 'inventoryStatus', 'member.department', 'images'])
            ->find($id);
    }

    public function create(array $data): Inventory
    {
        return Inventory::query()->create($data)->load(['category', 'inventoryStatus', 'member', 'images']);
    }

    public function update(Inventory $inventory, array $data): Inventory
    {
        $inventory->update($data);
        return $inventory->fresh(['category', 'inventoryStatus', 'member', 'images']);
    }

    public function delete(Inventory $inventory): bool
    {
        return (bool) $inventory->delete();
    }

    public function nextCode(): string
    {
        // Using raw query to get the max id even from soft deleted records
        $max = DB::table('inventories')->max('id') ?? 0;
        return 'INV-' . str_pad($max + 1, 6, '0', STR_PAD_LEFT);
    }
}
