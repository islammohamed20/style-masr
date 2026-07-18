<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Category extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name_ar', 'name_en', 'slug', 'description_ar', 'description_en',
        'parent_id', 'image', 'order', 'is_active', 'is_featured',
        'meta_title_ar', 'meta_title_en', 'meta_description_ar', 'meta_description_en',
        'shein_fetch_method', 'shein_url', 'shein_category_id', 'shein_fetch_limit',
        'shein_category_url', 'shein_max_products', 'shein_default_stock', 'show_in_homepage', 'homepage_section',
        'traffic_auto_import', 'traffic_keywords', 'traffic_max_products', 'traffic_default_stock',
        'homepage_product_count'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'show_in_homepage' => 'boolean',
        'shein_max_products' => 'integer',
        'shein_default_stock' => 'integer',
        'traffic_auto_import' => 'boolean',
        'traffic_max_products' => 'integer',
        'traffic_default_stock' => 'integer',
        'homepage_product_count' => 'integer',
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function activeProducts(): HasMany
    {
        return $this->products()->where('is_active', true)->where('status', 'published');
    }

    public function sheinProducts(): HasMany
    {
        return $this->hasMany(SheinProduct::class);
    }
}
