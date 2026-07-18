<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = [
        'title_ar', 'title_en', 'slug', 'content_ar', 'content_en',
        'type', 'is_active', 'meta_title_ar', 'meta_title_en',
        'meta_description_ar', 'meta_description_en', 'order'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByType($query, string $type)
    {
        return $query->where('type', $type);
    }
}
