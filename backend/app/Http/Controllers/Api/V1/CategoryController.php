<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreCategoryRequest;
use App\Http\Requests\Api\V1\UpdateCategoryRequest;
use App\Http\Resources\Api\V1\CategoryResource;
use App\Services\CategoryService;
use App\Utils\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;

class CategoryController extends Controller
{
    public function __construct(
        private CategoryService $service
    ) {}

    public function index(Request $request): JsonResponse
    {
        if ($request->query('all')) {
            $categories = $this->service->listAll();
            return ApiResponse::success(CategoryResource::collection($categories));
        }

        $perPage = (int) $request->query('per_page', 10);
        $categories = $this->service->paginate($perPage);

        return ApiResponse::success([
            'items' => CategoryResource::collection($categories->items()),
            'meta' => [
                'current_page' => $categories->currentPage(),
                'last_page' => $categories->lastPage(),
                'per_page' => $categories->perPage(),
                'total' => $categories->total(),
            ]
        ]);
    }

    public function store(StoreCategoryRequest $request): JsonResponse
    {
        $category = $this->service->create($request->validated());
        return ApiResponse::success(new CategoryResource($category), 'Kategori berhasil ditambahkan', 201);
    }

    public function show(int $id): JsonResponse
    {
        $category = $this->service->findOrFail($id);
        return ApiResponse::success(new CategoryResource($category));
    }

    public function update(UpdateCategoryRequest $request, int $id): JsonResponse
    {
        $category = $this->service->update($id, $request->validated());
        return ApiResponse::success(new CategoryResource($category), 'Kategori berhasil diperbarui');
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $this->service->delete($id);
            return ApiResponse::success(null, 'Kategori berhasil dihapus');
        } catch (RuntimeException $e) {
            return ApiResponse::error($e->getMessage(), 422);
        }
    }
}
