<?php

declare(strict_types=1);

namespace App\Application\UseCases\Allocation;

use App\Application\DTOs\AllocateNeedsRemainingDTO;
use App\Application\Services\CycleCalculatorService;
use App\Application\UseCases\Savings\RegisterSavingsTransaction;
use App\Application\DTOs\RegisterSavingsTransactionDTO;
use App\Domain\Entities\Allocation;
use App\Domain\Entities\SavingsTransaction;
use App\Domain\Repositories\AllocationRepositoryInterface;
use App\Domain\Repositories\CycleRepositoryInterface;
use App\Domain\Repositories\RecurringExpenseRepositoryInterface;
use App\Domain\ValueObjects\AllocationTarget;
use App\Domain\ValueObjects\Money;
use Illuminate\Support\Str;

class AllocateNeedsRemaining
{
    public function __construct(
        private readonly AllocationRepositoryInterface $allocationRepository,
        private readonly CycleRepositoryInterface $cycleRepository,
        private readonly RecurringExpenseRepositoryInterface $expenseRepository,
        private readonly RegisterSavingsTransaction $registerSavings,
        private readonly CycleCalculatorService $calculator,
    ) {}

    public function execute(AllocateNeedsRemainingDTO $dto): Allocation
    {
        $cycle = $this->cycleRepository->findById($dto->cycleId);

        if ($cycle === null || $cycle->userId() !== $dto->userId) {
            throw new \DomainException("Cycle not found: {$dto->cycleId}");
        }

        // Calculate how much needs_remaining is available
        $activeExpenses = $this->expenseRepository->findActiveByUserId($dto->userId);
        $needsFixed = array_filter($activeExpenses, fn ($e) => $e->isNeeds());
        $needsFixedAmounts = array_map(fn ($e) => $e->amount()->amount(), $needsFixed);

        $needsRemaining = $this->calculator->needsRemaining($cycle->needsBudget(), $needsFixedAmounts);

        // Check total already allocated from needs_remaining
        $alreadyAllocated = $this->allocationRepository->getTotalAllocatedByCycleId($dto->cycleId);
        $stillAvailable   = max(0.0, $needsRemaining->amount() - $alreadyAllocated);

        if ($dto->amount > $stillAvailable) {
            throw new \DomainException(
                "Cannot allocate {$dto->amount}. Only {$stillAvailable} of needs_remaining is available."
            );
        }

        $target     = AllocationTarget::fromString($dto->target);
        $allocation = new Allocation(
            id: (string) Str::uuid(),
            cycleId: $dto->cycleId,
            source: Allocation::SOURCE_NEEDS_REMAINING,
            target: $target,
            amount: new Money($dto->amount),
            notes: $dto->notes,
        );

        $this->allocationRepository->save($allocation);

        // If target is savings, auto-register a deposit
        if ($target->isSavings()) {
            $this->registerSavings->execute(new RegisterSavingsTransactionDTO(
                userId: $dto->userId,
                amount: $dto->amount,
                type: SavingsTransaction::TYPE_DEPOSIT,
                date: date('Y-m-d'),
                reason: 'needs_remaining_allocation',
                description: $dto->notes ?? 'Allocated from needs remaining',
                cycleId: $dto->cycleId,
            ));
        }

        return $allocation;
    }
}
