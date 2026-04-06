<?php

declare(strict_types=1);

namespace App\Application\UseCases\Week;

use App\Domain\Entities\Week;
use App\Domain\Repositories\WeekRepositoryInterface;

class GetWeeksByCycle
{
    public function __construct(
        private readonly WeekRepositoryInterface $weekRepository,
    ) {}

    /** @return Week[] */
    public function execute(string $cycleId): array
    {
        return $this->weekRepository->findByCycleId($cycleId);
    }
}
