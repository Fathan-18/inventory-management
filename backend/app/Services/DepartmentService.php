<?php

namespace App\Services;

use App\Models\Department;
use App\Repositories\Contracts\DepartmentRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class DepartmentService
{
    public function __construct(
        private readonly DepartmentRepositoryInterface $departmentRepository,
    ) {}

    public function listAll(): Collection
    {
        return $this->departmentRepository->all();
    }

    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return $this->departmentRepository->paginate($perPage);
    }

    public function findOrFail(int $id): Department
    {
        $department = $this->departmentRepository->find($id);

        if (! $department) {
            throw new ModelNotFoundException('Department not found.');
        }

        return $department;
    }

    public function create(array $data): Department
    {
        return $this->departmentRepository->create($data);
    }

    public function update(int $id, array $data): Department
    {
        $department = $this->findOrFail($id);

        return $this->departmentRepository->update($department, $data);
    }

    public function delete(int $id): void
    {
        $department = $this->findOrFail($id);

        if ($department->members()->exists()) {
            throw new \RuntimeException('Cannot delete department that has members.');
        }

        $this->departmentRepository->delete($department);
    }
}
