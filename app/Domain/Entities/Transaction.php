<?php

declare(strict_types=1);

namespace App\Domain\Entities;

use App\Domain\ValueObjects\Money;

class Transaction
{
    public function __construct(
        private readonly string $id,
        private readonly string $userId,
        private readonly string $weekId,
        private Money $amount,
        private string $description,
        private \DateTimeImmutable $date,
        private ?string $category = null,
    ) {}

    public function id(): string
    {
        return $this->id;
    }

    public function userId(): string
    {
        return $this->userId;
    }

    public function weekId(): string
    {
        return $this->weekId;
    }

    public function amount(): Money
    {
        return $this->amount;
    }

    public function description(): string
    {
        return $this->description;
    }

    public function date(): \DateTimeImmutable
    {
        return $this->date;
    }

    public function category(): ?string
    {
        return $this->category;
    }
}
