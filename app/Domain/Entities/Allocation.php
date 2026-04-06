<?php

declare(strict_types=1);

namespace App\Domain\Entities;

use App\Domain\ValueObjects\AllocationTarget;
use App\Domain\ValueObjects\Money;

class Allocation
{
    public const SOURCE_NEEDS_REMAINING = 'needs_remaining';

    public function __construct(
        private readonly string $id,
        private readonly string $cycleId,
        private readonly string $source,
        private readonly AllocationTarget $target,
        private Money $amount,
        private ?string $notes = null,
    ) {}

    public function id(): string
    {
        return $this->id;
    }

    public function cycleId(): string
    {
        return $this->cycleId;
    }

    public function source(): string
    {
        return $this->source;
    }

    public function target(): AllocationTarget
    {
        return $this->target;
    }

    public function amount(): Money
    {
        return $this->amount;
    }

    public function notes(): ?string
    {
        return $this->notes;
    }
}
