<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\SalaryPayment;
use App\Models\SplitExecutionItem;

class SplitExecution extends Model
{
    protected $fillable = [
        'user_id',
        'salary_payment_id',
        'execution_reference',
        'execution_type',
        'original_amount',
        'allocated_amount',
        'remaining_amount',
        'status',
        'failure_reason',
        'started_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'original_amount' => 'integer',
            'allocated_amount' => 'integer',
            'remaining_amount' => 'integer',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function salaryPayment(): BelongsTo
    {
        return $this->belongsTo(SalaryPayment::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(SplitExecutionItem::class, 'split_execution_id');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}
