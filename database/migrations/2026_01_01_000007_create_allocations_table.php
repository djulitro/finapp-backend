<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('allocations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('cycle_id')->constrained('cycles')->cascadeOnDelete();
            $table->enum('source', ['needs_remaining']);
            $table->enum('target', ['savings', 'wants']);
            $table->decimal('amount', 12, 2);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('cycle_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('allocations');
    }
};
