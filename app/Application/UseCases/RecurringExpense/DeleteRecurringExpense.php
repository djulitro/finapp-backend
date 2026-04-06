<?php

declare(strict_types=1);

namespace App\Application\UseCases\RecurringExpense;

use App\Domain\Repositories\RecurringExpenseRepositoryInterface;

class DeleteRecurringExpense
{
    public function __construct(
        private readonly RecurringExpenseRepositoryInterface $expenseRepository,
    ) {}

    public function execute(string $expenseId, string $userId): void
    {
        $expense = $this->expenseRepository->findById($expenseId);

        if ($expense === null || $expense->userId() !== $userId) {
            throw new \DomainException("Recurring expense not found: {$expenseId}");
        }

        $this->expenseRepository->delete($expenseId);
    }
}
