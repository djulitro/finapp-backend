<?php

declare(strict_types=1);

namespace App\Domain\Repositories;

interface CycleRecurringExpenseStatusRepositoryInterface
{
    /**
     * Mark an expense as paid within a cycle.
     * Creates the status record if it does not exist.
     */
    public function markAsPaid(string $expenseId, string $cycleId): void;

    /**
     * Reset an expense status back to pending within a cycle.
     */
    public function markAsPending(string $expenseId, string $cycleId): void;

    /**
     * Get the status for a specific expense in a specific cycle.
     * Returns 'pending' if no record exists.
     */
    public function getStatus(string $expenseId, string $cycleId): string;

    /**
     * Get all statuses for a cycle, keyed by expense_id.
     *
     * @return array<string, string>  [ expense_id => status ]
     */
    public function getStatusesForCycle(string $cycleId): array;
}
