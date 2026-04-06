<?php

declare(strict_types=1);

namespace App\Domain\ValueObjects;

final class ExpenseStatus
{
    private const PENDING = 'pending';
    private const PAID    = 'paid';

    private string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function pending(): self
    {
        return new self(self::PENDING);
    }

    public static function paid(): self
    {
        return new self(self::PAID);
    }

    public static function fromString(string $value): self
    {
        if (!in_array($value, [self::PENDING, self::PAID], true)) {
            throw new \InvalidArgumentException("Invalid expense status: {$value}");
        }
        return new self($value);
    }

    public function isPending(): bool
    {
        return $this->value === self::PENDING;
    }

    public function isPaid(): bool
    {
        return $this->value === self::PAID;
    }

    public function value(): string
    {
        return $this->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
