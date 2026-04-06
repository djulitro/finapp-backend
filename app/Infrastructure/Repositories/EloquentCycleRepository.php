<?php

declare(strict_types=1);

namespace App\Infrastructure\Repositories;

use App\Domain\Entities\Cycle as CycleEntity;
use App\Domain\Repositories\CycleRepositoryInterface;
use App\Domain\ValueObjects\CycleStatus;
use App\Domain\ValueObjects\Money;
use App\Infrastructure\Models\Cycle as CycleModel;

class EloquentCycleRepository implements CycleRepositoryInterface
{
    public function findById(string $id): ?CycleEntity
    {
        $model = CycleModel::find($id);
        return $model ? $this->toDomain($model) : null;
    }

    public function findByUserId(string $userId): array
    {
        return CycleModel::where('user_id', $userId)
            ->orderByDesc('start_date')
            ->get()
            ->map(fn ($m) => $this->toDomain($m))
            ->all();
    }

    public function findActiveByUserId(string $userId): ?CycleEntity
    {
        $model = CycleModel::where('user_id', $userId)
            ->where('status', 'active')
            ->latest('start_date')
            ->first();

        return $model ? $this->toDomain($model) : null;
    }

    public function save(CycleEntity $cycle): void
    {
        CycleModel::updateOrCreate(
            ['id' => $cycle->id()],
            [
                'user_id'        => $cycle->userId(),
                'income'         => $cycle->income()->amount(),
                'income_date'    => $cycle->incomeDate()->format('Y-m-d'),
                'start_date'     => $cycle->startDate()->format('Y-m-d'),
                'end_date'       => $cycle->endDate()->format('Y-m-d'),
                'needs_budget'   => $cycle->needsBudget()->amount(),
                'wants_budget'   => $cycle->wantsBudget()->amount(),
                'savings_budget' => $cycle->savingsBudget()->amount(),
                'status'         => $cycle->status()->value(),
                'notes'          => $cycle->notes(),
            ]
        );
    }

    public function delete(string $id): void
    {
        CycleModel::destroy($id);
    }

    private function toDomain(CycleModel $model): CycleEntity
    {
        return new CycleEntity(
            id: $model->id,
            userId: $model->user_id,
            income: new Money((float) $model->income),
            incomeDate: new \DateTimeImmutable($model->income_date->toDateString()),
            startDate: new \DateTimeImmutable($model->start_date->toDateString()),
            endDate: new \DateTimeImmutable($model->end_date->toDateString()),
            needsBudget: new Money((float) $model->needs_budget),
            wantsBudget: new Money((float) $model->wants_budget),
            savingsBudget: new Money((float) $model->savings_budget),
            status: CycleStatus::fromString($model->status),
            notes: $model->notes,
        );
    }
}
