<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class SalaryPayment extends Model
{
    protected $fillable = [
        'user_id',
        'salary_account_id',
        'provider',
        'provider_reference',
        'amount',
        'currency',
        'status',
        'received_at',
        'confirmed_at',
        'payment_description',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'received_at' => 'datetime',
            'confirmed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function salaryAccount(): BelongsTo
    {
        return $this->belongsTo(SalaryAccount::class);
    }

    public function splitExecution(): HasOne
    {
        return $this->hasOne(SplitExecution::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}
