<?php

declare(strict_types=1);

namespace App\Application\UseCases\Savings;

use App\Application\DTOs\RegisterSavingsTransactionDTO;
use App\Domain\Entities\SavingsTransaction;
use App\Domain\Repositories\SavingsTransactionRepositoryInterface;
use App\Domain\ValueObjects\Money;
use Illuminate\Support\Str;

class RegisterSavingsTransaction
{
    public function __construct(
        private readonly SavingsTransactionRepositoryInterface $savingsRepository,
    ) {}

    public function execute(RegisterSavingsTransactionDTO $dto): SavingsTransaction
    {
        if ($dto->type === SavingsTransaction::TYPE_WITHDRAWAL) {
            $currentBalance = $this->savingsRepository->getBalanceByUserId($dto->userId);
            if ($dto->amount > $currentBalance) {
                throw new \DomainException("Insufficient savings balance. Current balance: {$currentBalance}");
            }
        }

        $transaction = new SavingsTransaction(
            id: (string) Str::uuid(),
            userId: $dto->userId,
            amount: new Money($dto->amount),
            type: $dto->type,
            date: new \DateTimeImmutable($dto->date),
            reason: $dto->reason,
            description: $dto->description,
            cycleId: $dto->cycleId,
        );

        $this->savingsRepository->save($transaction);

        return $transaction;
    }
}
