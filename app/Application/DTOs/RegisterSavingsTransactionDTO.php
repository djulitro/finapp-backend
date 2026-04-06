<?php

declare(strict_types=1);

namespace App\Application\DTOs;

final class RegisterSavingsTransactionDTO
{
    public function __construct(
        public readonly string $userId,
        public readonly float $amount,
        public readonly string $type,        // deposit | withdrawal
        public readonly string $date,        // YYYY-MM-DD
        public readonly ?string $reason = null,
        public readonly ?string $description = null,
        public readonly ?string $cycleId = null,
    ) {}
}
