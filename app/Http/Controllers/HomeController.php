<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\FlashSale;
use App\Models\Product;
use App\Services\StorefrontService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /** Products per page of the home feed; "load more" asks the listing for the same size. */
    private const FEED_SIZE = 20;

    private const BUDGET = 500;

    public function index(StorefrontService $storefront)
    {
        $heroBanners = Banner::active()->where('position', 'home_hero')->orderBy('order')->get();
        $sideBanners = Banner::active()->where('position', 'home_secondary')->orderBy('order')->take(3)->get();

        // No secondary banners: the last three hero banners fill the small tiles instead.
        if ($sideBanners->isEmpty() && $heroBanners->count() > 1) {
            $slides = max(1, $heroBanners->count() - 3);
            $sideBanners = $heroBanners->slice($slides)->values();
            $heroBanners = $heroBanners->take($slides);
        }

        $flashSales = FlashSale::with('product.primaryImage')->active()->latest()->take(5)->get()
            ->filter(fn ($sale) => $sale->product)
            ->values();

        // The listing repeats this order when it gets the same seed, so "load more" never repeats a product.
        $feedSeed = random_int(1, 999999);
        $feed = $storefront->visibleProducts()->inRandomOrder($feedSeed)->paginate(self::FEED_SIZE);

        return view('home', [
            'heroBanners' => $heroBanners,
            'sideBanners' => $sideBanners,
            'categories' => $storefront->categories(),
            'panels' => $this->panels($storefront),
            'flashSales' => $flashSales,
            'feed' => $feed,
            'feedSeed' => $feedSeed,
            'wishlistProductIds' => Auth::check()
                ? Auth::user()->wishlists()->pluck('product_id')->toArray()
                : [],
        ]);
    }

    /**
     * The product rows under the categories (up to 12 products each). A row appears only when at least two real products fit it,
     * and "best sellers" only when something has actually been sold or marked as such.
     */
    private function panels(StorefrontService $storefront): Collection
    {
        $pick = fn ($query) => $query->whereHas('primaryImage')->take(12)->get();

        $bestsellers = $pick($storefront->visibleProducts()->where('sales_count', '>', 0)->orderByDesc('sales_count'));
        if ($bestsellers->count() < 2) {
            $bestsellers = $pick($storefront->visibleProducts()->where('is_bestseller', true)->inRandomOrder());
        }

        return collect([
            [
                'title' => __('messages.ui.deals_today'),
                'url' => route('products.index', ['filter' => 'sale']),
                'products' => $pick($storefront->visibleProducts()
                    ->whereNotNull('sale_price')->whereColumn('sale_price', '<', 'price')->inRandomOrder()),
            ],
            [
                'title' => __('messages.ui.bestsellers'),
                'url' => route('products.index', ['sort' => 'popular']),
                'products' => $bestsellers,
            ],
            [
                'title' => __('messages.ui.new_in'),
                'url' => route('products.index', ['filter' => 'new']),
                'products' => $pick($storefront->visibleProducts()->latest()),
            ],
            [
                'title' => __('messages.ui.under_amount', ['amount' => money(self::BUDGET)]),
                'url' => route('products.index', ['max_price' => self::BUDGET]),
                'products' => $pick($storefront->visibleProducts()->where('price', '<=', self::BUDGET)->inRandomOrder()),
            ],
        ])->filter(fn ($panel) => $panel['products']->count() >= 2)->take(3)->values();
    }
}
