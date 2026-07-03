<?php

namespace App\Repositories\Contracts;

use App\Models\InventoryStatus;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface InventoryStatusRepositoryInterface
{
    public function all(): Collection;

    public function paginate(int $perPage): LengthAwarePaginator;

    public function find(int $id): ?InventoryStatus;

    public function create(array $data): InventoryStatus;

    public function update(InventoryStatus $status, array $data): InventoryStatus;

    public function delete(InventoryStatus $status): bool;
}
