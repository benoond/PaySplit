<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Wallet extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'category',
        'target_amount',
        'currency',
        'description',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'target_amount' => 'integer',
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
