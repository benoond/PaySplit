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
        Schema::create('kyc_records', function (Blueprint $table) {
            $table->id();
        
            $table->foreignId('user_id')
                  ->constrained()
                  ->cascadeOnDelete();
        
            $table->string('country');
            $table->string('identity_type')->nullable();
            $table->string('identity_reference')->nullable();
        
            $table->string('status')->default('not_started');
        
            $table->string('provider')->nullable();
            $table->string('provider_reference')->nullable();
        
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('verified_at')->nullable();
        
            $table->text('rejection_reason')->nullable();
        
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kyc_records');
    }
};
