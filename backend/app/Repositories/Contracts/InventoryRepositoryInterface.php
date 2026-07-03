<?php

namespace App\Repositories\Contracts;

use App\Models\Inventory;
use Illuminate\Pagination\LengthAwarePaginator;

interface InventoryRepositoryInterface
{
    public function paginate(array $filters, int $perPage): LengthAwarePaginator;

    public function find(int $id): ?Inventory;

    public function create(array $data): Inventory;

    public function update(Inventory $inventory, array $data): Inventory;

    public function delete(Inventory $inventory): bool;

    public function nextCode(): string;
}
