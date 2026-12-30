<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SplitExecutionItem extends Model
{
    protected $fillable = [
        'split_execution_id',
        'split_rule_id',
        'transaction_id',
        'priority',
        'requested_amount',
        'available_amount',
        'allocated_amount',
        'status',
        'reason',
    ];

    protected function casts(): array
    {
        return [
            'priority' => 'integer',
            'requested_amount' => 'integer',
            'available_amount' => 'integer',
            'allocated_amount' => 'integer',
        ];
    }

    public function splitExecution(): BelongsTo
    {
        return $this->belongsTo(SplitExecution::class);
    }

    public function splitRule(): BelongsTo
    {
        return $this->belongsTo(SplitRule::class);
    }

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }
}
