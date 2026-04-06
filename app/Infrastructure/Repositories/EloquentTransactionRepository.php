<?php

declare(strict_types=1);

namespace App\Infrastructure\Repositories;

use App\Domain\Entities\Transaction as TransactionEntity;
use App\Domain\Repositories\TransactionRepositoryInterface;
use App\Domain\ValueObjects\Money;
use App\Infrastructure\Models\Transaction as TransactionModel;

class EloquentTransactionRepository implements TransactionRepositoryInterface
{
    public function findById(string $id): ?TransactionEntity
    {
        $model = TransactionModel::find($id);
        return $model ? $this->toDomain($model) : null;
    }

    public function findByWeekId(string $weekId): array
    {
        return TransactionModel::where('week_id', $weekId)
            ->orderByDesc('date')
            ->get()
            ->map(fn ($m) => $this->toDomain($m))
            ->all();
    }

    public function findByUserId(string $userId): array
    {
        return TransactionModel::where('user_id', $userId)
            ->orderByDesc('date')
            ->get()
            ->map(fn ($m) => $this->toDomain($m))
            ->all();
    }

    public function save(TransactionEntity $transaction): void
    {
        TransactionModel::updateOrCreate(
            ['id' => $transaction->id()],
            [
                'user_id'     => $transaction->userId(),
                'week_id'     => $transaction->weekId(),
                'amount'      => $transaction->amount()->amount(),
                'description' => $transaction->description(),
                'date'        => $transaction->date()->format('Y-m-d'),
                'category'    => $transaction->category(),
            ]
        );
    }

    public function delete(string $id): void
    {
        TransactionModel::destroy($id);
    }

    private function toDomain(TransactionModel $model): TransactionEntity
    {
        return new TransactionEntity(
            id: $model->id,
            userId: $model->user_id,
            weekId: $model->week_id,
            amount: new Money((float) $model->amount),
            description: $model->description,
            date: new \DateTimeImmutable($model->date->toDateString()),
            category: $model->category,
        );
    }
}
