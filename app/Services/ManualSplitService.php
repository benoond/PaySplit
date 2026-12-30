<?php

namespace App\Services;

use App\Models\LedgerAccount;
use App\Models\SalaryAccount;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

class ManualSplitService
{
    public function __construct(
        private SplitAllocationService $allocationService,
        private LedgerPostingService $ledgerPostingService
    ) {}

    /**
     * Calculate the available salary balance and preview allocations.
     */
    public function preview($user): array
    {
        $salaryAccount = $user->salaryAccount;

        if (!$salaryAccount || $salaryAccount->status !== 'active') {
            throw new InvalidArgumentException(
                'You must have an active salary account.'
            );
        }

        $salaryLedger = LedgerAccount::where(
            'salary_account_id',
            $salaryAccount->id
        )
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->firstOrFail();

        $balance = $this->getBalance($salaryLedger);

        if ($balance <= 0) {
            throw new InvalidArgumentException(
                'There is no available salary balance to split.'
            );
        }

        $rules = $user->splitRules()
            ->where('status', 'active')
            ->with([
                'wallet.ledgerAccount',
                'beneficiary.ledgerAccount',
            ])
            ->orderBy('priority')
            ->orderBy('created_at')
            ->get();

        if ($rules->isEmpty()) {
            throw new InvalidArgumentException(
                'You have no active split rules.'
            );
        }

        $result = $this->allocationService->calculate(
            $balance,
            $rules
        );

        return [
            'salary_balance' => $balance,
            'allocation' => $result,
        ];
    }

    /**
     * Execute allocations using only the current available balance.
     */
    public function execute($user)
    {
        return DB::transaction(function () use ($user) {

            $salaryAccount = SalaryAccount::where('user_id', $user->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($salaryAccount->status !== 'active') {
                throw new InvalidArgumentException(
                    'Your salary account is not active.'
                );
            }

            $salaryLedger = LedgerAccount::where(
                'salary_account_id',
                $salaryAccount->id
            )
                ->where('user_id', $user->id)
                ->where('status', 'active')
                ->lockForUpdate()
                ->firstOrFail();

            $balance = $this->getBalance($salaryLedger);

            if ($balance <= 0) {
                throw new InvalidArgumentException(
                    'There is no available salary balance to split.'
                );
            }

            $rules = $user->splitRules()
                ->where('status', 'active')
                ->with([
                    'wallet.ledgerAccount',
                    'beneficiary.ledgerAccount',
                ])
                ->orderBy('priority')
                ->orderBy('created_at')
                ->get();

            if ($rules->isEmpty()) {
                throw new InvalidArgumentException(
                    'You have no active split rules.'
                );
            }

            $result = $this->allocationService->calculate(
                $balance,
                $rules
            );

            $allocatedCount = collect($result['items'])
                ->where('status', 'allocated')
                ->count();

            $skippedCount = collect($result['items'])
                ->where('status', 'skipped')
                ->count();

            if ($allocatedCount === 0) {
                throw new InvalidArgumentException(
                    'No allocations could be made from the available balance.'
                );
            }

            $status = $skippedCount > 0
                ? 'partially_completed'
                : 'successful';

            $execution = $user->splitExecutions()->create([
                'salary_payment_id' => null,
                'execution_reference' => 'MANUAL-' . Str::uuid(),
                'execution_type' => 'manual',
                'original_amount' => $result['original_amount'],
                'allocated_amount' => $result['allocated_amount'],
                'remaining_amount' => $result['remaining_amount'],
                'status' => $status,
                'started_at' => now(),
                'completed_at' => now(),
            ]);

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

                    $type = 'wallet_allocation';
                    $description = 'Manual wallet allocation';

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

                    $type = 'beneficiary_allocation';
                    $description = 'Manual beneficiary allocation - internal simulation';

                } else {
                    throw new InvalidArgumentException(
                        'The split rule has no valid destination.'
                    );
                }

                if (
                    !$destinationLedger->exists ||
                    $destinationLedger->user_id !== $user->id ||
                    $destinationLedger->status !== 'active' ||
                    $destinationLedger->currency !== $salaryAccount->currency
                ) {
                    throw new InvalidArgumentException(
                        'The destination ledger account is invalid.'
                    );
                }

                $allocationTransaction = Transaction::create([
                    'user_id' => $user->id,
                    'split_execution_id' => $execution->id,
                    'salary_payment_id' => null,
                    'transaction_reference' => 'ALLOC-' . Str::uuid(),
                    'type' => $type,
                    'amount' => $item['allocated_amount'],
                    'currency' => $salaryAccount->currency,
                    'status' => 'completed',
                    'description' => $description,
                    'provider' => 'internal-ledger',
                    'provider_reference' => 'ALLOC-' . Str::uuid(),
                    'completed_at' => now(),
                ]);

                $this->ledgerPostingService->post(
                    $allocationTransaction,
                    [
                        [
                            'ledger_account_id' => $salaryLedger->id,
                            'entry_type' => 'debit',
                            'amount' => (int) $item['allocated_amount'],
                            'description' => 'Manual salary account allocation',
                        ],
                        [
                            'ledger_account_id' => $destinationLedger->id,
                            'entry_type' => 'credit',
                            'amount' => (int) $item['allocated_amount'],
                            'description' => $description,
                        ],
                    ]
                );

                $executionItem->update([
                    'transaction_id' => $allocationTransaction->id,
                ]);
            }

            return $execution->load('items');
        });
    }

    /**
     * Calculate ledger balance in kobo.
     */
    private function getBalance(LedgerAccount $account): int
    {
        $credits = (int) $account->entries()
            ->where('entry_type', 'credit')
            ->sum('amount');

        $debits = (int) $account->entries()
            ->where('entry_type', 'debit')
            ->sum('amount');

        return $credits - $debits;
    }
}
