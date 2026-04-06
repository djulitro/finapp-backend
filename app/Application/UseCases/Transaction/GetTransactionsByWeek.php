<?php

declare(strict_types=1);

namespace App\Application\UseCases\Transaction;

use App\Domain\Entities\Transaction;
use App\Domain\Repositories\TransactionRepositoryInterface;

class GetTransactionsByWeek
{
    public function __construct(
        private readonly TransactionRepositoryInterface $transactionRepository,
    ) {}

    /** @return Transaction[] */
    public function execute(string $weekId): array
    {
        return $this->transactionRepository->findByWeekId($weekId);
    }
}
