<?php

declare(strict_types=1);

namespace App\Application\UseCases\Cycle;

use App\Domain\Entities\Cycle;
use App\Domain\Repositories\CycleRepositoryInterface;

class GetCycleById
{
    public function __construct(
        private readonly CycleRepositoryInterface $cycleRepository,
    ) {}

    public function execute(string $cycleId, string $userId): Cycle
    {
        $cycle = $this->cycleRepository->findById($cycleId);

        if ($cycle === null || $cycle->userId() !== $userId) {
            throw new \DomainException("Cycle not found: {$cycleId}");
        }

        return $cycle;
    }
}
