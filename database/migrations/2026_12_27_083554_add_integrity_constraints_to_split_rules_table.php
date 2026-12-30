
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            CREATE TRIGGER split_rules_integrity_insert
            BEFORE INSERT ON split_rules
            FOR EACH ROW
            WHEN
                (
                    (NEW.wallet_id IS NOT NULL AND NEW.beneficiary_id IS NOT NULL)
                    OR
                    (NEW.wallet_id IS NULL AND NEW.beneficiary_id IS NULL)
                )
                OR NEW.priority < 1
                OR NEW.priority > 10
                OR NEW.rule_type NOT IN ('fixed', 'percentage')
                OR NEW.value < 1
                OR (
                    NEW.rule_type = 'percentage'
                    AND NEW.value > 10000
                )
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
            BEGIN
                SELECT RAISE(ABORT, 'Invalid split rule data');
            END;
        ");

        DB::statement("
            CREATE TRIGGER split_rules_integrity_update
            BEFORE UPDATE ON split_rules
            FOR EACH ROW
            WHEN
                (
                    (NEW.wallet_id IS NOT NULL AND NEW.beneficiary_id IS NOT NULL)
                    OR
                    (NEW.wallet_id IS NULL AND NEW.beneficiary_id IS NULL)
                )
                OR NEW.priority < 1
                OR NEW.priority > 10
                OR NEW.rule_type NOT IN ('fixed', 'percentage')
                OR NEW.value < 1
                OR (
                    NEW.rule_type = 'percentage'
                    AND NEW.value > 10000
                )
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
            BEGIN
                SELECT RAISE(ABORT, 'Invalid split rule data');
            END;
        ");
    }

    public function down(): void
    {
        DB::statement('DROP TRIGGER IF EXISTS split_rules_integrity_insert');
        DB::statement('DROP TRIGGER IF EXISTS split_rules_integrity_update');
    }
};
