<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Application\DTOs\RegisterTransactionDTO;
use App\Application\UseCases\Transaction\GetTransactionsByWeek;
use App\Application\UseCases\Transaction\RegisterTransaction;
use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterTransactionRequest;
use App\Http\Resources\TransactionResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TransactionController extends Controller
{
    public function __construct(
        private readonly RegisterTransaction $registerTransaction,
        private readonly GetTransactionsByWeek $getTransactions,
    ) {}

    public function store(RegisterTransactionRequest $request): JsonResponse
    {
        $dto = new RegisterTransactionDTO(
            userId: $request->user()->id,
            weekId: $request->validated('week_id'),
            amount: (float) $request->validated('amount'),
            description: $request->validated('description'),
            date: $request->validated('date'),
            category: $request->validated('category'),
        );

        $transaction = $this->registerTransaction->execute($dto);

        return response()->json(new TransactionResource($transaction), 201);
    }

    public function byWeek(string $weekId): AnonymousResourceCollection
    {
        $transactions = $this->getTransactions->execute($weekId);
        return TransactionResource::collection($transactions);
    }
}
