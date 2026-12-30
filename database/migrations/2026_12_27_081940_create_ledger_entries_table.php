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
        Schema::create('ledger_entries', function (Blueprint $table) {
            $table->id();
        
            $table->foreignId('transaction_id')
                  ->constrained()
                  ->restrictOnDelete();
        
            $table->foreignId('ledger_account_id')
                  ->constrained()
                  ->restrictOnDelete();
        
            $table->string('entry_type'); // debit or credit
        
            $table->unsignedBigInteger('amount');
        
            $table->string('currency', 3)->default('NGN');
        
            $table->text('description')->nullable();
        
            $table->timestamps();
        
            $table->index(['ledger_account_id', 'entry_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ledger_entries');
    }
};
