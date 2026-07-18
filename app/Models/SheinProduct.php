<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SheinProduct extends Model
{
    protected $fillable = [
        'shein_item_id',
        'name_ar',
        'name_en',
        'description_ar',
        'description_en',
        'image',
        'images',
        'original_price',
        'original_currency',
        'price_egp',
        'price_usd',
        'category_id',
        'shein_url',
        'shein_color',
        'shein_color_image',
        'is_active',
        'in_stock',
        'stock_quantity',
        'attributes',
        'last_synced_at',
    ];

    protected $casts = [
        'images' => 'array',
        'original_price' => 'decimal:2',
        'price_egp' => 'decimal:2',
        'price_usd' => 'decimal:2',
        'is_active' => 'boolean',
        'in_stock' => 'boolean',
        'attributes' => 'array',
        'last_synced_at' => 'datetime',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function product()
    {
        return $this->hasOne(Product::class, 'shein_product_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeInStock($query)
    {
        return $query->where('in_stock', true);
    }

    public function scopeByCategory($query, int $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    public function getFinalPriceEgpAttribute(): float
    {
        $settings = \App\Models\SheinSyncSetting::first();
        if (!$settings) {
            return $this->price_egp;
        }

        $rate = match($this->original_currency) {
            'USD' => $settings->usd_to_egp_rate,
            'EUR' => $settings->eur_to_egp_rate,
            'GBP' => $settings->gbp_to_egp_rate,
            default => $settings->usd_to_egp_rate,
        };

        $basePrice = $this->original_price * $rate;
        $markup = $basePrice * ($settings->markup_percentage / 100);
        
        return $basePrice + $markup;
    }
}
