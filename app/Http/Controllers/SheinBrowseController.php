<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Services\OtCommerceService;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class SheinBrowseController extends Controller
{
    public function __construct(protected OtCommerceService $otCommerce, protected CartService $cartService)
    {
    }

    /**
     * Display Shein products browsing page — using DB products synced by admin
     */
    public function index(Request $request)
    {
        $keyword  = $request->input('search', '');
        $perPage  = 48;

        $query = Product::where('sku', 'like', 'SHEIN-%')
            ->where('is_active', true)
            ->where('status', 'published');

        // بحث
        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('name_ar', 'like', "%{$keyword}%")
                  ->orWhere('name_en', 'like', "%{$keyword}%");
            });
        }

        // فلتر التصنيف
        if ($request->filled('category')) {
            $query->where('category_id', $request->input('category'));
        }

        // فلتر السعر (بالجنيه)
        if ($request->filled('min_price')) {
            $query->where('price', '>=', (float) $request->input('min_price'));
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', (float) $request->input('max_price'));
        }

        // الترتيب
        $sort = $request->input('sort', 'Popularity:Desc');
        match ($sort) {
            'Price:Asc'  => $query->orderBy('price', 'asc'),
            'Price:Desc' => $query->orderBy('price', 'desc'),
            default      => $query->latest('created_at'),
        };

        $dbProducts = $query->paginate($perPage)->withQueryString();

        // تحويل نماذج DB إلى الصيغة التي يتوقعها الـ View
        $products = $dbProducts->getCollection()->map(function ($p) {
            $image = $p->primaryImage ? $p->primaryImage->image_path : null;
            return [
                'goods_id'             => str_replace('SHEIN-', '', $p->sku),
                'goods_name'           => $p->name_ar ?: $p->name_en,
                'goods_img'            => $image,
                'salePrice'            => ['amount' => $p->cost,  'currency' => 'SAR'],
                'retailPrice'          => ['amount' => $p->cost,  'currency' => 'SAR'],
                'price_egp'            => $p->price,
                'comment_num'          => 0,
                'comment_rank_average' => 0,
                '_db_id'               => $p->id,
            ];
        })->all();

        // التصنيفات للفلتر — فقط التي تحتوي منتجات SHEIN
        $categories = Category::whereHas('products', function ($q) {
            $q->where('sku', 'like', 'SHEIN-%')->where('is_active', true);
        })->get(['id', 'name_ar']);

        $error = count($products) === 0 ? 'لا توجد منتجات متاحة حالياً' : null;

        // paginator للـ view
        $paginator = $dbProducts;

        return view('shein.browse', compact('products', 'categories', 'keyword', 'error', 'paginator'));
    }

    /**
     * Show single product details — from DB first, then enrich with API data
     */
    public function show(Request $request, string $itemId)
    {
        $language = 'ar';

        try {
            // جلب المنتج من قاعدة البيانات أولاً
            $dbProduct = Product::where('sku', 'SHEIN-' . $itemId)->first();

            // جلب التفاصيل الكاملة من الـ API (صور + ألوان + مقاسات)
            $product = $this->otCommerce->getItemFullInfo($itemId, $language);
            $reviews = $this->otCommerce->getItemReviews($itemId, $language, 0, 10);

            // إذا الـ API فشل لكن المنتج موجود في DB، نبني بيانات من DB
            if (!$product && $dbProduct) {
                $images = $dbProduct->images->pluck('image_path')->toArray();
                $primaryImage = $dbProduct->primaryImage ? $dbProduct->primaryImage->image_path : null;
                $product = [
                    'info' => [
                        'goods_id'    => $itemId,
                        'goods_name'  => $dbProduct->name_ar ?: $dbProduct->name_en,
                        'goods_img'   => $primaryImage,
                        'goods_imgs'  => array_map(fn($img) => ['origin_image' => $img], $images),
                        'goods_url'   => 'https://www.shein.com/product/' . $itemId . '.html',
                        'salePrice'   => ['amount' => $dbProduct->cost, 'currency' => 'SAR'],
                        'retailPrice' => ['amount' => $dbProduct->cost, 'currency' => 'SAR'],
                        'price_egp'   => $dbProduct->price,
                        'colors'      => [],
                        'stock'       => $dbProduct->stock_quantity,
                    ],
                ];
            }

            if (!$product) {
                return view('shein.product-not-found', compact('itemId'));
            }

            // إضافة السعر بالجنيه للـ product info
            if ($dbProduct && isset($product['info'])) {
                $product['info']['price_egp'] = $dbProduct->price;
            }

            return view('shein.show', compact('product', 'reviews', 'itemId', 'dbProduct'));
        } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
            throw $e;
        } catch (\Exception $e) {
            \Log::error('Shein Product Error: ' . $e->getMessage(), ['itemId' => $itemId]);
            return view('shein.product-error', compact('itemId'));
        }
    }

    /**
     * Add Shein product to main cart
     */
    public function addToCart(Request $request)
    {
        try {
            $request->validate([
                'item_id' => 'required|string',
                'name' => 'required|string',
                'price' => 'required|numeric|min:0',
                'image' => 'nullable|string',
                'quantity' => 'required|integer|min:1',
                'color' => 'nullable|string',
                'color_image' => 'nullable|string',
                'size' => 'nullable|string',
            ]);

            // Get product URL from API (with fallback)
            $url = '';
            try {
                $product = $this->otCommerce->getItemFullInfo($request->item_id, app()->getLocale() === 'ar' ? 'ar' : 'en');
                $url = $product['info']['goods_url'] ?? '';
            } catch (\Exception $e) {
                \Log::error('Failed to fetch Shein product URL: ' . $e->getMessage());
                // Continue without URL - it's optional
            }

            $result = $this->cartService->addSheinItem(
                $request->item_id,
                $request->name,
                $request->price,
                $request->image,
                $url,
                $request->quantity,
                $request->color,
                $request->color_image,
                $request->size
            );

            return response()->json([
                'success' => $result['success'],
                'message' => $result['message'],
                'cart_count' => $result['data']['cart_count'] ?? 0,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'بيانات غير صالحة: ' . implode(', ', $e->errors()),
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Shein addToCart error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء إضافة المنتج للسلة',
            ], 500);
        }
    }

    /**
     * View Shein cart
     */
    public function cart()
    {
        $cart = Session::get('shein_cart', []);
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('shein.cart', compact('cart', 'total'));
    }

    /**
     * Update cart item quantity
     */
    public function updateCart(Request $request)
    {
        $request->validate([
            'cart_key' => 'required|string',
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = Session::get('shein_cart', []);

        if (isset($cart[$request->cart_key])) {
            $cart[$request->cart_key]['quantity'] = $request->quantity;
            Session::put('shein_cart', $cart);

            $total = 0;
            foreach ($cart as $item) {
                $total += $item['price'] * $item['quantity'];
            }

            return response()->json([
                'success' => true,
                'message' => 'تم تحديث الكمية',
                'total' => number_format($total, 2),
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'المنتج غير موجود في السلة',
        ], 404);
    }

    /**
     * Remove item from cart
     */
    public function removeFromCart(Request $request)
    {
        $request->validate([
            'cart_key' => 'required|string',
        ]);

        $cart = Session::get('shein_cart', []);

        if (isset($cart[$request->cart_key])) {
            unset($cart[$request->cart_key]);
            Session::put('shein_cart', $cart);

            $total = 0;
            foreach ($cart as $item) {
                $total += $item['price'] * $item['quantity'];
            }

            return response()->json([
                'success' => true,
                'message' => 'تم حذف المنتج من السلة',
                'cart_count' => array_sum(array_column($cart, 'quantity')),
                'total' => number_format($total, 2),
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'المنتج غير موجود في السلة',
        ], 404);
    }

    /**
     * Clear all cart items
     */
    public function clearCart()
    {
        Session::forget('shein_cart');

        return response()->json([
            'success' => true,
            'message' => 'تم تفريغ السلة',
        ]);
    }

    /**
     * Submit Shein order request
     */
    public function submitOrder(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email',
            'address' => 'required|string',
            'city' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        $cart = Session::get('shein_cart', []);

        if (empty($cart)) {
            return back()->withErrors(['cart' => 'السلة فارغة']);
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        // هنا يمكنك حفظ الطلب في قاعدة البيانات أو إرساله عبر واتساب/بريد إلكتروني
        // مثال: إنشاء طلب في جدول shein_orders

        // إرسال إشعار للإدارة
        try {
            \Log::info('New Shein Order Received', [
                'customer' => $request->only(['name', 'phone', 'email', 'address', 'city']),
                'items' => $cart,
                'total' => $total,
                'notes' => $request->notes,
            ]);

            // يمكن إرسال رسالة واتساب أو بريد إلكتروني هنا
            
            Session::forget('shein_cart');

            return redirect()->route('shein.order.success')
                ->with('success', 'تم استلام طلبك بنجاح! سنتواصل معك قريباً لتأكيد الطلب.');
        } catch (\Exception $e) {
            \Log::error('Shein Order Error: ' . $e->getMessage());
            return back()->withErrors(['error' => 'حدث خطأ أثناء إرسال الطلب. يرجى المحاولة مرة أخرى.']);
        }
    }

    /**
     * Order success page
     */
    public function orderSuccess()
    {
        return view('shein.order-success');
    }

    /**
     * API endpoint for search (AJAX)
     */
    public function searchApi(Request $request)
    {
        $keyword = $request->input('q', '');
        $filters = [
            'language' => 'ar',
            'framePosition' => 0,
            'frameSize' => 20,
        ];

        $response = $this->otCommerce->searchProducts($keyword, $filters);

        return response()->json($response);
    }
}
