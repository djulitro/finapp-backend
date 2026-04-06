<?php

declare(strict_types=1);

namespace App\Infrastructure\Repositories;

use App\Domain\Entities\Week as WeekEntity;
use App\Domain\Repositories\WeekRepositoryInterface;
use App\Domain\ValueObjects\Money;
use App\Infrastructure\Models\Week as WeekModel;

class EloquentWeekRepository implements WeekRepositoryInterface
{
    public function findById(string $id): ?WeekEntity
    {
        $model = WeekModel::find($id);
        return $model ? $this->toDomain($model) : null;
    }

    public function findByCycleId(string $cycleId): array
    {
        return WeekModel::where('cycle_id', $cycleId)
            ->orderBy('week_number')
            ->get()
            ->map(fn ($m) => $this->toDomain($m))
            ->all();
    }

    public function save(WeekEntity $week): void
    {
        WeekModel::updateOrCreate(
            ['id' => $week->id()],
            [
                'cycle_id'        => $week->cycleId(),
                'week_number'     => $week->weekNumber(),
                'start_date'      => $week->startDate()->format('Y-m-d'),
                'end_date'        => $week->endDate()->format('Y-m-d'),
                'budget_base'     => $week->budgetBase()->amount(),
                'budget_adjusted' => $week->budgetAdjusted()?->amount(),
                'spent'           => $week->spent()->amount(),
            ]
        );
    }

    public function saveMany(array $weeks): void
    {
        foreach ($weeks as $week) {
            $this->save($week);
        }
    }

    public function delete(string $id): void
    {
        WeekModel::destroy($id);
    }

    private function toDomain(WeekModel $model): WeekEntity
    {
        return new WeekEntity(
            id: $model->id,
            cycleId: $model->cycle_id,
            weekNumber: (int) $model->week_number,
            startDate: new \DateTimeImmutable($model->start_date->toDateString()),
            endDate: new \DateTimeImmutable($model->end_date->toDateString()),
            budgetBase: new Money((float) $model->budget_base),
            budgetAdjusted: $model->budget_adjusted !== null ? new Money((float) $model->budget_adjusted) : null,
            spent: new Money((float) $model->spent),
        );
    }
}
