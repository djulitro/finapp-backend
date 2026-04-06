<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Application\DTOs\CreateRecurringExpenseDTO;
use App\Application\DTOs\UpdateRecurringExpenseDTO;
use App\Application\UseCases\RecurringExpense\CreateRecurringExpense;
use App\Application\UseCases\RecurringExpense\DeleteRecurringExpense;
use App\Application\UseCases\RecurringExpense\GetRecurringExpenses;
use App\Application\UseCases\RecurringExpense\MarkExpenseAsPaid;
use App\Application\UseCases\RecurringExpense\UpdateRecurringExpense;
use App\Http\Controllers\Controller;
use App\Http\Requests\CreateRecurringExpenseRequest;
use App\Http\Requests\UpdateRecurringExpenseRequest;
use App\Http\Resources\RecurringExpenseResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class RecurringExpenseController extends Controller
{
    public function __construct(
        private readonly CreateRecurringExpense $createExpense,
        private readonly UpdateRecurringExpense $updateExpense,
        private readonly DeleteRecurringExpense $deleteExpense,
        private readonly GetRecurringExpenses $getExpenses,
        private readonly MarkExpenseAsPaid $markAsPaid,
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $expenses = $this->getExpenses->execute($request->user()->id);
        return RecurringExpenseResource::collection($expenses);
    }

    public function store(CreateRecurringExpenseRequest $request): JsonResponse
    {
        $dto = new CreateRecurringExpenseDTO(
            userId: $request->user()->id,
            name: $request->validated('name'),
            amount: (float) $request->validated('amount'),
            type: $request->validated('type'),
            startDate: $request->validated('start_date'),
            endDate: $request->validated('end_date'),
            isActive: (bool) ($request->validated('is_active') ?? true),
        );

        $expense = $this->createExpense->execute($dto);

        return response()->json(new RecurringExpenseResource($expense), 201);
    }

    public function update(UpdateRecurringExpenseRequest $request, string $id): JsonResponse
    {
        $dto = new UpdateRecurringExpenseDTO(
            expenseId: $id,
            name: $request->validated('name'),
            amount: (float) $request->validated('amount'),
            type: $request->validated('type'),
            startDate: $request->validated('start_date'),
            endDate: $request->validated('end_date'),
            isActive: (bool) ($request->validated('is_active') ?? true),
        );

        $expense = $this->updateExpense->execute($dto, $request->user()->id);

        return response()->json(new RecurringExpenseResource($expense));
    }

    public function destroy(Request $request, string $id): JsonResponse
    {
        $this->deleteExpense->execute($id, $request->user()->id);
        return response()->json(null, 204);
    }

    public function markPaid(Request $request, string $id): JsonResponse
    {
        $cycleId = $request->input('cycle_id');

        if (!$cycleId) {
            return response()->json(['message' => 'cycle_id is required'], 422);
        }

        $this->markAsPaid->execute($id, $cycleId, $request->user()->id);

        return response()->json(['message' => 'Expense marked as paid']);
    }
}
