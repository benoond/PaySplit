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
        Schema::create('ledger_accounts', function (Blueprint $table) {
            $table->id();
        
            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained()
                  ->restrictOnDelete();
        
            $table->string('account_name');
        
            $table->string('account_type');
        
            $table->string('currency', 3)->default('NGN');
        
            $table->string('status')->default('active');
        
            $table->timestamps();
        
            $table->index(['user_id', 'account_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ledger_accounts');
    }
};
