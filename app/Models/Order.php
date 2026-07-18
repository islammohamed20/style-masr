<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'order_number', 'user_id', 'coupon_id',
        'first_name', 'last_name', 'phone', 'governorate', 'city', 'area',
        'street_address', 'building_number', 'floor_number', 'apartment_number', 'landmark',
        'subtotal', 'discount', 'discount_code', 'shipping_cost', 'tax', 'total',
        'status', 'payment_method', 'payment_status',
        'customer_notes', 'admin_notes',
        'confirmed_at', 'shipped_at', 'delivered_at', 'cancelled_at'
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'discount' => 'decimal:2',
        'shipping_cost' => 'decimal:2',
        'tax' => 'decimal:2',
        'total' => 'decimal:2',
        'confirmed_at' => 'datetime',
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function coupon(): BelongsTo
    {
        return $this->belongsTo(Coupon::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ProductReview::class);
    }

    public function couponUsages(): HasMany
    {
        return $this->hasMany(CouponUsage::class);
    }

    public function getFirstNameAttribute(): ?string
    {
        return $this->attributes['shipping_first_name'] ?? null;
    }

    public function setFirstNameAttribute($value): void
    {
        $this->attributes['shipping_first_name'] = $value;
    }

    public function getLastNameAttribute(): ?string
    {
        return $this->attributes['shipping_last_name'] ?? null;
    }

    public function setLastNameAttribute($value): void
    {
        $this->attributes['shipping_last_name'] = $value;
    }

    public function getPhoneAttribute(): ?string
    {
        return $this->attributes['shipping_phone'] ?? null;
    }

    public function setPhoneAttribute($value): void
    {
        $this->attributes['shipping_phone'] = $value;
    }

    public function getGovernorateAttribute(): ?string
    {
        return $this->attributes['shipping_governorate'] ?? null;
    }

    public function setGovernorateAttribute($value): void
    {
        $this->attributes['shipping_governorate'] = $value;
    }

    public function getCityAttribute(): ?string
    {
        return $this->attributes['shipping_city'] ?? null;
    }

    public function setCityAttribute($value): void
    {
        $this->attributes['shipping_city'] = $value;
    }

    public function getAreaAttribute(): ?string
    {
        return $this->attributes['shipping_area'] ?? null;
    }

    public function setAreaAttribute($value): void
    {
        $this->attributes['shipping_area'] = $value;
    }

    public function getStreetAddressAttribute(): ?string
    {
        return $this->attributes['shipping_street_address'] ?? null;
    }

    public function setStreetAddressAttribute($value): void
    {
        $this->attributes['shipping_street_address'] = $value;
    }

    public function getBuildingNumberAttribute(): ?string
    {
        return $this->attributes['shipping_building'] ?? null;
    }

    public function setBuildingNumberAttribute($value): void
    {
        $this->attributes['shipping_building'] = $value;
    }

    public function getFloorNumberAttribute(): ?string
    {
        return $this->attributes['shipping_floor'] ?? null;
    }

    public function setFloorNumberAttribute($value): void
    {
        $this->attributes['shipping_floor'] = $value;
    }

    public function getApartmentNumberAttribute(): ?string
    {
        return $this->attributes['shipping_apartment'] ?? null;
    }

    public function setApartmentNumberAttribute($value): void
    {
        $this->attributes['shipping_apartment'] = $value;
    }

    public function getLandmarkAttribute(): ?string
    {
        return $this->attributes['shipping_landmark'] ?? null;
    }

    public function setLandmarkAttribute($value): void
    {
        $this->attributes['shipping_landmark'] = $value;
    }
}
