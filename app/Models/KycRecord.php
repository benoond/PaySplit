<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KycRecord extends Model
{
    protected $fillable = [
        'user_id',
        'country',
        'identity_type',
        'identity_reference',
        'status',
        'provider',
        'provider_reference',
        'submitted_at',
        'verified_at',
        'rejection_reason',
    ];

    protected function casts(): array
    {
        return [
            'identity_reference' => 'encrypted',
            'submitted_at' => 'datetime',
            'verified_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
