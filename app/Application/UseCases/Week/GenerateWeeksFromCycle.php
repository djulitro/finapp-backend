<?php

declare(strict_types=1);

namespace App\Application\UseCases\Week;

use App\Application\Services\WeekGeneratorService;
use App\Domain\Entities\Cycle;
use App\Domain\Repositories\WeekRepositoryInterface;
use App\Domain\ValueObjects\Money;

class GenerateWeeksFromCycle
{
    public function __construct(
        private readonly WeekRepositoryInterface $weekRepository,
        private readonly WeekGeneratorService $weekGenerator,
    ) {}

    /**
     * @param Money[] $weekBudgets one budget per week (pre-calculated by CycleCalculatorService)
     */
    public function execute(Cycle $cycle, array $weekBudgets): void
    {
        $weeks = $this->weekGenerator->generate(
            cycleId: $cycle->id(),
            cycleStartDate: $cycle->startDate(),
            weekBudgets: $weekBudgets,
        );

        $this->weekRepository->saveMany($weeks);
    }
}
