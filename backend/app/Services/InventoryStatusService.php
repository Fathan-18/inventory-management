<?php

namespace App\Services;

use App\Models\InventoryStatus;
use App\Repositories\Contracts\InventoryStatusRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use RuntimeException;

class InventoryStatusService
{
    public function __construct(
        private InventoryStatusRepositoryInterface $repository
    ) {}

    public function listAll(): Collection
    {
        return $this->repository->all();
    }

    public function paginate(int $perPage): LengthAwarePaginator
    {
        return $this->repository->paginate($perPage);
    }

    public function findOrFail(int $id): InventoryStatus
    {
        $status = $this->repository->find($id);

        if (!$status) {
            throw new RuntimeException('Status inventaris tidak ditemukan.', 404);
        }

        return $status;
    }

    public function create(array $data): InventoryStatus
    {
        return $this->repository->create($data);
    }

    public function update(int $id, array $data): InventoryStatus
    {
        $status = $this->findOrFail($id);
        return $this->repository->update($status, $data);
    }

    public function delete(int $id): void
    {
        $status = $this->findOrFail($id);

        if ($status->inventories()->count() > 0) {
            throw new RuntimeException('Tidak dapat menghapus status karena sedang digunakan pada data inventaris.');
        }

        $this->repository->delete($status);
    }
}
