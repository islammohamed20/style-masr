<?php

namespace App\Models;

use App\Models\Concerns\HidesSupplier;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    use HidesSupplier;

    private array $supplierText = ['product_name'];

    protected $fillable = [
        'order_id', 'product_id', 'product_variant_id',
        'product_name', 'product_sku', 'variant_details',
        'quantity', 'price', 'subtotal', 'shein_url',
    ];

    protected $casts = [
        'variant_details' => 'array',
        'quantity' => 'integer',
        'price' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    /**
     * The ordered size/colour as text. variant_details stores attribute value ids
     * (or, for some items, plain text), so ids are looked up.
     */
    public function getVariantLabelAttribute(): string
    {
        $details = array_filter((array) $this->variant_details, 'is_scalar');
        $values = AttributeValue::whereIn('id', array_filter($details, 'is_numeric'))->get()->keyBy('id');

        return collect($details)
            ->map(fn ($detail) => isset($values[$detail]) ? localized($values[$detail], 'value') : (is_numeric($detail) ? null : $detail))
            ->filter()
            ->implode(' / ');
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }
}
