<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('split_rules', function (Blueprint $table) {
            $table->unique('wallet_id', 'split_rules_wallet_unique');
            $table->unique('beneficiary_id', 'split_rules_beneficiary_unique');
        });
    }

    public function down(): void
    {
        Schema::table('split_rules', function (Blueprint $table) {
            $table->dropUnique('split_rules_wallet_unique');
            $table->dropUnique('split_rules_beneficiary_unique');
        });
    }
};