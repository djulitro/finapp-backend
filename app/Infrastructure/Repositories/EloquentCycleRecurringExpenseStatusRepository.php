<?php

declare(strict_types=1);

namespace App\Infrastructure\Repositories;

use App\Domain\Repositories\CycleRecurringExpenseStatusRepositoryInterface;
use App\Infrastructure\Models\CycleRecurringExpenseStatus;
use Illuminate\Support\Str;

class EloquentCycleRecurringExpenseStatusRepository implements CycleRecurringExpenseStatusRepositoryInterface
{
    public function markAsPaid(string $expenseId, string $cycleId): void
    {
        CycleRecurringExpenseStatus::updateOrCreate(
            [
                'cycle_id'              => $cycleId,
                'recurring_expense_id'  => $expenseId,
            ],
            [
                'id'       => (string) Str::uuid(),
                'status'   => 'paid',
                'paid_at'  => now(),
            ]
        );
    }

    public function markAsPending(string $expenseId, string $cycleId): void
    {
        CycleRecurringExpenseStatus::updateOrCreate(
            [
                'cycle_id'             => $cycleId,
                'recurring_expense_id' => $expenseId,
            ],
            [
                'id'      => (string) Str::uuid(),
                'status'  => 'pending',
                'paid_at' => null,
            ]
        );
    }

    public function getStatus(string $expenseId, string $cycleId): string
    {
        $record = CycleRecurringExpenseStatus::where('cycle_id', $cycleId)
            ->where('recurring_expense_id', $expenseId)
            ->first();

        return $record?->status ?? 'pending';
    }

    public function getStatusesForCycle(string $cycleId): array
    {
        return CycleRecurringExpenseStatus::where('cycle_id', $cycleId)
            ->get()
            ->keyBy('recurring_expense_id')
            ->map(fn ($r) => $r->status)
            ->toArray();
    }
}
