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
        Schema::create('webhook_events', function (Blueprint $table) {
            $table->id();
        
            $table->string('provider');
        
            $table->string('provider_event_id');
        
            $table->string('event_type');
        
            $table->string('status')->default('received');
        
            $table->json('payload')->nullable();
        
            $table->text('processing_error')->nullable();
        
            $table->timestamp('processed_at')->nullable();
        
            $table->timestamps();
        
            $table->unique(['provider', 'provider_event_id']);
            $table->index(['provider', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('webhook_events');
    }
};
