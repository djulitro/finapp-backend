<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Domain\Entities\Week;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Week */
class WeekResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        /** @var Week $week */
        $week = $this->resource;

        return [
            'id'              => $week->id(),
            'cycle_id'        => $week->cycleId(),
            'week_number'     => $week->weekNumber(),
            'start_date'      => $week->startDate()->format('Y-m-d'),
            'end_date'        => $week->endDate()->format('Y-m-d'),
            'budget_base'     => $week->budgetBase()->amount(),
            'budget_adjusted' => $week->budgetAdjusted()?->amount(),
            'effective_budget' => $week->effectiveBudget()->amount(),
            'spent'           => $week->spent()->amount(),
            'remaining'       => $week->remaining()->amount(),
        ];
    }
}
