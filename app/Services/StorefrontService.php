<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

/**
 * Data shared by the storefront header, home page and listing.
 */
class StorefrontService
{
    /** Products a customer can buy, with everything the product card needs. */
    public function visibleProducts(): Builder
    {
        return Product::query()
            ->where('is_active', true)
            ->where('status', 'published')
            ->with(['category', 'brand', 'primaryImage', 'images', 'activeVariants']);
    }

    /**
     * Active categories that have something to sell, each with a cover picture.
     * A category without its own picture (or sharing a placeholder with another
     * category) borrows the picture of its newest product.
     *
     * @return Collection<int, array{name_ar: string, name_en: string, slug: string, cover: ?string}>
     */
    public function categories(): Collection
    {
        return collect(Cache::remember('storefront_categories', 600, function () {
            $sharedImages = Category::whereNotNull('image')->pluck('image')->duplicates()->unique()->all();

            return Category::where('is_active', true)
                ->whereHas('products', fn ($q) => $q->where('is_active', true)->where('status', 'published'))
                ->orderBy('order')
                ->get()
                ->map(function (Category $category) use ($sharedImages) {
                    $cover = $category->image && ! in_array($category->image, $sharedImages, true)
                        ? $category->image
                        : optional($this->visibleProducts()
                            ->where('category_id', $category->id)
                            ->whereHas('primaryImage')
                            ->latest('id')
                            ->first())->primaryImage?->image_path;

                    return [
                        'name_ar' => $category->name_ar,
                        'name_en' => $category->name_en,
                        'slug' => $category->slug,
                        'cover' => $cover ?: $category->image,
                    ];
                })
                ->all();
        }))->map(fn ($category) => ['cover' => $this->imageUrl($category['cover'])] + $category);
    }

    public function imageUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        return str_starts_with($path, 'http') ? $path : asset('storage/'.$path);
    }
}
