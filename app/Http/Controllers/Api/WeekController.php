<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Application\DTOs\UpdateWeekDTO;
use App\Application\UseCases\Week\GetWeeksByCycle;
use App\Application\UseCases\Week\UpdateWeek;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateWeekRequest;
use App\Http\Resources\WeekResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class WeekController extends Controller
{
    public function __construct(
        private readonly GetWeeksByCycle $getWeeks,
        private readonly UpdateWeek $updateWeek,
    ) {}

    public function byCycle(string $cycleId): AnonymousResourceCollection
    {
        $weeks = $this->getWeeks->execute($cycleId);
        return WeekResource::collection($weeks);
    }

    public function update(UpdateWeekRequest $request, string $id): JsonResponse
    {
        $dto = new UpdateWeekDTO(
            weekId: $id,
            budgetAdjusted: $request->validated('budget_adjusted') !== null
                ? (float) $request->validated('budget_adjusted')
                : null,
        );

        $week = $this->updateWeek->execute($dto);

        return response()->json(new WeekResource($week));
    }
}
