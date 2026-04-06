<?php

declare(strict_types=1);

namespace App\Application\UseCases\RecurringExpense;

use App\Domain\Entities\RecurringExpense;
use App\Domain\Repositories\RecurringExpenseRepositoryInterface;

class GetRecurringExpenses
{
    public function __construct(
        private readonly RecurringExpenseRepositoryInterface $expenseRepository,
    ) {}

    /** @return RecurringExpense[] */
    public function execute(string $userId): array
    {
        return $this->expenseRepository->findByUserId($userId);
    }
}
