<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Passkey extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'credential_id',
        'public_key',
        'attestation_type',
        'trust_path',
        'aaguid',
        'user_handle',
        'counter',
        'last_used_at',
    ];

    protected $casts = [
        'public_key' => 'encrypted',
        'trust_path' => 'encrypted',
        'last_used_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
