<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Beneficiary extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'bank_name',
        'bank_code',
        'account_number',
        'account_name',
        'provider',
        'provider_reference',
        'currency',
        'status',
        'narration',
    ];

    protected function casts(): array
    {
        return [
            'account_number' => 'encrypted',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function splitRule(): HasOne
    {
        return $this->hasOne(SplitRule::class);
    }

    public function ledgerAccount(): HasOne
    {
        return $this->hasOne(LedgerAccount::class);
    }
}
