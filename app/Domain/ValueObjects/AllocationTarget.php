<?php

declare(strict_types=1);

namespace App\Domain\ValueObjects;

final class AllocationTarget
{
    private const SAVINGS = 'savings';
    private const WANTS   = 'wants';

    private string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function savings(): self
    {
        return new self(self::SAVINGS);
    }

    public static function wants(): self
    {
        return new self(self::WANTS);
    }

    public static function fromString(string $value): self
    {
        if (!in_array($value, [self::SAVINGS, self::WANTS], true)) {
            throw new \InvalidArgumentException("Invalid allocation target: {$value}");
        }
        return new self($value);
    }

    public function isSavings(): bool
    {
        return $this->value === self::SAVINGS;
    }

    public function isWants(): bool
    {
        return $this->value === self::WANTS;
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
