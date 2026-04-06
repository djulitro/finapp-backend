<?php

declare(strict_types=1);

namespace App\Infrastructure\Repositories;

use App\Domain\Entities\SavingsTransaction as SavingsTransactionEntity;
use App\Domain\Repositories\SavingsTransactionRepositoryInterface;
use App\Domain\ValueObjects\Money;
use App\Infrastructure\Models\SavingsTransaction as SavingsTransactionModel;

class EloquentSavingsTransactionRepository implements SavingsTransactionRepositoryInterface
{
    public function findById(string $id): ?SavingsTransactionEntity
    {
        $model = SavingsTransactionModel::find($id);
        return $model ? $this->toDomain($model) : null;
    }

    public function findByUserId(string $userId): array
    {
        return SavingsTransactionModel::where('user_id', $userId)
            ->orderByDesc('date')
            ->get()
            ->map(fn ($m) => $this->toDomain($m))
            ->all();
    }

    public function findByCycleId(string $cycleId): array
    {
        return SavingsTransactionModel::where('cycle_id', $cycleId)
            ->orderByDesc('date')
            ->get()
            ->map(fn ($m) => $this->toDomain($m))
            ->all();
    }

    public function getBalanceByUserId(string $userId): float
    {
        $deposits = SavingsTransactionModel::where('user_id', $userId)
            ->where('type', 'deposit')
            ->sum('amount');

        $withdrawals = SavingsTransactionModel::where('user_id', $userId)
            ->where('type', 'withdrawal')
            ->sum('amount');

        return round((float) $deposits - (float) $withdrawals, 2);
    }

    public function save(SavingsTransactionEntity $transaction): void
    {
        SavingsTransactionModel::updateOrCreate(
            ['id' => $transaction->id()],
            [
                'user_id'     => $transaction->userId(),
                'cycle_id'    => $transaction->cycleId(),
                'amount'      => $transaction->amount()->amount(),
                'type'        => $transaction->type(),
                'reason'      => $transaction->reason(),
                'description' => $transaction->description(),
                'date'        => $transaction->date()->format('Y-m-d'),
            ]
        );
    }

    public function delete(string $id): void
    {
        SavingsTransactionModel::destroy($id);
    }

    private function toDomain(SavingsTransactionModel $model): SavingsTransactionEntity
    {
        return new SavingsTransactionEntity(
            id: $model->id,
            userId: $model->user_id,
            amount: new Money((float) $model->amount),
            type: $model->type,
            date: new \DateTimeImmutable($model->date->toDateString()),
            reason: $model->reason,
            description: $model->description,
            cycleId: $model->cycle_id,
        );
    }
}
