<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreInventoryStatusRequest;
use App\Http\Requests\Api\V1\UpdateInventoryStatusRequest;
use App\Http\Resources\Api\V1\InventoryStatusResource;
use App\Services\InventoryStatusService;
use App\Utils\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;

class InventoryStatusController extends Controller
{
    public function __construct(
        private InventoryStatusService $service
    ) {}

    public function index(Request $request): JsonResponse
    {
        if ($request->query('all')) {
            $statuses = $this->service->listAll();
            return ApiResponse::success(InventoryStatusResource::collection($statuses));
        }

        $perPage = (int) $request->query('per_page', 10);
        $statuses = $this->service->paginate($perPage);

        return ApiResponse::success([
            'items' => InventoryStatusResource::collection($statuses->items()),
            'meta' => [
                'current_page' => $statuses->currentPage(),
                'last_page' => $statuses->lastPage(),
                'per_page' => $statuses->perPage(),
                'total' => $statuses->total(),
            ]
        ]);
    }

    public function store(StoreInventoryStatusRequest $request): JsonResponse
    {
        $status = $this->service->create($request->validated());
        return ApiResponse::success(new InventoryStatusResource($status), 'Status inventaris berhasil ditambahkan', 201);
    }

    public function show(int $id): JsonResponse
    {
        $status = $this->service->findOrFail($id);
        return ApiResponse::success(new InventoryStatusResource($status));
    }

    public function update(UpdateInventoryStatusRequest $request, int $id): JsonResponse
    {
        $status = $this->service->update($id, $request->validated());
        return ApiResponse::success(new InventoryStatusResource($status), 'Status inventaris berhasil diperbarui');
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $this->service->delete($id);
            return ApiResponse::success(null, 'Status inventaris berhasil dihapus');
        } catch (RuntimeException $e) {
            return ApiResponse::error($e->getMessage(), 422);
        }
    }
}
