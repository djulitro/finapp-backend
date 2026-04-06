<?php

declare(strict_types=1);

namespace App\Infrastructure\Repositories;

use App\Domain\Entities\RecurringExpense as RecurringExpenseEntity;
use App\Domain\Repositories\RecurringExpenseRepositoryInterface;
use App\Domain\ValueObjects\Money;
use App\Infrastructure\Models\RecurringExpense as RecurringExpenseModel;

class EloquentRecurringExpenseRepository implements RecurringExpenseRepositoryInterface
{
    public function findById(string $id): ?RecurringExpenseEntity
    {
        $model = RecurringExpenseModel::find($id);
        return $model ? $this->toDomain($model) : null;
    }

    public function findByUserId(string $userId): array
    {
        return RecurringExpenseModel::where('user_id', $userId)
            ->orderBy('name')
            ->get()
            ->map(fn ($m) => $this->toDomain($m))
            ->all();
    }

    public function findActiveByUserId(string $userId): array
    {
        return RecurringExpenseModel::where('user_id', $userId)
            ->where('is_active', true)
            ->orderBy('name')
            ->get()
            ->map(fn ($m) => $this->toDomain($m))
            ->all();
    }

    public function save(RecurringExpenseEntity $expense): void
    {
        RecurringExpenseModel::updateOrCreate(
            ['id' => $expense->id()],
            [
                'user_id'    => $expense->userId(),
                'name'       => $expense->name(),
                'amount'     => $expense->amount()->amount(),
                'type'       => $expense->type(),
                'start_date' => $expense->startDate()->format('Y-m-d'),
                'end_date'   => $expense->endDate()?->format('Y-m-d'),
                'is_active'  => $expense->isActive(),
            ]
        );
    }

    public function delete(string $id): void
    {
        RecurringExpenseModel::destroy($id);
    }

    private function toDomain(RecurringExpenseModel $model): RecurringExpenseEntity
    {
        return new RecurringExpenseEntity(
            id: $model->id,
            userId: $model->user_id,
            name: $model->name,
            amount: new Money((float) $model->amount),
            type: $model->type,
            startDate: new \DateTimeImmutable($model->start_date->toDateString()),
            endDate: $model->end_date !== null ? new \DateTimeImmutable($model->end_date->toDateString()) : null,
            isActive: (bool) $model->is_active,
        );
    }
}
