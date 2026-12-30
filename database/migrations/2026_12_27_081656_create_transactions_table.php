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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
        
            $table->foreignId('user_id')
                  ->constrained()
                  ->restrictOnDelete();
        
            $table->foreignId('split_execution_id')
                  ->nullable()
                  ->constrained()
                  ->restrictOnDelete();
        
            $table->foreignId('salary_payment_id')
                  ->nullable()
                  ->constrained()
                  ->restrictOnDelete();
        
            $table->string('transaction_reference')->unique();
        
            $table->string('type');
        
            $table->unsignedBigInteger('amount');
        
            $table->string('currency', 3)->default('NGN');
        
            $table->string('status')->default('pending');
        
            $table->string('description')->nullable();
        
            $table->string('provider_reference')->nullable();
        
            $table->foreignId('related_transaction_id')
                  ->nullable()
                  ->constrained('transactions')
                  ->restrictOnDelete();
        
            $table->timestamp('completed_at')->nullable();
        
            $table->timestamps();
        
            $table->index(['user_id', 'type', 'status']);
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
