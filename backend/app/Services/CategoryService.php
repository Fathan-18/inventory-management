<?php

namespace App\Services;

use App\Models\Category;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use RuntimeException;

class CategoryService
{
    public function __construct(
        private CategoryRepositoryInterface $repository
    ) {}

    public function listAll(): Collection
    {
        return $this->repository->all();
    }

    public function paginate(int $perPage): LengthAwarePaginator
    {
        return $this->repository->paginate($perPage);
    }

    public function findOrFail(int $id): Category
    {
        $category = $this->repository->find($id);

        if (!$category) {
            throw new RuntimeException('Kategori tidak ditemukan.', 404);
        }

        return $category;
    }

    public function create(array $data): Category
    {
        return $this->repository->create($data);
    }

    public function update(int $id, array $data): Category
    {
        $category = $this->findOrFail($id);
        return $this->repository->update($category, $data);
    }

    public function delete(int $id): void
    {
        $category = $this->findOrFail($id);

        if ($category->inventories()->count() > 0) {
            throw new RuntimeException('Tidak dapat menghapus kategori karena sedang digunakan pada data inventaris.');
        }

        $this->repository->delete($category);
    }
}
