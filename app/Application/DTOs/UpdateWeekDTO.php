<?php

declare(strict_types=1);

namespace App\Application\DTOs;

final class UpdateWeekDTO
{
    public function __construct(
        public readonly string $weekId,
        public readonly ?float $budgetAdjusted,
    ) {}
}
