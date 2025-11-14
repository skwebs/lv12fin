<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('debited_account_id')->constrained('accounts')->onDelete('cascade');
            $table->foreignId('credited_account_id')->constrained('accounts')->onDelete('cascade');

            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();

            $table->decimal('amount', 15, 2);
            $table->date('date');
            $table->time('time');

            $table->date('settlement_date')->nullable();
            $table->string('description')->nullable();

            $table->timestamps();

            $table->index(['debited_account_id']);
            $table->index(['credited_account_id']);
            $table->index(['category_id']);
            $table->index(['date']);
            $table->index(['time']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
