<?php

declare(strict_types=1);

namespace App\Infrastructure\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Week extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'weeks';

    protected $fillable = [
        'id',
        'cycle_id',
        'week_number',
        'start_date',
        'end_date',
        'budget_base',
        'budget_adjusted',
        'spent',
    ];

    protected $casts = [
        'budget_base'     => 'decimal:2',
        'budget_adjusted' => 'decimal:2',
        'spent'           => 'decimal:2',
        'week_number'     => 'integer',
        'start_date'      => 'date',
        'end_date'        => 'date',
    ];

    public function cycle(): BelongsTo
    {
        return $this->belongsTo(Cycle::class, 'cycle_id');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'week_id');
    }
}
