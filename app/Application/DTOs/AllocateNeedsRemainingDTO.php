<?php

declare(strict_types=1);

namespace App\Application\DTOs;

final class AllocateNeedsRemainingDTO
{
    public function __construct(
        public readonly string $cycleId,
        public readonly string $userId,
        public readonly float $amount,
        public readonly string $target,  // savings | wants
        public readonly ?string $notes = null,
    ) {}
}
