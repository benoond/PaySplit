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
        Schema::create('split_rules', function (Blueprint $table) {
            $table->id();
        
            $table->foreignId('user_id')
                  ->constrained()
                  ->cascadeOnDelete();
        
            $table->foreignId('wallet_id')
                  ->nullable()
                  ->constrained()
                  ->restrictOnDelete();
        
            $table->foreignId('beneficiary_id')
                  ->nullable()
                  ->constrained()
                  ->restrictOnDelete();
        
            $table->string('name');
        
            $table->string('rule_type'); // fixed or percentage
        
            $table->unsignedBigInteger('value');
        
            $table->unsignedTinyInteger('priority');
        
            $table->string('status')->default('draft');
        
            $table->timestamps();
        
            $table->unique('wallet_id');
            $table->unique('beneficiary_id');
        
            $table->index(['user_id', 'status', 'priority']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('split_rules');
    }
};
