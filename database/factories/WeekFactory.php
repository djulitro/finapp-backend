<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Infrastructure\Models\Cycle;
use App\Infrastructure\Models\Week;
use Illuminate\Database\Eloquent\Factories\Factory;

class WeekFactory extends Factory
{
    protected $model = Week::class;

    public function definition(): array
    {
        $budget = $this->faker->randomFloat(2, 200, 800);

        return [
            'cycle_id'        => Cycle::factory(),
            'week_number'     => 1,
            'start_date'      => now()->startOfWeek()->format('Y-m-d'),
            'end_date'        => now()->endOfWeek()->format('Y-m-d'),
            'budget_base'     => $budget,
            'budget_adjusted' => null,
            'spent'           => 0,
        ];
    }
}
