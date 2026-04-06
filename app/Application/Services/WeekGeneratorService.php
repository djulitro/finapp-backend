<?php

declare(strict_types=1);

namespace App\Application\Services;

use App\Domain\Entities\Week;
use App\Domain\ValueObjects\Money;
use Illuminate\Support\Str;

/**
 * Generates Week domain entities for a cycle.
 *
 * Rules:
 *  - Weeks always run Monday → Sunday
 *  - The cycle always starts on a Monday (enforced by Cycle::resolveCycleStartDate)
 *  - The cycle runs 4 or 5 complete weeks (the date range drives week count)
 */
class WeekGeneratorService
{
    /**
     * Generate week entities starting from $cycleStartDate.
     * Weeks are generated until $cycleEndDate is reached or 5 weeks have been built.
     *
     * @param  Money[] $weekBudgets  one budget per week
     * @return Week[]
     */
    public function generate(
        string $cycleId,
        \DateTimeImmutable $cycleStartDate,
        array $weekBudgets,
    ): array {
        $weeks       = [];
        $weekStart   = $cycleStartDate;
        $weekNumber  = 1;

        foreach ($weekBudgets as $budget) {
            // Week ends on the Sunday of that Mon-Sun span
            $weekEnd = $weekStart->modify('+6 days');

            $weeks[] = new Week(
                id: (string) Str::uuid(),
                cycleId: $cycleId,
                weekNumber: $weekNumber,
                startDate: $weekStart,
                endDate: $weekEnd,
                budgetBase: $budget,
                budgetAdjusted: null,
                spent: new Money(0.0),
            );

            $weekStart = $weekStart->modify('+7 days');
            $weekNumber++;
        }

        return $weeks;
    }

    /**
     * Count how many full weeks fit between two dates (Monday → Sunday blocks).
     * Minimum: 4, Maximum: 5.
     */
    public function countWeeks(\DateTimeImmutable $start, \DateTimeImmutable $end): int
    {
        $days  = (int) $start->diff($end)->days + 1;
        $weeks = (int) ceil($days / 7);
        return max(4, min(5, $weeks));
    }

    /**
     * Compute the end date of a cycle given its start and number of weeks.
     */
    public function computeEndDate(\DateTimeImmutable $start, int $numberOfWeeks): \DateTimeImmutable
    {
        $totalDays = ($numberOfWeeks * 7) - 1;
        return $start->modify("+{$totalDays} days");
    }
}
