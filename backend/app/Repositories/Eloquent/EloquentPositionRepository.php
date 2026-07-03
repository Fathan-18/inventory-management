<?php

namespace App\Repositories\Eloquent;

use App\Models\Position;
use App\Repositories\Contracts\PositionRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class EloquentPositionRepository implements PositionRepositoryInterface
{
    public function all(): Collection
    {
        return Position::query()->orderBy('name')->get();
    }

    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return Position::query()->orderBy('name')->paginate($perPage);
    }

    public function find(int $id): ?Position
    {
        return Position::query()->find($id);
    }

    public function create(array $data): Position
    {
        return Position::query()->create($data);
    }

    public function update(Position $position, array $data): Position
    {
        $position->update($data);

        return $position->fresh();
    }

    public function delete(Position $position): bool
    {
        return (bool) $position->delete();
    }
}
