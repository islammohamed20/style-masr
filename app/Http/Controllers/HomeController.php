<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\FlashSale;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $heroBanners = Banner::active()
            ->where('position', 'home_hero')
            ->orderBy('order')
            ->get();

        $promoBanners = Banner::active()
            ->where('position', 'home_secondary')
            ->orderBy('order')
            ->take(3)
            ->get();

        $featuredCategories = Category::where('is_active', true)
            ->where('is_featured', true)
            ->withCount('products')
            ->orderBy('order')
            ->take(8)
            ->get();

        $flashSales = FlashSale::with('product.primaryImage')
            ->active()
            ->latest()
            ->take(10)
            ->get();

        $localBrands = Brand::where('is_local', true)
            ->where('is_active', true)
            ->orderBy('order')
            ->get();

        // Get categories marked for homepage with their product counts
        $newArrivalsCats = Category::where('is_active', true)
            ->where('show_in_homepage', true)
            ->whereIn('homepage_section', ['new_arrivals', 'both'])
            ->get(['id', 'homepage_product_count']);
        
        $trendingCats = Category::where('is_active', true)
            ->where('show_in_homepage', true)
            ->whereIn('homepage_section', ['trending', 'both'])
            ->get(['id', 'homepage_product_count']);

        // Build new arrivals: random products from each category marked for new_arrivals
        $newArrivals = collect();
        foreach ($newArrivalsCats as $cat) {
            $count = $cat->homepage_product_count ?: 8;
            $products = Product::where('is_active', true)
                ->where('status', 'published')
                ->where('category_id', $cat->id)
                ->with(['category', 'brand', 'primaryImage', 'activeVariants'])
                ->inRandomOrder()
                ->take($count)
                ->get();
            $newArrivals = $newArrivals->concat($products);
        }
        // Also include products marked as is_new
        $newCount = max(0, 12 - $newArrivals->count());
        if ($newCount > 0) {
            $extraNew = Product::where('is_active', true)
                ->where('status', 'published')
                ->where('is_new', true)
                ->where(function ($q) {
                    $q->whereNull('new_expires_at')
                      ->orWhereDate('new_expires_at', '>=', now()->toDateString());
                })
                ->whereNotIn('id', $newArrivals->pluck('id'))
                ->with(['category', 'brand', 'primaryImage', 'activeVariants'])
                ->inRandomOrder()
                ->take($newCount)
                ->get();
            $newArrivals = $newArrivals->concat($extraNew);
        }
        $newArrivals = $newArrivals->take(20);

        // Build bestsellers: random products from each category marked for trending
        $bestsellers = collect();
        foreach ($trendingCats as $cat) {
            $count = $cat->homepage_product_count ?: 8;
            $products = Product::where('is_active', true)
                ->where('status', 'published')
                ->where('category_id', $cat->id)
                ->with(['category', 'brand', 'primaryImage', 'activeVariants'])
                ->inRandomOrder()
                ->take($count)
                ->get();
            $bestsellers = $bestsellers->concat($products);
        }
        // Also include products marked as is_bestseller
        $bsCount = max(0, 12 - $bestsellers->count());
        if ($bsCount > 0) {
            $extraBs = Product::where('is_active', true)
                ->where('status', 'published')
                ->where('is_bestseller', true)
                ->whereNotIn('id', $bestsellers->pluck('id'))
                ->with(['category', 'brand', 'primaryImage', 'activeVariants'])
                ->inRandomOrder()
                ->take($bsCount)
                ->get();
            $bestsellers = $bestsellers->concat($extraBs);
        }
        $bestsellers = $bestsellers->take(20);

        $featured = Product::where('is_active', true)
            ->where('status', 'published')
            ->where('is_featured', true)
            ->with(['category', 'brand', 'primaryImage', 'activeVariants'])
            ->inRandomOrder()
            ->take(8)
            ->get();

        return view('home', compact(
            'heroBanners',
            'promoBanners',
            'featuredCategories',
            'flashSales',
            'localBrands',
            'newArrivals',
            'bestsellers',
            'featured'
        ));
    }
}
