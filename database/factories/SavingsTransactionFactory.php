<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Infrastructure\Models\SavingsTransaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class SavingsTransactionFactory extends Factory
{
    protected $model = SavingsTransaction::class;

    public function definition(): array
    {
        return [
            'user_id'     => User::factory(),
            'cycle_id'    => null,
            'amount'      => $this->faker->randomFloat(2, 50, 1000),
            'type'        => $this->faker->randomElement(['deposit', 'withdrawal']),
            'reason'      => $this->faker->randomElement(['emergency', 'travel', 'investment', null]),
            'description' => $this->faker->optional()->sentence(),
            'date'        => $this->faker->dateTimeBetween('-6 months', 'now')->format('Y-m-d'),
        ];
    }

    public function deposit(): static
    {
        return $this->state(fn (array $attributes) => ['type' => 'deposit']);
    }

    public function withdrawal(): static
    {
        return $this->state(fn (array $attributes) => ['type' => 'withdrawal']);
    }
}
