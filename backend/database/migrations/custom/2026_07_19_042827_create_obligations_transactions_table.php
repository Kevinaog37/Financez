<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('obligations_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId("obligation_id")
            ->constrained("obligations")
            ->cascadeOnUpdate()
            ->cascadeOnDelete();
            $table->foreignId("transaction_id")
            ->constrained("transactions")
            ->cascadeOnUpdate()
            ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('obligations_transactions');
    }
};
