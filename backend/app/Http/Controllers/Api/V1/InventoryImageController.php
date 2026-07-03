<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\InventoryService;
use App\Utils\ApiResponse;
use Illuminate\Http\JsonResponse;
use RuntimeException;

class InventoryImageController extends Controller
{
    public function __construct(
        private InventoryService $service
    ) {}

    public function destroy(int $inventoryId, int $imageId): JsonResponse
    {
        try {
            $this->service->deleteImage($imageId);
            return ApiResponse::success(null, 'Gambar berhasil dihapus');
        } catch (RuntimeException $e) {
            return ApiResponse::error($e->getMessage(), 404);
        }
    }
}
