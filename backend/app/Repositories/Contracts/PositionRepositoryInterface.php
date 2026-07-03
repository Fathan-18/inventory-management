<?php

namespace App\Repositories\Contracts;

use App\Models\Position;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface PositionRepositoryInterface
{
    public function all(): Collection;

    public function paginate(int $perPage = 15): LengthAwarePaginator;

    public function find(int $id): ?Position;

    public function create(array $data): Position;

    public function update(Position $position, array $data): Position;

    public function delete(Position $position): bool;
}
