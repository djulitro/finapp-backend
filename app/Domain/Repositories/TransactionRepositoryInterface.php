<?php

declare(strict_types=1);

namespace App\Domain\Repositories;

use App\Domain\Entities\Transaction;

interface TransactionRepositoryInterface
{
    public function findById(string $id): ?Transaction;

    /** @return Transaction[] */
    public function findByWeekId(string $weekId): array;

    /** @return Transaction[] */
    public function findByUserId(string $userId): array;

    public function save(Transaction $transaction): void;

    public function delete(string $id): void;
}
