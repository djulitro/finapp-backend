<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Infrastructure\Models\Transaction;
use App\Infrastructure\Models\Week;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TransactionFactory extends Factory
{
    protected $model = Transaction::class;

    public function definition(): array
    {
        return [
            'user_id'     => User::factory(),
            'week_id'     => Week::factory(),
            'amount'      => $this->faker->randomFloat(2, 5, 200),
            'description' => $this->faker->sentence(3),
            'date'        => $this->faker->dateTimeBetween('-1 month', 'now')->format('Y-m-d'),
            'category'    => $this->faker->randomElement(['food', 'transport', 'entertainment', 'health', null]),
        ];
    }
}
