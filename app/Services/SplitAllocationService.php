<?php

namespace App\Services;

use App\Models\SplitRule;
use InvalidArgumentException;

class SplitAllocationService
{
    /**
     * Calculate allocations for a salary amount.
     *
     * All monetary values are in kobo.
     */
    public function calculate(int $salaryAmount, iterable $rules): array
    {
        if ($salaryAmount <= 0) {
            throw new InvalidArgumentException(
                'Salary amount must be greater than zero.'
            );
        }

        // Process rules by priority, then creation time.
        $rules = collect($rules)
            ->where('status', 'active')
            ->sort(function ($a, $b) {
                $priorityComparison = $a->priority <=> $b->priority;

                if ($priorityComparison !== 0) {
                    return $priorityComparison;
                }

                return $a->created_at <=> $b->created_at;
            })
            ->values();

        $remainingAmount = $salaryAmount;
        $allocatedAmount = 0;
        $results = [];

        foreach ($rules as $rule) {
            $requestedAmount = 0;
            $availableAmount = $remainingAmount;
            $allocation = 0;
            $status = 'skipped';
            $reason = null;

            if ($rule->rule_type === 'percentage') {
                // Percentage is based on the original salary,
                // not the remaining salary.
                $requestedAmount = intdiv(
                    ($salaryAmount * (int) $rule->value) + 5000,
                    10000
                );

                if ($requestedAmount <= 0) {
                    $reason = 'Calculated percentage amount is zero.';
                } elseif ($requestedAmount <= $remainingAmount) {
                    $allocation = $requestedAmount;
                    $status = 'allocated';
                } else {
                    $reason = 'Insufficient remaining salary for this allocation.';
                }

            } elseif ($rule->rule_type === 'fixed') {
                $requestedAmount = (int) $rule->value;

                if ($requestedAmount <= 0) {
                    $reason = 'Fixed allocation amount must be greater than zero.';
                } elseif ($requestedAmount <= $remainingAmount) {
                    $allocation = $requestedAmount;
                    $status = 'allocated';
                } else {
                    $reason = 'Insufficient remaining salary for this allocation.';
                }

            } else {
                $reason = 'Unsupported split rule type.';
            }

            $remainingAmount -= $allocation;
            $allocatedAmount += $allocation;

            $results[] = [
                'split_rule_id' => $rule->id,
                'priority' => $rule->priority,
                'rule_type' => $rule->rule_type,
                'requested_amount' => $requestedAmount,
                'available_amount' => $availableAmount,
                'allocated_amount' => $allocation,
                'status' => $status,
                'reason' => $reason,
            ];
        }

        return [
            'original_amount' => $salaryAmount,
            'allocated_amount' => $allocatedAmount,
            'remaining_amount' => $remainingAmount,
            'items' => $results,
        ];
    }
}
