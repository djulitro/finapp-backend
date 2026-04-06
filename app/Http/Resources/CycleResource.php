<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Domain\Entities\Cycle;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Cycle */
class CycleResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        /** @var Cycle $cycle */
        $cycle = $this->resource;

        return [
            'id'             => $cycle->id(),
            'income'         => $cycle->income()->amount(),
            'income_date'    => $cycle->incomeDate()->format('Y-m-d'),
            'start_date'     => $cycle->startDate()->format('Y-m-d'),
            'end_date'       => $cycle->endDate()->format('Y-m-d'),
            'needs_budget'   => $cycle->needsBudget()->amount(),
            'wants_budget'   => $cycle->wantsBudget()->amount(),
            'savings_budget' => $cycle->savingsBudget()->amount(),
            'status'         => $cycle->status()->value(),
            'notes'          => $cycle->notes(),
        ];
    }
}
