<?php

declare(strict_types=1);

namespace App\Application\UseCases\RecurringExpense;

use App\Application\DTOs\UpdateRecurringExpenseDTO;
use App\Domain\Entities\RecurringExpense;
use App\Domain\Repositories\RecurringExpenseRepositoryInterface;
use App\Domain\ValueObjects\Money;

class UpdateRecurringExpense
{
    public function __construct(
        private readonly RecurringExpenseRepositoryInterface $expenseRepository,
    ) {}

    public function execute(UpdateRecurringExpenseDTO $dto, string $userId): RecurringExpense
    {
        $expense = $this->expenseRepository->findById($dto->expenseId);

        if ($expense === null || $expense->userId() !== $userId) {
            throw new \DomainException("Recurring expense not found: {$dto->expenseId}");
        }

        $expense->update(
            name: $dto->name,
            amount: new Money($dto->amount),
            type: $dto->type,
            startDate: new \DateTimeImmutable($dto->startDate),
            endDate: $dto->endDate !== null ? new \DateTimeImmutable($dto->endDate) : null,
            isActive: $dto->isActive,
        );

        $this->expenseRepository->save($expense);

        return $expense;
    }
}
