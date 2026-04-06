<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Domain\Entities\Transaction;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Transaction */
class TransactionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        /** @var Transaction $tx */
        $tx = $this->resource;

        return [
            'id'          => $tx->id(),
            'week_id'     => $tx->weekId(),
            'amount'      => $tx->amount()->amount(),
            'description' => $tx->description(),
            'date'        => $tx->date()->format('Y-m-d'),
            'category'    => $tx->category(),
        ];
    }
}
