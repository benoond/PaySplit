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
        Schema::create('salary_payments', function (Blueprint $table) {
            $table->id();
        
            $table->foreignId('user_id')
                  ->constrained()
                  ->restrictOnDelete();
        
            $table->foreignId('salary_account_id')
                  ->constrained()
                  ->restrictOnDelete();
        
            $table->string('provider');
            $table->string('provider_reference')->nullable();
        
            $table->unsignedBigInteger('amount');
        
            $table->string('currency', 3)->default('NGN');
        
            $table->string('status')->default('pending');
        
            $table->timestamp('received_at')->nullable();
            $table->timestamp('confirmed_at')->nullable();
        
            $table->string('payment_description')->nullable();
        
            $table->timestamps();
        
            $table->unique(['provider', 'provider_reference']);
            $table->index(['user_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salary_payments');
    }
};
