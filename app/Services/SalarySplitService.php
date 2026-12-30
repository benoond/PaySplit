<?php

namespace App\Services;

use App\Models\LedgerAccount;
use App\Models\SalaryPayment;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

class SalarySplitService
{
    public function __construct(
        private SplitAllocationService $allocationService,
        private LedgerPostingService $ledgerPostingService
    ) {}

    public function execute(SalaryPayment $salaryPayment)
    {
        return DB::transaction(function () use ($salaryPayment) {

            $lockedPayment = SalaryPayment::whereKey($salaryPayment->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedPayment->status !== 'confirmed') {
                throw new InvalidArgumentException(
                    'Only confirmed salary payments can be split.'
                );
            }

            // Prevent duplicate processing.
            $existingExecution = $lockedPayment->splitExecution;

            if ($existingExecution) {
                return $existingExecution;
            }

            $user = $lockedPayment->user;

            // Find the salary ledger account.
            $salaryLedger = LedgerAccount::where(
                'salary_account_id',
                $lockedPayment->salary_account_id
            )
                ->where('user_id', $user->id)
                ->where('status', 'active')
                ->firstOrFail();

            // Create or retrieve the user's salary source account.
            $sourceLedger = LedgerAccount::firstOrCreate(
                [
                    'user_id' => $user->id,
                    'account_type' => 'external_source',
                    'currency' => $lockedPayment->currency,
                ],
                [
                    'account_name' => 'External Salary Source',
                    'status' => 'active',
                ]
            );

            // Load active rules and their destinations.
            $rules = $user->splitRules()
                ->where('status', 'active')
                ->with([
                    'wallet.ledgerAccount',
                    'beneficiary.ledgerAccount',
                ])
                ->orderBy('priority')
                ->orderBy('created_at')
                ->get();

            // Calculate allocations in kobo.
            $result = $this->allocationService->calculate(
                (int) $lockedPayment->amount,
                $rules
            );

            $allocatedCount = collect($result['items'])
                ->where('status', 'allocated')
                ->count();

            $skippedCount = collect($result['items'])
                ->where('status', 'skipped')
                ->count();

            if ($skippedCount > 0 && $allocatedCount > 0) {
                $status = 'partially_completed';
            } elseif ($allocatedCount > 0 || $skippedCount === 0) {
                $status = 'successful';
            } else {
                $status = 'failed';
            }

            // Create the split execution.
            $execution = $user->splitExecutions()->create([
                'salary_payment_id' => $lockedPayment->id,
                'execution_reference' => 'SPLIT-' . Str::uuid(),
                'execution_type' => 'automatic',
                'original_amount' => $result['original_amount'],
                'allocated_amount' => $result['allocated_amount'],
                'remaining_amount' => $result['remaining_amount'],
                'status' => $status,
                'started_at' => now(),
                'completed_at' => now(),
            ]);

            /*
             * 1. Record the incoming salary.
             *
             * Debit: External salary source
             * Credit: User salary account
             */

            $salaryTransaction = Transaction::create([
                'user_id' => $user->id,
                'split_execution_id' => $execution->id,
                'salary_payment_id' => $lockedPayment->id,
                'transaction_reference' => 'SAL-' . Str::uuid(),
                'type' => 'salary_credit',
                'amount' => $lockedPayment->amount,
                'currency' => $lockedPayment->currency,
                'status' => 'completed',
                'description' => 'Confirmed sandbox salary received',
                'provider' => 'internal-ledger',
                'provider_reference' => 'SAL-' . Str::uuid(),
                'completed_at' => now(),
            ]);

            $this->ledgerPostingService->post(
                $salaryTransaction,
                [
                    [
                        'ledger_account_id' => $sourceLedger->id,
                        'entry_type' => 'debit',
                        'amount' => (int) $lockedPayment->amount,
                        'description' => 'Salary received from external source',
                    ],
                    [
                        'ledger_account_id' => $salaryLedger->id,
                        'entry_type' => 'credit',
                        'amount' => (int) $lockedPayment->amount,
                        'description' => 'Salary credited to salary account',
                    ],
                ]
            );

            /*
             * 2. Record each allocation.
             */
            foreach ($result['items'] as $item) {

                $executionItem = $execution->items()->create([
                    'split_rule_id' => $item['split_rule_id'],
                    'priority' => $item['priority'],
                    'requested_amount' => $item['requested_amount'],
                    'available_amount' => $item['available_amount'],
                    'allocated_amount' => $item['allocated_amount'],
                    'status' => $item['status'],
                    'reason' => $item['reason'],
                ]);

                // Skipped allocations do not create transactions.
                if ($item['status'] !== 'allocated') {
                    continue;
                }

                $rule = $rules->firstWhere(
                    'id',
                    $item['split_rule_id']
                );

                if ($rule->wallet_id) {

                    $destination = $rule->wallet;

                    $destinationLedger = $destination->ledgerAccount
                        ?: $destination->ledgerAccount()->create([
                            'user_id' => $user->id,
                            'account_name' => 'Wallet - ' . $destination->name,
                            'account_type' => 'wallet',
                            'currency' => $destination->currency,
                            'status' => 'active',
                        ]);

                    $transactionType = 'wallet_allocation';
                    $description = 'Internal wallet allocation';

                } elseif ($rule->beneficiary_id) {

                    $destination = $rule->beneficiary;

                    $destinationLedger = $destination->ledgerAccount
                        ?: $destination->ledgerAccount()->create([
                            'user_id' => $user->id,
                            'account_name' => 'Beneficiary - ' . $destination->name,
                            'account_type' => 'beneficiary',
                            'currency' => $destination->currency,
                            'status' => 'active',
                        ]);

                    $transactionType = 'beneficiary_allocation';
                    $description = 'Internal beneficiary allocation - no external transfer';

                } else {
                    throw new InvalidArgumentException(
                        'Split rule has no valid destination.'
                    );
                }

                if (
                    !$destinationLedger->exists ||
                    $destinationLedger->user_id !== $user->id ||
                    $destinationLedger->status !== 'active' ||
                    $destinationLedger->currency !== $lockedPayment->currency
                ) {
                    throw new InvalidArgumentException(
                        'Invalid or inactive destination ledger account.'
                    );
                }

                // Create the allocation transaction.
                $allocationTransaction = Transaction::create([
                    'user_id' => $user->id,
                    'split_execution_id' => $execution->id,
                    'salary_payment_id' => $lockedPayment->id,
                    'transaction_reference' => 'ALLOC-' . Str::uuid(),
                    'type' => $transactionType,
                    'amount' => $item['allocated_amount'],
                    'currency' => $lockedPayment->currency,
                    'status' => 'completed',
                    'description' => $description,
                    'provider' => 'internal-ledger',
                    'provider_reference' => 'ALLOC-' . Str::uuid(),
                    'completed_at' => now(),
                ]);

                // Post matching debit and credit entries.
                $this->ledgerPostingService->post(
                    $allocationTransaction,
                    [
                        [
                            'ledger_account_id' => $salaryLedger->id,
                            'entry_type' => 'debit',
                            'amount' => $item['allocated_amount'],
                            'description' => 'Salary account allocation',
                        ],
                        [
                            'ledger_account_id' => $destinationLedger->id,
                            'entry_type' => 'credit',
                            'amount' => $item['allocated_amount'],
                            'description' => $description,
                        ],
                    ]
                );

                // Link the allocation transaction to its execution item.
                $executionItem->update([
                    'transaction_id' => $allocationTransaction->id,
                ]);
            }

            return $execution->load('items');
        });
    }
}
