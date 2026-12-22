<?php

namespace App\Models;

use App\Models\Concerns\HidesSupplier;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Product extends Model
{
    use HidesSupplier, SoftDeletes;

    private array $supplierText = [
        'name_ar', 'name_en', 'description_ar', 'description_en', 'short_description_ar', 'short_description_en',
        'meta_title_ar', 'meta_title_en', 'meta_description_ar', 'meta_description_en',
    ];

    protected $fillable = [
        'name_ar', 'name_en', 'slug', 'sku',
        'description_ar', 'description_en', 'short_description_ar', 'short_description_en',
        'category_id', 'brand_id', 'price', 'sale_price', 'cost',
        'stock_quantity', 'manage_stock', 'stock_status', 'low_stock_threshold',
        'material_ar', 'material_en', 'care_instructions_ar', 'care_instructions_en',
        'size_guide', 'is_featured', 'is_new', 'new_expires_at', 'is_bestseller', 'is_active', 'status',
        'view_count', 'sales_count', 'rating', 'reviews_count',
        'meta_title_ar', 'meta_title_en', 'meta_description_ar', 'meta_description_en', 'tags',
        'shein_product_id', 'shein_goods_id', 'extra_data'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'cost' => 'decimal:2',
        'manage_stock' => 'boolean',
        'is_featured' => 'boolean',
        'is_new' => 'boolean',
        'new_expires_at' => 'date',
        'is_bestseller' => 'boolean',
        'is_active' => 'boolean',
        'rating' => 'decimal:2',
        'tags' => 'array',
        'extra_data' => 'array',
    ];

    protected $appends = ['image', 'image_url'];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('order');
    }

    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function colorImages(): HasMany
    {
        return $this->hasMany(ProductColorImage::class)->orderBy('sort_order')->orderBy('id');
    }

    public function activeVariants(): HasMany
    {
        return $this->variants()->where('is_active', true);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ProductReview::class);
    }

    public function approvedReviews(): HasMany
    {
        return $this->reviews()->where('is_approved', true);
    }

    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    public function attributes(): BelongsToMany
    {
        return $this->belongsToMany(AttributeValue::class, 'product_attributes')
            ->withPivot('price_modifier')
            ->withTimestamps();
    }

    public function sheinProduct(): BelongsTo
    {
        return $this->belongsTo(SheinProduct::class);
    }

    /** Importers name products without a usable title "shein-<id>"; the address must not say so. */
    public function setSlugAttribute(?string $slug): void
    {
        // Slugs built from a raw product name can carry the supplier's name anywhere, not only at the start
        $this->attributes['slug'] = $slug === null ? null : preg_replace(['/^shein-(sh-)?/', '/-shein(?=-|$)/'], ['sm-', ''], $slug);
    }

    /** The code customers may see: the stored SKU of imported products names the supplier. */
    public function getPublicSkuAttribute(): string
    {
        return preg_replace('/^SHEIN-/i', 'SM-', (string) $this->sku);
    }

    public function getDiscountPercentageAttribute(): ?float
    {
        if ($this->sale_price && $this->price > $this->sale_price) {
            return round((($this->price - $this->sale_price) / $this->price) * 100);
        }
        return null;
    }

    public function getFinalPriceAttribute(): float
    {
        return $this->sale_price ?? $this->price;
    }

    /**
     * Get the primary image path
     */
    public function getImageAttribute(): ?string
    {
        $primaryImage = $this->images()->where('is_primary', true)->first();
        if ($primaryImage) {
            return $primaryImage->image_path;
        }
        
        $firstImage = $this->images()->first();
        return $firstImage ? $firstImage->image_path : null;
    }

    /**
     * Get the full URL for the primary image
     */
    public function getImageUrlAttribute(): string
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }
        return asset('images/placeholder.jpg');
    }
}
