<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\RecurringExpense;
use App\Models\SavingsTransaction;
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
                'name'     => 'Usuario Demo',
                'password' => Hash::make('password'),
            ]
        );

        // Gastos recurrentes - necesidades
        RecurringExpense::factory()->needs()->create([
            'user_id'    => $demoUser->id,
            'name'       => 'Arriendo',
            'amount'     => 400000.00,
            'start_date' => '2026-01-01',
        ]);
        RecurringExpense::factory()->needs()->create([
            'user_id'    => $demoUser->id,
            'name'       => 'Electricidad',
            'amount'     => 50000.00,
            'start_date' => '2026-01-01',
        ]);
        RecurringExpense::factory()->needs()->create([
            'user_id'    => $demoUser->id,
            'name'       => 'Internet',
            'amount'     => 25000.00,
            'start_date' => '2026-01-01',
        ]);

        // Gastos recurrentes - gustos fijos
        RecurringExpense::factory()->wantsFixed()->create([
            'user_id'    => $demoUser->id,
            'name'       => 'Netflix',
            'amount'     => 8990.00,
            'start_date' => '2026-01-01',
        ]);
        RecurringExpense::factory()->wantsFixed()->create([
            'user_id'    => $demoUser->id,
            'name'       => 'Gimnasio',
            'amount'     => 30000.00,
            'start_date' => '2026-01-01',
        ]);

        // Ahorro inicial
        SavingsTransaction::factory()->deposit()->create([
            'user_id'     => $demoUser->id,
            'amount'      => 300000.00,
            'reason'      => 'emergency',
            'description' => 'Depósito de ahorro inicial',
            'date'        => '2026-01-15',
        ]);

        $this->command->info('Datos de prueba creados. Login: demo@finapp.test / password');
    }
}
