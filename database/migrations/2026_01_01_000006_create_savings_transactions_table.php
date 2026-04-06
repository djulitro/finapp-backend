<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('savings_transactions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignUuid('cycle_id')->nullable()->constrained('cycles')->nullOnDelete();
            $table->decimal('amount', 12, 2);
            $table->enum('type', ['deposit', 'withdrawal']);
            $table->string('reason', 100)->nullable();
            $table->text('description')->nullable();
            $table->date('date');
            $table->timestamps();

            $table->index(['user_id', 'type']);
            $table->index(['user_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('savings_transactions');
    }
};
