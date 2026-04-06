<?php

declare(strict_types=1);

namespace App\Application\DTOs;

final class RegisterTransactionDTO
{
    public function __construct(
        public readonly string $userId,
        public readonly string $weekId,
        public readonly float $amount,
        public readonly string $description,
        public readonly string $date,       // YYYY-MM-DD
        public readonly ?string $category = null,
    ) {}
}
