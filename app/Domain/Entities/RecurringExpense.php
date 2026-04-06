<?php

declare(strict_types=1);

namespace App\Domain\Entities;

use App\Domain\ValueObjects\Money;

class RecurringExpense
{
    public const TYPE_NEEDS      = 'needs';
    public const TYPE_WANTS_FIXED = 'wants_fixed';

    public function __construct(
        private readonly string $id,
        private readonly string $userId,
        private string $name,
        private Money $amount,
        private string $type,
        private \DateTimeImmutable $startDate,
        private ?\DateTimeImmutable $endDate,
        private bool $isActive,
    ) {
        $this->assertValidType($type);
    }

    public function id(): string
    {
        return $this->id;
    }

    public function userId(): string
    {
        return $this->userId;
    }

    public function name(): string
    {
        return $this->name;
    }

    public function amount(): Money
    {
        return $this->amount;
    }

    public function type(): string
    {
        return $this->type;
    }

    public function isNeeds(): bool
    {
        return $this->type === self::TYPE_NEEDS;
    }

    public function isWantsFixed(): bool
    {
        return $this->type === self::TYPE_WANTS_FIXED;
    }

    public function startDate(): \DateTimeImmutable
    {
        return $this->startDate;
    }

    public function endDate(): ?\DateTimeImmutable
    {
        return $this->endDate;
    }

    public function isActive(): bool
    {
        return $this->isActive;
    }

    public function update(string $name, Money $amount, string $type, \DateTimeImmutable $startDate, ?\DateTimeImmutable $endDate, bool $isActive): void
    {
        $this->assertValidType($type);
        $this->name      = $name;
        $this->amount    = $amount;
        $this->type      = $type;
        $this->startDate = $startDate;
        $this->endDate   = $endDate;
        $this->isActive  = $isActive;
    }

    public function deactivate(): void
    {
        $this->isActive = false;
    }

    private function assertValidType(string $type): void
    {
        if (!in_array($type, [self::TYPE_NEEDS, self::TYPE_WANTS_FIXED], true)) {
            throw new \InvalidArgumentException("Invalid recurring expense type: {$type}");
        }
    }
}
