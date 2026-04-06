<?php

declare(strict_types=1);

namespace App\Domain\Entities;

use App\Domain\ValueObjects\Money;

class Week
{
    public function __construct(
        private readonly string $id,
        private readonly string $cycleId,
        private readonly int $weekNumber,
        private readonly \DateTimeImmutable $startDate,
        private readonly \DateTimeImmutable $endDate,
        private Money $budgetBase,
        private ?Money $budgetAdjusted,
        private Money $spent,
    ) {}

    public function id(): string
    {
        return $this->id;
    }

    public function cycleId(): string
    {
        return $this->cycleId;
    }

    public function weekNumber(): int
    {
        return $this->weekNumber;
    }

    public function startDate(): \DateTimeImmutable
    {
        return $this->startDate;
    }

    public function endDate(): \DateTimeImmutable
    {
        return $this->endDate;
    }

    public function budgetBase(): Money
    {
        return $this->budgetBase;
    }

    public function budgetAdjusted(): ?Money
    {
        return $this->budgetAdjusted;
    }

    /** Effective budget: manual override if set, else the base budget */
    public function effectiveBudget(): Money
    {
        return $this->budgetAdjusted ?? $this->budgetBase;
    }

    public function spent(): Money
    {
        return $this->spent;
    }

    public function remaining(): Money
    {
        $budget = $this->effectiveBudget();
        $amount = max(0.0, $budget->amount() - $this->spent->amount());
        return new Money($amount);
    }

    public function adjustBudget(Money $newBudget): void
    {
        $this->budgetAdjusted = $newBudget;
    }

    public function addSpending(Money $amount): void
    {
        $this->spent = $this->spent->add($amount);
    }

    public function removeSpending(Money $amount): void
    {
        $this->spent = $this->spent->subtract($amount);
    }
}
