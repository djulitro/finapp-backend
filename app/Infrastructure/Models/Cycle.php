<?php

declare(strict_types=1);

namespace App\Infrastructure\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cycle extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'cycles';

    protected $fillable = [
        'id',
        'user_id',
        'income',
        'income_date',
        'start_date',
        'end_date',
        'needs_budget',
        'wants_budget',
        'savings_budget',
        'status',
        'notes',
    ];

    protected $casts = [
        'income'         => 'decimal:2',
        'needs_budget'   => 'decimal:2',
        'wants_budget'   => 'decimal:2',
        'savings_budget' => 'decimal:2',
        'income_date'    => 'date',
        'start_date'     => 'date',
        'end_date'       => 'date',
    ];

    public function weeks(): HasMany
    {
        return $this->hasMany(Week::class, 'cycle_id');
    }

    public function allocations(): HasMany
    {
        return $this->hasMany(Allocation::class, 'cycle_id');
    }

    public function savingsTransactions(): HasMany
    {
        return $this->hasMany(SavingsTransaction::class, 'cycle_id');
    }

    public function recurringExpenseStatuses(): HasMany
    {
        return $this->hasMany(CycleRecurringExpenseStatus::class, 'cycle_id');
    }
}
