<?php

declare(strict_types=1);

namespace App\Domain\Entities;

use App\Domain\ValueObjects\Money;

class SavingsTransaction
{
    public const TYPE_DEPOSIT    = 'deposit';
    public const TYPE_WITHDRAWAL = 'withdrawal';

    public function __construct(
        private readonly string $id,
        private readonly string $userId,
        private Money $amount,
        private string $type,
        private \DateTimeImmutable $date,
        private ?string $reason = null,
        private ?string $description = null,
        private ?string $cycleId = null,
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

    public function cycleId(): ?string
    {
        return $this->cycleId;
    }

    public function amount(): Money
    {
        return $this->amount;
    }

    public function type(): string
    {
        return $this->type;
    }

    public function isDeposit(): bool
    {
        return $this->type === self::TYPE_DEPOSIT;
    }

    public function isWithdrawal(): bool
    {
        return $this->type === self::TYPE_WITHDRAWAL;
    }

    public function reason(): ?string
    {
        return $this->reason;
    }

    public function description(): ?string
    {
        return $this->description;
    }

    public function date(): \DateTimeImmutable
    {
        return $this->date;
    }

    private function assertValidType(string $type): void
    {
        if (!in_array($type, [self::TYPE_DEPOSIT, self::TYPE_WITHDRAWAL], true)) {
            throw new \InvalidArgumentException("Invalid savings transaction type: {$type}");
        }
    }
}
