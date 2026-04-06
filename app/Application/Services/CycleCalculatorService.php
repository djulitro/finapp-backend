<?php

declare(strict_types=1);

namespace App\Application\Services;

use App\Domain\Entities\Cycle;
use App\Domain\ValueObjects\Money;

/**
 * Calculates the 50/30/20 budget distribution for a cycle
 * and computes the weekly wants budget after deducting fixed wants expenses.
 */
class CycleCalculatorService
{
    /**
     * Split income following the 50/30/20 rule.
     *
     * @return array{needs: Money, wants: Money, savings: Money}
     */
    public function distribute(Money $income): array
    {
        return [
            'needs'   => $income->percentage(50),
            'wants'   => $income->percentage(30),
            'savings' => $income->percentage(20),
        ];
    }

    /**
     * Calculate available wants budget after deducting fixed recurring wants expenses.
     *
     * @param  Money   $wantsBudget          30% of income
     * @param  float[] $wantsFixedAmounts    list of amounts for wants_fixed recurring expenses
     */
    public function wantsAvailable(Money $wantsBudget, array $wantsFixedAmounts): Money
    {
        $totalFixed = array_reduce(
            $wantsFixedAmounts,
            fn (float $carry, float $amt) => $carry + $amt,
            0.0
        );

        $available = $wantsBudget->amount() - $totalFixed;
        return new Money(max(0.0, $available));
    }

    /**
     * Calculate available needs budget after deducting fixed recurring needs expenses.
     *
     * @param  Money   $needsBudget          50% of income
     * @param  float[] $needsFixedAmounts    list of amounts for needs recurring expenses
     */
    public function needsRemaining(Money $needsBudget, array $needsFixedAmounts): Money
    {
        $totalFixed = array_reduce(
            $needsFixedAmounts,
            fn (float $carry, float $amt) => $carry + $amt,
            0.0
        );

        $remaining = $needsBudget->amount() - $totalFixed;
        return new Money(max(0.0, $remaining));
    }

    /**
     * Divide a total budget among a number of weeks.
     * Distributes evenly; last week absorbs any rounding difference.
     *
     * @return Money[]
     */
    public function divideAmongWeeks(Money $total, int $numberOfWeeks): array
    {
        if ($numberOfWeeks <= 0) {
            return [];
        }

        $perWeek  = round($total->amount() / $numberOfWeeks, 2);
        $budgets  = array_fill(0, $numberOfWeeks - 1, new Money($perWeek));

        // Remainder goes to the last week to avoid floating-point drift
        $distributed = round($perWeek * ($numberOfWeeks - 1), 2);
        $lastWeek    = new Money(max(0.0, $total->amount() - $distributed));
        $budgets[]   = $lastWeek;

        return $budgets;
    }
}
