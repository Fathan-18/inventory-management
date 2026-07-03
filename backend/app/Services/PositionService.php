<?php

namespace App\Services;

use App\Models\Position;
use App\Repositories\Contracts\PositionRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class PositionService
{
    public function __construct(
        private readonly PositionRepositoryInterface $positionRepository,
    ) {}

    public function listAll(): Collection
    {
        return $this->positionRepository->all();
    }

    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return $this->positionRepository->paginate($perPage);
    }

    public function findOrFail(int $id): Position
    {
        $position = $this->positionRepository->find($id);

        if (! $position) {
            throw new ModelNotFoundException('Position not found.');
        }

        return $position;
    }

    public function create(array $data): Position
    {
        return $this->positionRepository->create($data);
    }

    public function update(int $id, array $data): Position
    {
        $position = $this->findOrFail($id);

        return $this->positionRepository->update($position, $data);
    }

    public function delete(int $id): void
    {
        $position = $this->findOrFail($id);

        if ($position->members()->exists()) {
            throw new \RuntimeException('Cannot delete position that has members.');
        }

        $this->positionRepository->delete($position);
    }
}
