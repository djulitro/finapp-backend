<?php

declare(strict_types=1);

namespace App\Domain\ValueObjects;

final class CycleStatus
{
    private const ACTIVE = 'active';
    private const CLOSED = 'closed';

    private string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function active(): self
    {
        return new self(self::ACTIVE);
    }

    public static function closed(): self
    {
        return new self(self::CLOSED);
    }

    public static function fromString(string $value): self
    {
        if (!in_array($value, [self::ACTIVE, self::CLOSED], true)) {
            throw new \InvalidArgumentException("Invalid cycle status: {$value}");
        }
        return new self($value);
    }

    public function isActive(): bool
    {
        return $this->value === self::ACTIVE;
    }

    public function isClosed(): bool
    {
        return $this->value === self::CLOSED;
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
