<?php

declare(strict_types=1);

namespace App\Application\UseCases\Savings;

use App\Domain\Entities\SavingsTransaction;
use App\Domain\Repositories\SavingsTransactionRepositoryInterface;

class GetSavingsTransactions
{
    public function __construct(
        private readonly SavingsTransactionRepositoryInterface $savingsRepository,
    ) {}

    /**
     * @return array{transactions: SavingsTransaction[], balance: float}
     */
    public function execute(string $userId): array
    {
        $transactions = $this->savingsRepository->findByUserId($userId);
        $balance      = $this->savingsRepository->getBalanceByUserId($userId);

        return [
            'transactions' => $transactions,
            'balance'      => $balance,
        ];
    }
}
