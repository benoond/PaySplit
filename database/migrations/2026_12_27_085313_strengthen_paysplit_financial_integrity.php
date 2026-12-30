<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | 1. Prevent duplicate split executions for a salary payment
        |--------------------------------------------------------------------------
        */

        Schema::table('split_executions', function (Blueprint $table) {
            $table->unique(
                'salary_payment_id',
                'split_executions_salary_payment_unique'
            );
        });

        /*
        |--------------------------------------------------------------------------
        | 2. Add provider identification to transactions
        |--------------------------------------------------------------------------
        */

        Schema::table('transactions', function (Blueprint $table) {
            $table->string('provider')->nullable();
            $table->unique(
                ['provider', 'provider_reference'],
                'transactions_provider_reference_unique'
            );
        });

        /*
        |--------------------------------------------------------------------------
        | 3. Link ledger accounts to their respective destinations
        |--------------------------------------------------------------------------
        */

        Schema::table('ledger_accounts', function (Blueprint $table) {
            $table->foreignId('wallet_id')
                ->nullable()
                ->unique()
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('beneficiary_id')
                ->nullable()
                ->unique()
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('salary_account_id')
                ->nullable()
                ->unique()
                ->constrained()
                ->restrictOnDelete();
        });

        /*
        |--------------------------------------------------------------------------
        | 4. Validate salary payment ownership and references
        |--------------------------------------------------------------------------
        */

        DB::statement("
            CREATE TRIGGER salary_payment_integrity_insert
            BEFORE INSERT ON salary_payments
            FOR EACH ROW
            WHEN
                NOT EXISTS (
                    SELECT 1 FROM salary_accounts
                    WHERE salary_accounts.id = NEW.salary_account_id
                    AND salary_accounts.user_id = NEW.user_id
                )
                OR (
                    NEW.status = 'confirmed'
                    AND (
                        NEW.provider_reference IS NULL
                        OR NEW.provider_reference = ''
                    )
                )
            BEGIN
                SELECT RAISE(ABORT, 'Invalid salary payment data');
            END;
        ");

        DB::statement("
            CREATE TRIGGER salary_payment_integrity_update
            BEFORE UPDATE ON salary_payments
            FOR EACH ROW
            WHEN
                NOT EXISTS (
                    SELECT 1 FROM salary_accounts
                    WHERE salary_accounts.id = NEW.salary_account_id
                    AND salary_accounts.user_id = NEW.user_id
                )
                OR (
                    NEW.status = 'confirmed'
                    AND (
                        NEW.provider_reference IS NULL
                        OR NEW.provider_reference = ''
                    )
                )
            BEGIN
                SELECT RAISE(ABORT, 'Invalid salary payment data');
            END;
        ");

        /*
        |--------------------------------------------------------------------------
        | 5. Validate split execution ownership
        |--------------------------------------------------------------------------
        */

        DB::statement("
            CREATE TRIGGER split_execution_integrity_insert
            BEFORE INSERT ON split_executions
            FOR EACH ROW
            WHEN
                NEW.salary_payment_id IS NOT NULL
                AND NOT EXISTS (
                    SELECT 1 FROM salary_payments
                    WHERE salary_payments.id = NEW.salary_payment_id
                    AND salary_payments.user_id = NEW.user_id
                )
            BEGIN
                SELECT RAISE(ABORT, 'Salary payment does not belong to this user');
            END;
        ");

        DB::statement("
            CREATE TRIGGER split_execution_integrity_update
            BEFORE UPDATE ON split_executions
            FOR EACH ROW
            WHEN
                NEW.salary_payment_id IS NOT NULL
                AND NOT EXISTS (
                    SELECT 1 FROM salary_payments
                    WHERE salary_payments.id = NEW.salary_payment_id
                    AND salary_payments.user_id = NEW.user_id
                )
            BEGIN
                SELECT RAISE(ABORT, 'Salary payment does not belong to this user');
            END;
        ");

        /*
        |--------------------------------------------------------------------------
        | 6. Validate transaction ownership
        |--------------------------------------------------------------------------
        */

        DB::statement("
            CREATE TRIGGER transaction_integrity_insert
            BEFORE INSERT ON transactions
            FOR EACH ROW
            WHEN
                (
                    NEW.provider_reference IS NOT NULL
                    AND NEW.provider IS NULL
                )
                OR (
                    NEW.split_execution_id IS NOT NULL
                    AND NOT EXISTS (
                        SELECT 1 FROM split_executions
                        WHERE split_executions.id = NEW.split_execution_id
                        AND split_executions.user_id = NEW.user_id
                    )
                )
                OR (
                    NEW.salary_payment_id IS NOT NULL
                    AND NOT EXISTS (
                        SELECT 1 FROM salary_payments
                        WHERE salary_payments.id = NEW.salary_payment_id
                        AND salary_payments.user_id = NEW.user_id
                    )
                )
            BEGIN
                SELECT RAISE(ABORT, 'Invalid transaction ownership or provider data');
            END;
        ");

        DB::statement("
            CREATE TRIGGER transaction_integrity_update
            BEFORE UPDATE ON transactions
            FOR EACH ROW
            WHEN
                (
                    NEW.provider_reference IS NOT NULL
                    AND NEW.provider IS NULL
                )
                OR (
                    NEW.split_execution_id IS NOT NULL
                    AND NOT EXISTS (
                        SELECT 1 FROM split_executions
                        WHERE split_executions.id = NEW.split_execution_id
                        AND split_executions.user_id = NEW.user_id
                    )
                )
                OR (
                    NEW.salary_payment_id IS NOT NULL
                    AND NOT EXISTS (
                        SELECT 1 FROM salary_payments
                        WHERE salary_payments.id = NEW.salary_payment_id
                        AND salary_payments.user_id = NEW.user_id
                    )
                )
            BEGIN
                SELECT RAISE(ABORT, 'Invalid transaction ownership or provider data');
            END;
        ");

        /*
        |--------------------------------------------------------------------------
        | 7. Validate ledger account ownership and destination links
        |--------------------------------------------------------------------------
        */

        DB::statement("
            CREATE TRIGGER ledger_account_integrity_insert
            BEFORE INSERT ON ledger_accounts
            FOR EACH ROW
            WHEN
                (
                    (NEW.wallet_id IS NOT NULL)
                    + (NEW.beneficiary_id IS NOT NULL)
                    + (NEW.salary_account_id IS NOT NULL)
                ) > 1
                OR (
                    NEW.wallet_id IS NOT NULL
                    AND NOT EXISTS (
                        SELECT 1 FROM wallets
                        WHERE wallets.id = NEW.wallet_id
                        AND wallets.user_id = NEW.user_id
                    )
                )
                OR (
                    NEW.beneficiary_id IS NOT NULL
                    AND NOT EXISTS (
                        SELECT 1 FROM beneficiaries
                        WHERE beneficiaries.id = NEW.beneficiary_id
                        AND beneficiaries.user_id = NEW.user_id
                    )
                )
                OR (
                    NEW.salary_account_id IS NOT NULL
                    AND NOT EXISTS (
                        SELECT 1 FROM salary_accounts
                        WHERE salary_accounts.id = NEW.salary_account_id
                        AND salary_accounts.user_id = NEW.user_id
                    )
                )
            BEGIN
                SELECT RAISE(ABORT, 'Invalid ledger account ownership');
            END;
        ");

        DB::statement("
            CREATE TRIGGER ledger_account_integrity_update
            BEFORE UPDATE ON ledger_accounts
            FOR EACH ROW
            WHEN
                (
                    (NEW.wallet_id IS NOT NULL)
                    + (NEW.beneficiary_id IS NOT NULL)
                    + (NEW.salary_account_id IS NOT NULL)
                ) > 1
                OR (
                    NEW.wallet_id IS NOT NULL
                    AND NOT EXISTS (
                        SELECT 1 FROM wallets
                        WHERE wallets.id = NEW.wallet_id
                        AND wallets.user_id = NEW.user_id
                    )
                )
                OR (
                    NEW.beneficiary_id IS NOT NULL
                    AND NOT EXISTS (
                        SELECT 1 FROM beneficiaries
                        WHERE beneficiaries.id = NEW.beneficiary_id
                        AND beneficiaries.user_id = NEW.user_id
                    )
                )
                OR (
                    NEW.salary_account_id IS NOT NULL
                    AND NOT EXISTS (
                        SELECT 1 FROM salary_accounts
                        WHERE salary_accounts.id = NEW.salary_account_id
                        AND salary_accounts.user_id = NEW.user_id
                    )
                )
            BEGIN
                SELECT RAISE(ABORT, 'Invalid ledger account ownership');
            END;
        ");

        /*
        |--------------------------------------------------------------------------
        | 8. Validate and protect ledger entries
        |--------------------------------------------------------------------------
        */

        DB::statement("
            CREATE TRIGGER ledger_entry_integrity_insert
            BEFORE INSERT ON ledger_entries
            FOR EACH ROW
            WHEN
                NEW.amount < 1
                OR NEW.entry_type NOT IN ('debit', 'credit')
                OR NOT EXISTS (
                    SELECT 1
                    FROM transactions
                    JOIN ledger_accounts
                    ON ledger_accounts.id = NEW.ledger_account_id
                    WHERE transactions.id = NEW.transaction_id
                    AND transactions.currency = NEW.currency
                    AND ledger_accounts.currency = NEW.currency
                )
            BEGIN
                SELECT RAISE(ABORT, 'Invalid ledger entry');
            END;
        ");

        DB::statement("
            CREATE TRIGGER ledger_entries_immutable_update
            BEFORE UPDATE ON ledger_entries
            FOR EACH ROW
            BEGIN
                SELECT RAISE(ABORT, 'Ledger entries cannot be updated');
            END;
        ");

        DB::statement("
            CREATE TRIGGER ledger_entries_immutable_delete
            BEFORE DELETE ON ledger_entries
            FOR EACH ROW
            BEGIN
                SELECT RAISE(ABORT, 'Ledger entries cannot be deleted');
            END;
        ");
    }

    public function down(): void
    {
        $triggers = [
            'salary_payment_integrity_insert',
            'salary_payment_integrity_update',
            'split_execution_integrity_insert',
            'split_execution_integrity_update',
            'transaction_integrity_insert',
            'transaction_integrity_update',
            'ledger_account_integrity_insert',
            'ledger_account_integrity_update',
            'ledger_entry_integrity_insert',
            'ledger_entries_immutable_update',
            'ledger_entries_immutable_delete',
        ];

        foreach ($triggers as $trigger) {
            DB::statement("DROP TRIGGER IF EXISTS {$trigger}");
        }

        Schema::table('ledger_accounts', function (Blueprint $table) {
            $table->dropForeign(['wallet_id']);
            $table->dropForeign(['beneficiary_id']);
            $table->dropForeign(['salary_account_id']);

            $table->dropUnique(['wallet_id']);
            $table->dropUnique(['beneficiary_id']);
            $table->dropUnique(['salary_account_id']);

            $table->dropColumn([
                'wallet_id',
                'beneficiary_id',
                'salary_account_id',
            ]);
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->dropUnique('transactions_provider_reference_unique');
            $table->dropColumn('provider');
        });

        Schema::table('split_executions', function (Blueprint $table) {
            $table->dropUnique('split_executions_salary_payment_unique');
        });
    }
};
