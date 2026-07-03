<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreDepartmentRequest;
use App\Http\Requests\Api\V1\UpdateDepartmentRequest;
use App\Http\Resources\Api\V1\DepartmentResource;
use App\Http\Responses\ApiResponse;
use App\Services\DepartmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function __construct(
        private readonly DepartmentService $departmentService,
    ) {}

    public function index(Request $request): JsonResponse
    {
        if ($request->boolean('all')) {
            return ApiResponse::success(
                DepartmentResource::collection($this->departmentService->listAll()),
                'Departments retrieved',
            );
        }

        $departments = $this->departmentService->paginate(
            (int) $request->get('per_page', 15),
        );

        return ApiResponse::success([
            'items' => DepartmentResource::collection($departments),
            'meta' => [
                'current_page' => $departments->currentPage(),
                'last_page' => $departments->lastPage(),
                'per_page' => $departments->perPage(),
                'total' => $departments->total(),
            ],
        ], 'Departments retrieved');
    }

    public function store(StoreDepartmentRequest $request): JsonResponse
    {
        $department = $this->departmentService->create($request->validated());

        return ApiResponse::success(
            new DepartmentResource($department),
            'Department created',
            201,
        );
    }

    public function show(int $department): JsonResponse
    {
        return ApiResponse::success(
            new DepartmentResource($this->departmentService->findOrFail($department)),
            'Department retrieved',
        );
    }

    public function update(UpdateDepartmentRequest $request, int $department): JsonResponse
    {
        $updated = $this->departmentService->update($department, $request->validated());

        return ApiResponse::success(
            new DepartmentResource($updated),
            'Department updated',
        );
    }

    public function destroy(int $department): JsonResponse
    {
        try {
            $this->departmentService->delete($department);
        } catch (\RuntimeException $exception) {
            return ApiResponse::error($exception->getMessage(), 422);
        }

        return ApiResponse::success(null, 'Department deleted');
    }
}
