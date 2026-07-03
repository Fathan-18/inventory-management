<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StorePositionRequest;
use App\Http\Requests\Api\V1\UpdatePositionRequest;
use App\Http\Resources\Api\V1\PositionResource;
use App\Http\Responses\ApiResponse;
use App\Services\PositionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PositionController extends Controller
{
    public function __construct(
        private readonly PositionService $positionService,
    ) {}

    public function index(Request $request): JsonResponse
    {
        if ($request->boolean('all')) {
            return ApiResponse::success(
                PositionResource::collection($this->positionService->listAll()),
                'Positions retrieved',
            );
        }

        $positions = $this->positionService->paginate(
            (int) $request->get('per_page', 15),
        );

        return ApiResponse::success([
            'items' => PositionResource::collection($positions),
            'meta' => [
                'current_page' => $positions->currentPage(),
                'last_page' => $positions->lastPage(),
                'per_page' => $positions->perPage(),
                'total' => $positions->total(),
            ],
        ], 'Positions retrieved');
    }

    public function store(StorePositionRequest $request): JsonResponse
    {
        $position = $this->positionService->create($request->validated());

        return ApiResponse::success(
            new PositionResource($position),
            'Position created',
            201,
        );
    }

    public function show(int $position): JsonResponse
    {
        return ApiResponse::success(
            new PositionResource($this->positionService->findOrFail($position)),
            'Position retrieved',
        );
    }

    public function update(UpdatePositionRequest $request, int $position): JsonResponse
    {
        $updated = $this->positionService->update($position, $request->validated());

        return ApiResponse::success(
            new PositionResource($updated),
            'Position updated',
        );
    }

    public function destroy(int $position): JsonResponse
    {
        try {
            $this->positionService->delete($position);
        } catch (\RuntimeException $exception) {
            return ApiResponse::error($exception->getMessage(), 422);
        }

        return ApiResponse::success(null, 'Position deleted');
    }
}
