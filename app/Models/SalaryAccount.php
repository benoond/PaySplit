<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SalaryAccount extends Model
{
    protected $fillable = [
        'user_id',
        'provider',
        'provider_reference',
        'account_name',
        'account_number',
        'bank_name',
        'bank_code',
        'currency',
        'status',
        'expected_salary_day',
    ];

    protected function casts(): array
    {
        return [
            'account_number' => 'encrypted',
            'expected_salary_day' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function salaryPayments(): HasMany
    {
        return $this->hasMany(SalaryPayment::class);
    }

    public function ledgerAccount(): HasOne
    {
        return $this->hasOne(LedgerAccount::class);
    }
}
