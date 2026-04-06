<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Infrastructure\Models\RecurringExpense;
use App\Infrastructure\Models\SavingsTransaction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $demoUser = User::firstOrCreate(
            ['email' => 'demo@finapp.test'],
            [
                'name'     => 'Demo User',
                'password' => Hash::make('password'),
            ]
        );

        // Recurring expenses - needs
        RecurringExpense::factory()->needs()->create([
            'user_id'    => $demoUser->id,
            'name'       => 'Rent',
            'amount'     => 800.00,
            'start_date' => '2026-01-01',
        ]);
        RecurringExpense::factory()->needs()->create([
            'user_id'    => $demoUser->id,
            'name'       => 'Electricity',
            'amount'     => 80.00,
            'start_date' => '2026-01-01',
        ]);
        RecurringExpense::factory()->needs()->create([
            'user_id'    => $demoUser->id,
            'name'       => 'Internet',
            'amount'     => 40.00,
            'start_date' => '2026-01-01',
        ]);

        // Recurring expenses - wants_fixed
        RecurringExpense::factory()->wantsFixed()->create([
            'user_id'    => $demoUser->id,
            'name'       => 'Netflix',
            'amount'     => 15.99,
            'start_date' => '2026-01-01',
        ]);
        RecurringExpense::factory()->wantsFixed()->create([
            'user_id'    => $demoUser->id,
            'name'       => 'Gym',
            'amount'     => 30.00,
            'start_date' => '2026-01-01',
        ]);

        // Initial savings
        SavingsTransaction::factory()->deposit()->create([
            'user_id'     => $demoUser->id,
            'amount'      => 500.00,
            'reason'      => 'emergency',
            'description' => 'Initial savings deposit',
            'date'        => '2026-01-15',
        ]);

        $this->command->info('Seeder done. Login: demo@finapp.test / password');
    }
}
