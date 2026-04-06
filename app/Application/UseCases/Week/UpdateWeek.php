<?php

declare(strict_types=1);

namespace App\Application\UseCases\Week;

use App\Application\DTOs\UpdateWeekDTO;
use App\Domain\Entities\Week;
use App\Domain\Repositories\WeekRepositoryInterface;
use App\Domain\ValueObjects\Money;

class UpdateWeek
{
    public function __construct(
        private readonly WeekRepositoryInterface $weekRepository,
    ) {}

    public function execute(UpdateWeekDTO $dto): Week
    {
        $week = $this->weekRepository->findById($dto->weekId);

        if ($week === null) {
            throw new \DomainException("Week not found: {$dto->weekId}");
        }

        if ($dto->budgetAdjusted !== null) {
            $week->adjustBudget(new Money($dto->budgetAdjusted));
        } else {
            // Reset to base budget (null means "use base")
            $week->adjustBudget(new Money($week->budgetBase()->amount()));
        }

        $this->weekRepository->save($week);

        return $week;
    }
}
