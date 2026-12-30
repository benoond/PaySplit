<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SplitRule extends Model
{
    protected $fillable = [
        'user_id',
        'wallet_id',
        'beneficiary_id',
        'name',
        'rule_type',
        'value',
        'priority',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'integer',
            'priority' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function wallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class);
    }

    public function beneficiary(): BelongsTo
    {
        return $this->belongsTo(Beneficiary::class);
    }

    public function executionItems(): HasMany
    {
        return $this->hasMany(SplitExecutionItem::class);
    }
    public function splitExecutionItems(): HasMany
    {
        return $this->hasMany(SplitExecutionItem::class, 'split_rule_id');
    }
}
