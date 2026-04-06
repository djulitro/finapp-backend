<?php

declare(strict_types=1);

namespace App\Application\DTOs;

final class UpdateRecurringExpenseDTO
{
    public function __construct(
        public readonly string $expenseId,
        public readonly string $name,
        public readonly float $amount,
        public readonly string $type,
        public readonly string $startDate,
        public readonly ?string $endDate = null,
        public readonly bool $isActive = true,
    ) {}
}
