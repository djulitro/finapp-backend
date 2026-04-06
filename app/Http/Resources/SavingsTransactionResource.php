<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Domain\Entities\SavingsTransaction;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin SavingsTransaction */
class SavingsTransactionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        /** @var SavingsTransaction $tx */
        $tx = $this->resource;

        return [
            'id'          => $tx->id(),
            'cycle_id'    => $tx->cycleId(),
            'amount'      => $tx->amount()->amount(),
            'type'        => $tx->type(),
            'reason'      => $tx->reason(),
            'description' => $tx->description(),
            'date'        => $tx->date()->format('Y-m-d'),
        ];
    }
}
