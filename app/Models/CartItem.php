<?php

namespace App\Models;

use App\Models\Concerns\HidesSupplier;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItem extends Model
{
    use HidesSupplier;

    private array $supplierText = ['shein_name'];

    protected $fillable = [
        'cart_id', 'product_id', 'product_variant_id',
        'quantity', 'price', 'subtotal',
        'is_shein', 'shein_item_id', 'shein_name', 'shein_image', 'shein_url',
        'shein_color', 'shein_color_image', 'shein_size'
    ];

    protected $casts = [
        'quantity' => 'integer',
        'price' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class);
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
