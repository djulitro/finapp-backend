<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Application\DTOs\RegisterSavingsTransactionDTO;
use App\Application\UseCases\Savings\GetSavingsTransactions;
use App\Application\UseCases\Savings\RegisterSavingsTransaction;
use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterSavingsTransactionRequest;
use App\Http\Resources\SavingsTransactionResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SavingsController extends Controller
{
    public function __construct(
        private readonly RegisterSavingsTransaction $registerSavings,
        private readonly GetSavingsTransactions $getSavings,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $data = $this->getSavings->execute($request->user()->id);

        return response()->json([
            'data'    => SavingsTransactionResource::collection($data['transactions']),
            'balance' => $data['balance'],
        ]);
    }

    public function store(RegisterSavingsTransactionRequest $request): JsonResponse
    {
        $dto = new RegisterSavingsTransactionDTO(
            userId: $request->user()->id,
            amount: (float) $request->validated('amount'),
            type: $request->validated('type'),
            date: $request->validated('date'),
            reason: $request->validated('reason'),
            description: $request->validated('description'),
            cycleId: $request->validated('cycle_id'),
        );

        $transaction = $this->registerSavings->execute($dto);

        return response()->json(new SavingsTransactionResource($transaction), 201);
    }
}
