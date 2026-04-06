<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Domain\Entities\Allocation;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Allocation */
class AllocationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        /** @var Allocation $allocation */
        $allocation = $this->resource;

        return [
            'id'       => $allocation->id(),
            'cycle_id' => $allocation->cycleId(),
            'source'   => $allocation->source(),
            'target'   => $allocation->target()->value(),
            'amount'   => $allocation->amount()->amount(),
            'notes'    => $allocation->notes(),
        ];
    }
}
