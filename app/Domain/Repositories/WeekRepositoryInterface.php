<?php

declare(strict_types=1);

namespace App\Domain\Repositories;

use App\Domain\Entities\Week;

interface WeekRepositoryInterface
{
    public function findById(string $id): ?Week;

    /** @return Week[] */
    public function findByCycleId(string $cycleId): array;

    public function save(Week $week): void;

    public function saveMany(array $weeks): void;

    public function delete(string $id): void;
}
