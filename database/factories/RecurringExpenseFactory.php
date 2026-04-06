<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Infrastructure\Models\RecurringExpense;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class RecurringExpenseFactory extends Factory
{
    protected $model = RecurringExpense::class;

    public function definition(): array
    {
        return [
            'user_id'    => User::factory(),
            'name'       => $this->faker->randomElement(['Rent', 'Netflix', 'Gym', 'Internet', 'Phone', 'Electricity', 'Water']),
            'amount'     => $this->faker->randomFloat(2, 20, 500),
            'type'       => $this->faker->randomElement(['needs', 'wants_fixed']),
            'start_date' => $this->faker->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
            'end_date'   => null,
            'is_active'  => true,
        ];
    }

    public function needs(): static
    {
        return $this->state(fn (array $attributes) => ['type' => 'needs']);
    }

    public function wantsFixed(): static
    {
        return $this->state(fn (array $attributes) => ['type' => 'wants_fixed']);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => ['is_active' => false]);
    }
}
