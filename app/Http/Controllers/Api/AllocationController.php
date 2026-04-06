<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Application\DTOs\AllocateNeedsRemainingDTO;
use App\Application\UseCases\Allocation\AllocateNeedsRemaining;
use App\Http\Controllers\Controller;
use App\Http\Requests\AllocateNeedsRemainingRequest;
use App\Http\Resources\AllocationResource;
use Illuminate\Http\JsonResponse;

class AllocationController extends Controller
{
    public function __construct(
        private readonly AllocateNeedsRemaining $allocate,
    ) {}

    public function store(AllocateNeedsRemainingRequest $request, string $cycleId): JsonResponse
    {
        $dto = new AllocateNeedsRemainingDTO(
            cycleId: $cycleId,
            userId: $request->user()->id,
            amount: (float) $request->validated('amount'),
            target: $request->validated('target'),
            notes: $request->validated('notes'),
        );

        $allocation = $this->allocate->execute($dto);

        return response()->json(new AllocationResource($allocation), 201);
    }
}
