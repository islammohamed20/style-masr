<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SheinSyncSetting extends Model
{
    protected $fillable = [
        'sar_to_egp_rate',
        'markup_percentage',
        'default_stock',
        'auto_sync',
        'sync_interval_hours',
        'last_sync_at',
    ];

    protected $casts = [
        'sar_to_egp_rate' => 'decimal:4',
        'markup_percentage' => 'decimal:2',
        'default_stock' => 'integer',
        'auto_sync' => 'boolean',
        'last_sync_at' => 'datetime',
    ];

    public static function getSettings(): self
    {
        return self::firstOrCreate([], [
            'sar_to_egp_rate' => 13.0000,
            'markup_percentage' => 20.00,
            'default_stock' => 100,
            'auto_sync' => false,
            'sync_interval_hours' => 24,
        ]);
    }

    public function calculatePriceEgp(float $originalPrice, string $currency = 'SAR'): float
    {
        $rate = $this->sar_to_egp_rate ?? 13.0;

        $basePrice = $originalPrice * $rate;
        $markup = $basePrice * ($this->markup_percentage / 100);
        
        return $basePrice + $markup;
    }
}
