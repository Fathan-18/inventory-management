<?php

namespace App\Services;

use App\Models\Inventory;
use App\Models\InventoryImage;
use App\Repositories\Contracts\InventoryRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class InventoryService
{
    public function __construct(
        private InventoryRepositoryInterface $repository
    ) {}

    public function paginate(array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->repository->paginate($filters, $perPage);
    }

    public function findOrFail(int $id): Inventory
    {
        $inventory = $this->repository->find($id);

        if (!$inventory) {
            throw new RuntimeException('Data inventaris tidak ditemukan.', 404);
        }

        return $inventory;
    }

    public function create(array $data, array $imageFiles = []): Inventory
    {
        $data['code'] = $this->repository->nextCode();
        $inventory = $this->repository->create($data);

        if (!empty($imageFiles)) {
            $this->addImages($inventory, $imageFiles);
        }

        return $inventory->fresh(['category', 'inventoryStatus', 'member', 'images']);
    }

    public function update(int $id, array $data, array $imageFiles = []): Inventory
    {
        $inventory = $this->findOrFail($id);
        $this->repository->update($inventory, $data);

        if (!empty($imageFiles)) {
            $this->addImages($inventory, $imageFiles);
        }

        return $inventory->fresh(['category', 'inventoryStatus', 'member', 'images']);
    }

    public function delete(int $id): void
    {
        $inventory = $this->findOrFail($id);
        $this->deleteAllImages($inventory);
        $this->repository->delete($inventory);
    }

    public function deleteImage(int $imageId): void
    {
        $image = InventoryImage::find($imageId);
        
        if (!$image) {
            throw new RuntimeException('Gambar tidak ditemukan.', 404);
        }

        $this->deleteImageFile($image->path);
        $image->delete();
    }

    private function addImages(Inventory $inventory, array $files): void
    {
        $existingCount = $inventory->images()->count();
        $allowed = max(0, 5 - $existingCount);
        $files = array_slice($files, 0, $allowed);
        $startOrder = $existingCount;

        foreach ($files as $index => $file) {
            $path = $this->storeImage($file);
            $inventory->images()->create([
                'path' => $path,
                'order' => $startOrder + $index,
            ]);
        }
    }

    private function deleteAllImages(Inventory $inventory): void
    {
        foreach ($inventory->images as $image) {
            $this->deleteImageFile($image->path);
        }
    }

    private function storeImage(UploadedFile $file): string
    {
        return $file->store('inventories', 'public');
    }

    private function deleteImageFile(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
