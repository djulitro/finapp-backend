<?php

declare(strict_types=1);

namespace App\Domain\Repositories;

use App\Domain\Entities\Cycle;

interface CycleRepositoryInterface
{
    public function findById(string $id): ?Cycle;

    /** @return Cycle[] */
    public function findByUserId(string $userId): array;

    public function findActiveByUserId(string $userId): ?Cycle;

    public function save(Cycle $cycle): void;

    public function delete(string $id): void;
}
