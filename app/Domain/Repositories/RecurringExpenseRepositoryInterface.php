<?php

declare(strict_types=1);

namespace App\Domain\Repositories;

use App\Domain\Entities\RecurringExpense;

interface RecurringExpenseRepositoryInterface
{
    public function findById(string $id): ?RecurringExpense;

    /** @return RecurringExpense[] */
    public function findByUserId(string $userId): array;

    /** @return RecurringExpense[] only active expenses */
    public function findActiveByUserId(string $userId): array;

    public function save(RecurringExpense $expense): void;

    public function delete(string $id): void;
}
