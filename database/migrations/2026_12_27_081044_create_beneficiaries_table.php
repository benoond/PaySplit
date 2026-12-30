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
        Schema::create('beneficiaries', function (Blueprint $table) {
            $table->id();
        
            $table->foreignId('user_id')
                  ->constrained()
                  ->cascadeOnDelete();
        
            $table->string('name');
            $table->string('bank_name');
            $table->string('bank_code')->nullable();
        
            $table->string('account_number');
            $table->string('account_name')->nullable();
        
            $table->string('provider')->nullable();
            $table->string('provider_reference')->nullable();
        
            $table->string('currency', 3)->default('NGN');
        
            $table->string('status')->default('pending');
        
            $table->string('narration')->nullable();
        
            $table->timestamps();
        
            $table->index(['user_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('beneficiaries');
    }
};
