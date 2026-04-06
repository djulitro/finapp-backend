<?php

declare(strict_types=1);

namespace App\Infrastructure\Repositories;

use App\Domain\Entities\Allocation as AllocationEntity;
use App\Domain\Repositories\AllocationRepositoryInterface;
use App\Domain\ValueObjects\AllocationTarget;
use App\Domain\ValueObjects\Money;
use App\Infrastructure\Models\Allocation as AllocationModel;

class EloquentAllocationRepository implements AllocationRepositoryInterface
{
    public function findById(string $id): ?AllocationEntity
    {
        $model = AllocationModel::find($id);
        return $model ? $this->toDomain($model) : null;
    }

    public function findByCycleId(string $cycleId): array
    {
        return AllocationModel::where('cycle_id', $cycleId)
            ->orderBy('created_at')
            ->get()
            ->map(fn ($m) => $this->toDomain($m))
            ->all();
    }

    public function getTotalAllocatedByCycleId(string $cycleId): float
    {
        return (float) AllocationModel::where('cycle_id', $cycleId)->sum('amount');
    }

    public function save(AllocationEntity $allocation): void
    {
        AllocationModel::updateOrCreate(
            ['id' => $allocation->id()],
            [
                'cycle_id' => $allocation->cycleId(),
                'source'   => $allocation->source(),
                'target'   => $allocation->target()->value(),
                'amount'   => $allocation->amount()->amount(),
                'notes'    => $allocation->notes(),
            ]
        );
    }

    public function delete(string $id): void
    {
        AllocationModel::destroy($id);
    }

    private function toDomain(AllocationModel $model): AllocationEntity
    {
        return new AllocationEntity(
            id: $model->id,
            cycleId: $model->cycle_id,
            source: $model->source,
            target: AllocationTarget::fromString($model->target),
            amount: new Money((float) $model->amount),
            notes: $model->notes,
        );
    }
}
