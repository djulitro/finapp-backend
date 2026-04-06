<?php

declare(strict_types=1);

namespace App\Domain\Repositories;

use App\Domain\Entities\Allocation;

interface AllocationRepositoryInterface
{
    public function findById(string $id): ?Allocation;

    /** @return Allocation[] */
    public function findByCycleId(string $cycleId): array;

    public function getTotalAllocatedByCycleId(string $cycleId): float;

    public function save(Allocation $allocation): void;

    public function delete(string $id): void;
}
