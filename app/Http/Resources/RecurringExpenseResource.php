<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Domain\Entities\RecurringExpense;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin RecurringExpense */
class RecurringExpenseResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        /** @var RecurringExpense $expense */
        $expense = $this->resource;

        return [
            'id'         => $expense->id(),
            'name'       => $expense->name(),
            'amount'     => $expense->amount()->amount(),
            'type'       => $expense->type(),
            'start_date' => $expense->startDate()->format('Y-m-d'),
            'end_date'   => $expense->endDate()?->format('Y-m-d'),
            'is_active'  => $expense->isActive(),
        ];
    }
}
