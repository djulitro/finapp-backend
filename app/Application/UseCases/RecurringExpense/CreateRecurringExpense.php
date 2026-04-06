<?php

declare(strict_types=1);

namespace App\Application\UseCases\RecurringExpense;

use App\Application\DTOs\CreateRecurringExpenseDTO;
use App\Domain\Entities\RecurringExpense;
use App\Domain\Repositories\RecurringExpenseRepositoryInterface;
use App\Domain\ValueObjects\Money;
use Illuminate\Support\Str;

class CreateRecurringExpense
{
    public function __construct(
        private readonly RecurringExpenseRepositoryInterface $expenseRepository,
    ) {}

    public function execute(CreateRecurringExpenseDTO $dto): RecurringExpense
    {
        $expense = new RecurringExpense(
            id: (string) Str::uuid(),
            userId: $dto->userId,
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
