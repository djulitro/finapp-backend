<?php

declare(strict_types=1);

namespace App\Application\UseCases\Cycle;

use App\Domain\Entities\Cycle;
use App\Domain\Repositories\CycleRepositoryInterface;

class GetCycles
{
    public function __construct(
        private readonly CycleRepositoryInterface $cycleRepository,
    ) {}

    /** @return Cycle[] */
    public function execute(string $userId): array
    {
        return $this->cycleRepository->findByUserId($userId);
    }
}
