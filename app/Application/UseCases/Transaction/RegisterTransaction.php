<?php

declare(strict_types=1);

namespace App\Application\UseCases\Transaction;

use App\Application\DTOs\RegisterTransactionDTO;
use App\Domain\Entities\Transaction;
use App\Domain\Repositories\TransactionRepositoryInterface;
use App\Domain\Repositories\WeekRepositoryInterface;
use App\Domain\ValueObjects\Money;
use Illuminate\Support\Str;

class RegisterTransaction
{
    public function __construct(
        private readonly TransactionRepositoryInterface $transactionRepository,
        private readonly WeekRepositoryInterface $weekRepository,
    ) {}

    public function execute(RegisterTransactionDTO $dto): Transaction
    {
        $week = $this->weekRepository->findById($dto->weekId);

        if ($week === null) {
            throw new \DomainException("Week not found: {$dto->weekId}");
        }

        $amount      = new Money($dto->amount);
        $transaction = new Transaction(
            id: (string) Str::uuid(),
            userId: $dto->userId,
            weekId: $dto->weekId,
            amount: $amount,
            description: $dto->description,
            date: new \DateTimeImmutable($dto->date),
            category: $dto->category,
        );

        $this->transactionRepository->save($transaction);

        // Update week spending totals
        $week->addSpending($amount);
        $this->weekRepository->save($week);

        return $transaction;
    }
}
