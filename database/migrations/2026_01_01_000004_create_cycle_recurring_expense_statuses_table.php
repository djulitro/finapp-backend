<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cycle_recurring_expense_statuses', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('cycle_id')->constrained('cycles')->cascadeOnDelete();
            $table->foreignUuid('recurring_expense_id')->constrained('recurring_expenses')->cascadeOnDelete();
            $table->enum('status', ['pending', 'paid'])->default('pending');
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->unique(['cycle_id', 'recurring_expense_id'], 'cres_cycle_expense_unique');
            $table->index(['cycle_id', 'status'], 'cres_cycle_status_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cycle_recurring_expense_statuses');
    }
};
