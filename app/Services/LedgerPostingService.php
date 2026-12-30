<?php

namespace App\Services;

use App\Models\LedgerAccount;
use App\Models\LedgerEntry;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use LogicException;

class LedgerPostingService
{
    public function post(Transaction $transaction, array $entries): array
    {
        if (count($entries) < 2) {
            throw new InvalidArgumentException(
                'A ledger transaction must have at least two entries.'
            );
        }

        return DB::transaction(function () use ($transaction, $entries) {

            $lockedTransaction = Transaction::whereKey($transaction->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Prevent duplicate posting.
            if ($lockedTransaction->ledgerEntries()->exists()) {
                throw new LogicException(
                    'This transaction has already been posted to the ledger.'
                );
            }

            $debitTotal = 0;
            $creditTotal = 0;
            $preparedEntries = [];
            $accountIds = [];

            foreach ($entries as $entry) {
                $type = $entry['entry_type'] ?? null;
                $amount = $entry['amount'] ?? null;
                $accountId = $entry['ledger_account_id'] ?? null;

                if (!in_array($type, ['debit', 'credit'], true)) {
                    throw new InvalidArgumentException(
                        'Entry type must be debit or credit.'
                    );
                }

                if (!is_int($amount) || $amount <= 0) {
                    throw new InvalidArgumentException(
                        'Entry amount must be a positive integer in kobo.'
                    );
                }

                if (!is_int($accountId) || $accountId <= 0) {
                    throw new InvalidArgumentException(
                        'A valid ledger account ID is required.'
                    );
                }

                if ($type === 'debit') {
                    $debitTotal += $amount;
                } else {
                    $creditTotal += $amount;
                }

                $accountIds[] = $accountId;

                $preparedEntries[] = [
                    'ledger_account_id' => $accountId,
                    'entry_type' => $type,
                    'amount' => $amount,
                    'description' => $entry['description'] ?? null,
                ];
            }

            // Verify that the books balance.
            if ($debitTotal !== $creditTotal) {
                throw new InvalidArgumentException(
                    'Ledger is not balanced. Total debits must equal total credits.'
                );
            }

            $accounts = LedgerAccount::whereIn('id', array_unique($accountIds))
                ->where('user_id', $lockedTransaction->user_id)
                ->where('status', 'active')
                ->get()
                ->keyBy('id');

            // Verify every account exists and uses the transaction currency.
            foreach ($preparedEntries as $entry) {
                $account = $accounts->get($entry['ledger_account_id']);

                if (!$account) {
                    throw new InvalidArgumentException(
                        'A ledger account is invalid, inactive, or does not belong to this user.'
                    );
                }

                if ($account->currency !== $lockedTransaction->currency) {
                    throw new InvalidArgumentException(
                        'Ledger account currency does not match transaction currency.'
                    );
                }
            }

            // Save all entries together.
            foreach ($preparedEntries as $entry) {
                LedgerEntry::create([
                    'transaction_id' => $lockedTransaction->id,
                    'ledger_account_id' => $entry['ledger_account_id'],
                    'entry_type' => $entry['entry_type'],
                    'amount' => $entry['amount'],
                    'currency' => $lockedTransaction->currency,
                    'description' => $entry['description'],
                ]);
            }

            return [
                'transaction_id' => $lockedTransaction->id,
                'total_debits' => $debitTotal,
                'total_credits' => $creditTotal,
                'entries_posted' => count($preparedEntries),
                'balanced' => true,
            ];
        });
    }
}
