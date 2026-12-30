<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaction extends Model
{
    protected $fillable = [
        'user_id',
        'split_execution_id',
        'salary_payment_id',
        'transaction_reference',
        'type',
        'amount',
        'currency',
        'status',
        'description',
        'provider',
        'provider_reference',
        'related_transaction_id',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'completed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function splitExecution(): BelongsTo
    {
        return $this->belongsTo(SplitExecution::class);
    }

    public function salaryPayment(): BelongsTo
    {
        return $this->belongsTo(SalaryPayment::class);
    }

    public function relatedTransaction(): BelongsTo
    {
        return $this->belongsTo(
            Transaction::class,
            'related_transaction_id'
        );
    }

    public function ledgerEntries(): HasMany
    {
        return $this->hasMany(LedgerEntry::class);
    }
    
}
