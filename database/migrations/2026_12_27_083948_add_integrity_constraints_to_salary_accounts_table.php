<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Enforce one salary account per user.
        Schema::table('salary_accounts', function ($table) {
            $table->unique('user_id', 'salary_accounts_user_unique');
        });

        // Validate expected salary day.
        DB::statement("
            CREATE TRIGGER salary_accounts_validate_insert
            BEFORE INSERT ON salary_accounts
            FOR EACH ROW
            WHEN NEW.expected_salary_day IS NOT NULL
                 AND (NEW.expected_salary_day < 1 OR NEW.expected_salary_day > 31)
            BEGIN
                SELECT RAISE(ABORT, 'Expected salary day must be between 1 and 31');
            END;
        ");

        DB::statement("
            CREATE TRIGGER salary_accounts_validate_update
            BEFORE UPDATE ON salary_accounts
            FOR EACH ROW
            WHEN NEW.expected_salary_day IS NOT NULL
                 AND (NEW.expected_salary_day < 1 OR NEW.expected_salary_day > 31)
            BEGIN
                SELECT RAISE(ABORT, 'Expected salary day must be between 1 and 31');
            END;
        ");
    }

    public function down(): void
    {
        DB::statement('DROP TRIGGER IF EXISTS salary_accounts_validate_insert');
        DB::statement('DROP TRIGGER IF EXISTS salary_accounts_validate_update');

        Schema::table('salary_accounts', function ($table) {
            $table->dropUnique('salary_accounts_user_unique');
        });
    }
};
