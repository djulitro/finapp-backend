<?php

declare(strict_types=1);

namespace App\Domain\ValueObjects;

final class Money
{
    private float $amount;

    public function __construct(float $amount)
    {
        if ($amount < 0) {
            throw new \InvalidArgumentException("Money amount cannot be negative: {$amount}");
        }
        $this->amount = round($amount, 2);
    }

    public function amount(): float
    {
        return $this->amount;
    }

    public function add(Money $other): self
    {
        return new self($this->amount + $other->amount);
    }

    public function subtract(Money $other): self
    {
        return new self(max(0.0, $this->amount - $other->amount));
    }

    public function percentage(float $percent): self
    {
        return new self($this->amount * ($percent / 100));
    }

    public function divideBy(int $divisor): self
    {
        if ($divisor <= 0) {
            throw new \InvalidArgumentException('Divisor must be positive');
        }
        return new self($this->amount / $divisor);
    }

    public function equals(Money $other): bool
    {
        return $this->amount === $other->amount;
    }

    public function isGreaterThan(Money $other): bool
    {
        return $this->amount > $other->amount;
    }

    public function __toString(): string
    {
        return (string) $this->amount;
    }
}
