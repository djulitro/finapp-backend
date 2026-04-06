<?php

declare(strict_types=1);

use App\Http\Controllers\Api\AllocationController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CycleController;
use App\Http\Controllers\Api\RecurringExpenseController;
use App\Http\Controllers\Api\SavingsController;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\WeekController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public routes
|--------------------------------------------------------------------------
*/
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login',    [AuthController::class, 'login']);
});

/*
|--------------------------------------------------------------------------
| Protected routes (Sanctum)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::post('auth/logout', [AuthController::class, 'logout']);
    Route::get('auth/me',      [AuthController::class, 'me']);

    // Cycles
    Route::get('cycles',             [CycleController::class, 'index']);
    Route::post('cycles',            [CycleController::class, 'store']);
    Route::get('cycles/{id}',        [CycleController::class, 'show']);
    Route::get('cycles/{id}/budget', [CycleController::class, 'budget']);

    // Weeks
    Route::get('cycles/{cycleId}/weeks', [WeekController::class, 'byCycle']);
    Route::patch('weeks/{id}',           [WeekController::class, 'update']);

    // Transactions
    Route::post('transactions',               [TransactionController::class, 'store']);
    Route::get('weeks/{weekId}/transactions', [TransactionController::class, 'byWeek']);

    // Recurring Expenses
    Route::get('expenses',                  [RecurringExpenseController::class, 'index']);
    Route::post('expenses',                 [RecurringExpenseController::class, 'store']);
    Route::put('expenses/{id}',             [RecurringExpenseController::class, 'update']);
    Route::delete('expenses/{id}',          [RecurringExpenseController::class, 'destroy']);
    Route::patch('expenses/{id}/mark-paid', [RecurringExpenseController::class, 'markPaid']);

    // Savings
    Route::get('savings',  [SavingsController::class, 'index']);
    Route::post('savings', [SavingsController::class, 'store']);

    // Allocations
    Route::post('cycles/{cycleId}/allocations', [AllocationController::class, 'store']);
});
