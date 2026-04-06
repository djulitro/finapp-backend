<?php

declare(strict_types=1);

namespace App\Domain\Repositories;

use App\Domain\Entities\SavingsTransaction;

interface SavingsTransactionRepositoryInterface
{
    public function findById(string $id): ?SavingsTransaction;

    /** @return SavingsTransaction[] */
    public function findByUserId(string $userId): array;

    /** @return SavingsTransaction[] */
    public function findByCycleId(string $cycleId): array;

    /** Current balance = sum(deposits) - sum(withdrawals) */
    public function getBalanceByUserId(string $userId): float;

    public function save(SavingsTransaction $transaction): void;

    public function delete(string $id): void;
}
