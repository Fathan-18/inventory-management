<?php

namespace App\Repositories\Eloquent;

use App\Models\InventoryStatus;
use App\Repositories\Contracts\InventoryStatusRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class EloquentInventoryStatusRepository implements InventoryStatusRepositoryInterface
{
    public function all(): Collection
    {
        return InventoryStatus::query()->orderBy('name')->get();
    }

    public function paginate(int $perPage): LengthAwarePaginator
    {
        return InventoryStatus::query()->orderBy('name')->paginate($perPage);
    }

    public function find(int $id): ?InventoryStatus
    {
        return InventoryStatus::find($id);
    }

    public function create(array $data): InventoryStatus
    {
        return InventoryStatus::create($data);
    }

    public function update(InventoryStatus $status, array $data): InventoryStatus
    {
        $status->update($data);
        return $status;
    }

    public function delete(InventoryStatus $status): bool
    {
        return (bool) $status->delete();
    }
}
