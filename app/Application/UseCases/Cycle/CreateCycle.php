<?php

declare(strict_types=1);

namespace App\Application\UseCases\Cycle;

use App\Application\DTOs\CreateCycleDTO;
use App\Application\Services\CycleCalculatorService;
use App\Application\Services\WeekGeneratorService;
use App\Application\UseCases\Week\GenerateWeeksFromCycle;
use App\Domain\Entities\Cycle;
use App\Domain\Repositories\CycleRepositoryInterface;
use App\Domain\Repositories\RecurringExpenseRepositoryInterface;
use App\Domain\ValueObjects\CycleStatus;
use App\Domain\ValueObjects\Money;
use Illuminate\Support\Str;

class CreateCycle
{
    public function __construct(
        private readonly CycleRepositoryInterface $cycleRepository,
        private readonly RecurringExpenseRepositoryInterface $expenseRepository,
        private readonly CycleCalculatorService $calculator,
        private readonly WeekGeneratorService $weekGenerator,
        private readonly GenerateWeeksFromCycle $generateWeeks,
    ) {}

    public function execute(CreateCycleDTO $dto): Cycle
    {
        $income     = new Money($dto->income);
        $incomeDate = new \DateTimeImmutable($dto->incomeDate);
        $startDate  = Cycle::resolveCycleStartDate($incomeDate);

        // 50 / 30 / 20
        $distribution  = $this->calculator->distribute($income);
        $needsBudget   = $distribution['needs'];
        $wantsBudget   = $distribution['wants'];
        $savingsBudget = $distribution['savings'];

        // Determine number of weeks (4 or 5) and compute end date
        $numberOfWeeks = $this->resolveWeekCount($startDate, $dto->userId);
        $endDate       = $this->weekGenerator->computeEndDate($startDate, $numberOfWeeks);

        // Load active wants_fixed recurring expenses to compute per-week budget
        $activeExpenses = $this->expenseRepository->findActiveByUserId($dto->userId);
        $wantsFixedAmounts = array_map(
            fn ($e) => $e->amount()->amount(),
            array_filter($activeExpenses, fn ($e) => $e->isWantsFixed())
        );

        $wantsAvailable = $this->calculator->wantsAvailable($wantsBudget, $wantsFixedAmounts);
        $weekBudgets    = $this->calculator->divideAmongWeeks($wantsAvailable, $numberOfWeeks);

        $cycle = new Cycle(
            id: (string) Str::uuid(),
            userId: $dto->userId,
            income: $income,
            incomeDate: $incomeDate,
            startDate: $startDate,
            endDate: $endDate,
            needsBudget: $needsBudget,
            wantsBudget: $wantsBudget,
            savingsBudget: $savingsBudget,
            status: CycleStatus::active(),
            notes: $dto->notes,
        );

        $this->cycleRepository->save($cycle);

        // Generate and persist weeks
        $this->generateWeeks->execute($cycle, $weekBudgets);

        return $cycle;
    }

    /** Default to 4 weeks; upgrade to 5 if the income lands on Wed–Fri of week-4 end */
    private function resolveWeekCount(\DateTimeImmutable $startDate, string $userId): int
    {
        // Standard: 4 weeks. Users may later get 5-week cycles depending on
        // the income date. We default to 4 and let users adjust via week overrides.
        return 4;
    }
}
