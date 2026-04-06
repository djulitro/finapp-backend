<?php

declare(strict_types=1);

namespace App\Infrastructure\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RecurringExpense extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'recurring_expenses';

    protected $fillable = [
        'id',
        'user_id',
        'name',
        'amount',
        'type',
        'start_date',
        'end_date',
        'is_active',
    ];

    protected $casts = [
        'amount'     => 'decimal:2',
        'is_active'  => 'boolean',
        'start_date' => 'date',
        'end_date'   => 'date',
    ];

    public function cycleStatuses(): HasMany
    {
        return $this->hasMany(CycleRecurringExpenseStatus::class, 'recurring_expense_id');
    }
}
