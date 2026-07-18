<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Models\SheinProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        // Check if user wants to view Shein products
        if ($request->has('source') && $request->source === 'shein') {
            return $this->sheinProducts($request);
        }

        $query = Product::query()
            ->where('is_active', true)
            ->where('status', 'published')
            ->with(['category', 'brand', 'primaryImage', 'activeVariants']);

        // Filter by category
        if ($request->has('category')) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        // Filter by brand
        if ($request->has('brand')) {
            $query->whereHas('brand', function($q) use ($request) {
                $q->where('slug', $request->brand);
            });
        }

        // Price range filter
        if ($request->has('min_price') && is_numeric($request->min_price)) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->has('max_price') && is_numeric($request->max_price)) {
            $query->where('price', '<=', $request->max_price);
        }

        // Sorting
        $sortBy = $request->get('sort', 'random');
        switch ($sortBy) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'popular':
                $query->orderBy('sales_count', 'desc');
                break;
            case 'rating':
                $query->orderBy('rating', 'desc');
                break;
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
            case 'random':
            default:
                // RAND() changes order on every query → different order each visit/click
                $query->inRandomOrder();
        }

        $products = $query->paginate(24);

        // Get filter options
        $categories = Category::where('is_active', true)->orderBy('name_ar')->get();
        $brands = Brand::where('is_active', true)->orderBy('name_ar')->get();
        $attributes = Attribute::where('is_filterable', true)
            ->with('activeValues')
            ->orderBy('order')
            ->get();

        return view('products.index', compact('products', 'categories', 'brands', 'attributes'));
    }

    public function show($slug)
    {
        $product = Product::where('slug', $slug)
            ->where('is_active', true)
            ->where('status', 'published')
            ->with([
                'category',
                'brand',
                'images',
                'variants.product',
                'colorImages',
                'approvedReviews.user',
            ])
            ->firstOrFail();

        // Increment view count
        $product->increment('view_count');

        // Get related products
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->where('status', 'published')
            ->with(['primaryImage', 'activeVariants'])
            ->take(8)
            ->get();

        // Build variants map for Alpine.js dynamic pricing
        $variantsMap = $product->variants->mapWithKeys(function ($v) {
            return [$v->id => [
                'price'        => (float) $v->price,
                'sale_price'   => $v->sale_price ? (float) $v->sale_price : null,
                'stock'        => $v->stock_quantity ?? 0,
                'stock_status' => $v->stock_status ?? 'instock',
                'image'        => $v->image ? asset('storage/' . $v->image) : null,
            ]];
        });

        $allVariantValueIds = $product->variants
            ->flatMap(fn ($v) => array_values((array) ($v->attributes ?? [])))
            ->filter()
            ->unique()
            ->values();

        $valueToAttribute = AttributeValue::query()
            ->whereIn('id', $allVariantValueIds)
            ->pluck('attribute_id', 'id');

        $normalizeVariantAttributes = function (array $rawAttrs) use ($valueToAttribute): array {
            $normalized = [];
            foreach ($rawAttrs as $key => $valueId) {
                $attrId = is_numeric($key) ? ($valueToAttribute[$valueId] ?? null) : $key;
                if ($attrId && $valueId) {
                    $normalized[$attrId] = $valueId;
                }
            }
            return $normalized;
        };

        // Build attribute groups from variants for frontend selectors
        $productAttrGroups = [];
        $allAttributes = \App\Models\Attribute::with(['values' => function ($q) { $q->orderBy('order'); }])
            ->where('is_visible', true)
            ->get()
            ->keyBy('id');

        foreach ($product->variants as $variant) {
            $vAttrs = $normalizeVariantAttributes((array) ($variant->attributes ?? []));
            foreach ($vAttrs as $attrId => $valueId) {
                if (!isset($allAttributes[$attrId])) continue;
                $attr = $allAttributes[$attrId];
                $val = $attr->values->firstWhere('id', $valueId);
                if (!$val) continue;

                if (!isset($productAttrGroups[$attrId])) {
                    $productAttrGroups[$attrId] = [
                        'id'     => $attrId,
                        'name_ar' => $attr->name_ar,
                        'name_en' => $attr->name_en,
                        'type'   => $attr->type,
                        'values' => [],
                    ];
                }
                if (!isset($productAttrGroups[$attrId]['values'][$valueId])) {
                    $productAttrGroups[$attrId]['values'][$valueId] = [
                        'value_ar'   => $val->value_ar,
                        'value_en'   => $val->value_en,
                        'color_code' => $val->color_code,
                    ];
                }
            }
        }

        // Map variant_id => its attributes JSON for JS matching
        $variantAttrMap = $product->variants->mapWithKeys(fn($v) => [$v->id => $normalizeVariantAttributes((array) ($v->attributes ?? []))]);

        // Map color_value_id => ordered gallery images for that color
        $colorImagesMap = $product->colorImages
            ->groupBy('color_value_id')
            ->map(function ($items) {
                return $items->map(function ($img) {
                    $url = asset('storage/' . $img->image_path);
                    return [
                        'url' => $url,
                        'thumb' => $url,
                        'alt' => 'Color variant image',
                    ];
                })->values();
            });


        // Check if product is in the authenticated user's wishlist
        $inWishlist = false;
        if (Auth::check()) {
            $inWishlist = $product->wishlists()->where('user_id', Auth::id())->exists();
        }

        return view('products.show', compact('product', 'relatedProducts', 'variantsMap', 'inWishlist', 'productAttrGroups', 'variantAttrMap', 'colorImagesMap'));
    }

    /**
     * Display Shein products
     */
    protected function sheinProducts(Request $request)
    {
        $query = SheinProduct::query()
            ->where('is_active', true)
            ->with('category');

        // Filter by category
        if ($request->has('category')) {
            $query->where('category_id', $request->category);
        }

        // Filter by stock
        if ($request->has('stock') && $request->stock === 'in_stock') {
            $query->where('in_stock', true);
        }

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name_ar', 'like', "%{$search}%")
                    ->orWhere('name_en', 'like', "%{$search}%");
            });
        }

        // Sorting
        $sortBy = $request->get('sort', 'random');
        switch ($sortBy) {
            case 'price_low':
                $query->orderBy('price_egp', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price_egp', 'desc');
                break;
            case 'newest':
                $query->latest();
                break;
            case 'random':
            default:
                $query->inRandomOrder();
        }

        $products = $query->paginate(24)->withQueryString();
        $categories = Category::where('is_active', true)
            ->where('shein_fetch_method', '!=', 'none')
            ->orderBy('name_ar')
            ->get(['id', 'name_ar', 'name_en']);

        return view('products.shein', compact('products', 'categories'));
    }
}
