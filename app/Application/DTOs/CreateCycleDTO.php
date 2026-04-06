<?php

declare(strict_types=1);

namespace App\Application\DTOs;

final class CreateCycleDTO
{
    public function __construct(
        public readonly string $userId,
        public readonly float $income,
        public readonly string $incomeDate,  // YYYY-MM-DD
        public readonly ?string $notes = null,
    ) {}
}
