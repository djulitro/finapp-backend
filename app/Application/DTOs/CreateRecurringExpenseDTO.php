<?php

declare(strict_types=1);

namespace App\Application\DTOs;

final class CreateRecurringExpenseDTO
{
    public function __construct(
        public readonly string $userId,
        public readonly string $name,
        public readonly float $amount,
        public readonly string $type,       // needs | wants_fixed
        public readonly string $startDate,  // YYYY-MM-DD
        public readonly ?string $endDate = null,
        public readonly bool $isActive = true,
    ) {}
}
