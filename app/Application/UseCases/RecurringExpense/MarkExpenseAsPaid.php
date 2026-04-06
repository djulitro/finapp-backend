<?php

declare(strict_types=1);

namespace App\Application\UseCases\RecurringExpense;

use App\Domain\Repositories\CycleRecurringExpenseStatusRepositoryInterface;
use App\Domain\Repositories\RecurringExpenseRepositoryInterface;

/**
 * Marks a recurring expense as paid within a specific cycle.
 * This is visual-only — it does NOT affect budget calculations.
 */
class MarkExpenseAsPaid
{
    public function __construct(
        private readonly RecurringExpenseRepositoryInterface $expenseRepository,
        private readonly CycleRecurringExpenseStatusRepositoryInterface $statusRepository,
    ) {}

    public function execute(string $expenseId, string $cycleId, string $userId): void
    {
        $expense = $this->expenseRepository->findById($expenseId);

        if ($expense === null || $expense->userId() !== $userId) {
            throw new \DomainException("Recurring expense not found: {$expenseId}");
        }

        $this->statusRepository->markAsPaid($expenseId, $cycleId);
    }
}
