<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreMemberRequest;
use App\Http\Requests\Api\V1\UpdateMemberRequest;
use App\Http\Resources\Api\V1\MemberResource;
use App\Http\Responses\ApiResponse;
use App\Services\MemberService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function __construct(
        private readonly MemberService $memberService,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $members = $this->memberService->paginate(
            $request->only(['search', 'department_id', 'position_id', 'is_active']),
            (int) $request->get('per_page', 10),
        );

        return ApiResponse::success([
            'items' => MemberResource::collection($members),
            'meta' => [
                'current_page' => $members->currentPage(),
                'last_page' => $members->lastPage(),
                'per_page' => $members->perPage(),
                'total' => $members->total(),
            ],
        ], 'Members retrieved');
    }

    public function store(StoreMemberRequest $request): JsonResponse
    {
        $member = $this->memberService->create(
            $request->safe()->except('photo'),
            $request->file('photo'),
        );

        return ApiResponse::success(
            new MemberResource($member),
            'Member created',
            201,
        );
    }

    public function show(int $member): JsonResponse
    {
        return ApiResponse::success(
            new MemberResource($this->memberService->findOrFail($member)),
            'Member retrieved',
        );
    }

    public function update(UpdateMemberRequest $request, int $member): JsonResponse
    {
        $updated = $this->memberService->update(
            $member,
            $request->safe()->except('photo'),
            $request->file('photo'),
        );

        return ApiResponse::success(
            new MemberResource($updated),
            'Member updated',
        );
    }

    public function destroy(int $member): JsonResponse
    {
        $this->memberService->delete($member);

        return ApiResponse::success(null, 'Member deleted');
    }
}
