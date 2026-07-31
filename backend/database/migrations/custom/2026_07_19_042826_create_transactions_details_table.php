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
        Schema::create('transactions_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')
            ->constrained("transactions")
            ->cascadeOnDelete();
            $table->foreignId("user_account_id")
            ->constrained("users_accounts")
            ->cascadeOnDelete()
            ->cascadeOnUpdate();
            $table->float("amount");
            $table->enum("type",["income", "revenue", "transaction"]);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions_details');
    }
};
