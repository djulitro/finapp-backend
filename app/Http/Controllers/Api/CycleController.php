<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Application\DTOs\CreateCycleDTO;
use App\Application\UseCases\Budget\CalculateBudgetDistribution;
use App\Application\UseCases\Cycle\CreateCycle;
use App\Application\UseCases\Cycle\GetCycleById;
use App\Application\UseCases\Cycle\GetCycles;
use App\Http\Controllers\Controller;
use App\Http\Requests\CreateCycleRequest;
use App\Http\Resources\CycleResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CycleController extends Controller
{
    public function __construct(
        private readonly CreateCycle $createCycle,
        private readonly GetCycles $getCycles,
        private readonly GetCycleById $getCycleById,
        private readonly CalculateBudgetDistribution $calculateBudget,
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $cycles = $this->getCycles->execute($request->user()->id);
        return CycleResource::collection($cycles);
    }

    public function store(CreateCycleRequest $request): JsonResponse
    {
        $dto = new CreateCycleDTO(
            userId: $request->user()->id,
            income: (float) $request->validated('income'),
            incomeDate: $request->validated('income_date'),
            notes: $request->validated('notes'),
        );

        $cycle = $this->createCycle->execute($dto);

        return response()->json(new CycleResource($cycle), 201);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $cycle = $this->getCycleById->execute($id, $request->user()->id);
        return response()->json(new CycleResource($cycle));
    }

    public function budget(Request $request, string $id): JsonResponse
    {
        $distribution = $this->calculateBudget->execute($id, $request->user()->id);
        return response()->json(['data' => $distribution]);
    }
}
