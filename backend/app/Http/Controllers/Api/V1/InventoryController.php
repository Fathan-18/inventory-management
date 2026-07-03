<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreInventoryRequest;
use App\Http\Requests\Api\V1\UpdateInventoryRequest;
use App\Http\Resources\Api\V1\InventoryResource;
use App\Services\InventoryService;
use App\Utils\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function __construct(
        private InventoryService $service
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->only([
            'search',
            'category_id',
            'inventory_status_id',
            'department_id'
        ]);
        $perPage = (int) $request->query('per_page', 10);
        
        $inventories = $this->service->paginate($filters, $perPage);

        return ApiResponse::success([
            'items' => InventoryResource::collection($inventories->items()),
            'meta' => [
                'current_page' => $inventories->currentPage(),
                'last_page' => $inventories->lastPage(),
                'per_page' => $inventories->perPage(),
                'total' => $inventories->total(),
            ]
        ]);
    }

    public function store(StoreInventoryRequest $request): JsonResponse
    {
        $data = $request->safe()->except('images');
        $images = $request->file('images', []);
        
        $inventory = $this->service->create($data, $images);
        
        return ApiResponse::success(new InventoryResource($inventory), 'Data inventaris berhasil ditambahkan', 201);
    }

    public function show(int $id): JsonResponse
    {
        $inventory = $this->service->findOrFail($id);
        return ApiResponse::success(new InventoryResource($inventory));
    }

    public function update(UpdateInventoryRequest $request, int $id): JsonResponse
    {
        $data = $request->safe()->except('images');
        $images = $request->file('images', []);
        
        $inventory = $this->service->update($id, $data, $images);
        
        return ApiResponse::success(new InventoryResource($inventory), 'Data inventaris berhasil diperbarui');
    }

    public function destroy(int $id): JsonResponse
    {
        $this->service->delete($id);
        return ApiResponse::success(null, 'Data inventaris berhasil dihapus');
    }
}
