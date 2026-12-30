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
        Schema::create('split_execution_items', function (Blueprint $table) {
            $table->id();
        
            $table->foreignId('split_execution_id')
                  ->constrained()
                  ->restrictOnDelete();
        
            $table->foreignId('split_rule_id')
                  ->constrained()
                  ->restrictOnDelete();
        
            $table->foreignId('transaction_id')
                  ->nullable()
                  ->constrained()
                  ->restrictOnDelete();
        
            $table->unsignedTinyInteger('priority');
        
            $table->unsignedBigInteger('requested_amount');
        
            $table->unsignedBigInteger('available_amount');
        
            $table->unsignedBigInteger('allocated_amount')->default(0);
        
            $table->string('status')->default('pending');
        
            $table->text('reason')->nullable();
        
            $table->timestamps();
        
            $table->unique([
                'split_execution_id',
                'split_rule_id'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('split_execution_items');
    }
};
