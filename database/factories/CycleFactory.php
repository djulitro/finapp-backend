<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Infrastructure\Models\Cycle;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class CycleFactory extends Factory
{
    protected $model = Cycle::class;

    public function definition(): array
    {
        $income    = $this->faker->randomFloat(2, 2000, 8000);
        $startDate = $this->faker->dateTimeBetween('-3 months', 'now');
        // Ensure start is a Monday
        $startDate->modify('last monday');

        return [
            'user_id'        => User::factory(),
            'income'         => $income,
            'income_date'    => $startDate->format('Y-m-d'),
            'start_date'     => $startDate->format('Y-m-d'),
            'end_date'       => (clone $startDate)->modify('+27 days')->format('Y-m-d'), // 4 weeks
            'needs_budget'   => round($income * 0.50, 2),
            'wants_budget'   => round($income * 0.30, 2),
            'savings_budget' => round($income * 0.20, 2),
            'status'         => 'active',
            'notes'          => null,
        ];
    }

    public function closed(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'closed']);
    }
}
