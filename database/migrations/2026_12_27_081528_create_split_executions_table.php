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
        Schema::create('split_executions', function (Blueprint $table) {
            $table->id();
        
            $table->foreignId('user_id')
                  ->constrained()
                  ->restrictOnDelete();
        
            $table->foreignId('salary_payment_id')
                  ->nullable()
                  ->constrained()
                  ->restrictOnDelete();
        
            $table->string('execution_reference')->unique();
        
            $table->string('execution_type')->default('automatic');
        
            $table->unsignedBigInteger('original_amount');
        
            $table->unsignedBigInteger('allocated_amount')->default(0);
        
            $table->unsignedBigInteger('remaining_amount')->default(0);
        
            $table->string('status')->default('pending');
        
            $table->text('failure_reason')->nullable();
        
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
        
            $table->timestamps();
        
            $table->index(['user_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('split_executions');
    }
};
