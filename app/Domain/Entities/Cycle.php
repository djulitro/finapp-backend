<?php

declare(strict_types=1);

namespace App\Domain\Entities;

use App\Domain\ValueObjects\CycleStatus;
use App\Domain\ValueObjects\Money;

class Cycle
{
    public function __construct(
        private readonly string $id,
        private readonly string $userId,
        private Money $income,
        private \DateTimeImmutable $incomeDate,
        private \DateTimeImmutable $startDate,
        private \DateTimeImmutable $endDate,
        private Money $needsBudget,
        private Money $wantsBudget,
        private Money $savingsBudget,
        private CycleStatus $status,
        private ?string $notes = null,
    ) {}

    public function id(): string
    {
        return $this->id;
    }

    public function userId(): string
    {
        return $this->userId;
    }

    public function income(): Money
    {
        return $this->income;
    }

    public function incomeDate(): \DateTimeImmutable
    {
        return $this->incomeDate;
    }

    public function startDate(): \DateTimeImmutable
    {
        return $this->startDate;
    }

    public function endDate(): \DateTimeImmutable
    {
        return $this->endDate;
    }

    public function needsBudget(): Money
    {
        return $this->needsBudget;
    }

    public function wantsBudget(): Money
    {
        return $this->wantsBudget;
    }

    public function savingsBudget(): Money
    {
        return $this->savingsBudget;
    }

    public function status(): CycleStatus
    {
        return $this->status;
    }

    public function notes(): ?string
    {
        return $this->notes;
    }

    public function close(): void
    {
        $this->status = CycleStatus::closed();
    }

    /**
     * Determine the cycle start date based on the income date.
     * Monday (1) or Tuesday (2) → same day
     * Wednesday (3) or later   → following Monday
     */
    public static function resolveCycleStartDate(\DateTimeImmutable $incomeDate): \DateTimeImmutable
    {
        $dayOfWeek = (int) $incomeDate->format('N'); // 1=Mon … 7=Sun

        if ($dayOfWeek <= 2) {
            // Find the Monday of the week the income date lands on
            $daysToMonday = $dayOfWeek - 1;
            return $incomeDate->modify("-{$daysToMonday} days");
        }

        // Move to the next Monday
        $daysUntilNextMonday = 8 - $dayOfWeek;
        return $incomeDate->modify("+{$daysUntilNextMonday} days");
    }
}
