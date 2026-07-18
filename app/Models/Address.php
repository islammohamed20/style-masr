<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Address extends Model
{
    protected $fillable = [
        'user_id', 'first_name', 'last_name', 'phone', 'alternative_phone',
        'governorate', 'city', 'area', 'street_address',
        'building_number', 'floor_number', 'apartment_number',
        'landmark', 'notes', 'type', 'is_default'
    ];

    protected $casts = [
        'is_default' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
