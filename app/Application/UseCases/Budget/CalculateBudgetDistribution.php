<?php

declare(strict_types=1);

namespace App\Application\UseCases\Budget;

use App\Application\Services\CycleCalculatorService;
use App\Domain\Repositories\AllocationRepositoryInterface;
use App\Domain\Repositories\CycleRepositoryInterface;
use App\Domain\Repositories\RecurringExpenseRepositoryInterface;
use App\Domain\Repositories\TransactionRepositoryInterface;
use App\Domain\Repositories\WeekRepositoryInterface;

/**
 * Returns a complete budget distribution snapshot for a cycle.
 */
class CalculateBudgetDistribution
{
    public function __construct(
        private readonly CycleRepositoryInterface $cycleRepository,
        private readonly WeekRepositoryInterface $weekRepository,
        private readonly RecurringExpenseRepositoryInterface $expenseRepository,
        private readonly TransactionRepositoryInterface $transactionRepository,
        private readonly AllocationRepositoryInterface $allocationRepository,
        private readonly CycleCalculatorService $calculator,
    ) {}

    public function execute(string $cycleId, string $userId): array
    {
        $cycle = $this->cycleRepository->findById($cycleId);

        if ($cycle === null || $cycle->userId() !== $userId) {
            throw new \DomainException("Cycle not found: {$cycleId}");
        }

        $activeExpenses = $this->expenseRepository->findActiveByUserId($userId);

        $needsFixed = array_filter($activeExpenses, fn ($e) => $e->isNeeds());
        $wantsFixed = array_filter($activeExpenses, fn ($e) => $e->isWantsFixed());

        $needsFixedTotal  = array_sum(array_map(fn ($e) => $e->amount()->amount(), $needsFixed));
        $wantsFixedTotal  = array_sum(array_map(fn ($e) => $e->amount()->amount(), $wantsFixed));

        $wantsAvailable   = $this->calculator->wantsAvailable(
            $cycle->wantsBudget(),
            array_map(fn ($e) => $e->amount()->amount(), $wantsFixed)
        );

        $needsRemaining   = $this->calculator->needsRemaining(
            $cycle->needsBudget(),
            array_map(fn ($e) => $e->amount()->amount(), $needsFixed)
        );

        $allocations      = $this->allocationRepository->findByCycleId($cycleId);
        $allocatedToSavings = 0.0;
        $allocatedToWants   = 0.0;
        foreach ($allocations as $allocation) {
            if ($allocation->target()->isSavings()) {
                $allocatedToSavings += $allocation->amount()->amount();
            } else {
                $allocatedToWants += $allocation->amount()->amount();
            }
        }

        $weeks     = $this->weekRepository->findByCycleId($cycleId);
        $totalSpent = array_sum(array_map(fn ($w) => $w->spent()->amount(), $weeks));

        return [
            'income'                  => $cycle->income()->amount(),
            'needs_budget'            => $cycle->needsBudget()->amount(),
            'wants_budget'            => $cycle->wantsBudget()->amount(),
            'savings_budget'          => $cycle->savingsBudget()->amount(),
            'needs_fixed_total'       => $needsFixedTotal,
            'wants_fixed_total'       => $wantsFixedTotal,
            'wants_available'         => $wantsAvailable->amount(),
            'needs_remaining'         => $needsRemaining->amount(),
            'allocated_to_savings'    => $allocatedToSavings,
            'allocated_to_wants'      => $allocatedToWants,
            'total_spent_this_cycle'  => $totalSpent,
        ];
    }
}
