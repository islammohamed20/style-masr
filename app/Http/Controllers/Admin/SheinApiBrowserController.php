<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\SheinProduct;
use App\Services\OtCommerceService;
use App\Services\SheinProductVerifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SheinApiBrowserController extends Controller
{
    // السيرفرات حسب الأولوية من APK (api-shein هو الرئيسي APP_ONLINE)
    private array $apiServers = [
        'https://api-shein.shein.com',
        'https://api-service.shein.com',
    ];

    // نسخة SHEIN من APK: 14.8.2 (Build 2765)
    private string $userAgent = 'com.zzkko/14.8.2 (Android 14; SDK 35; Google; sheinGoogleReleaseServer; 1440x2560; ar-SA; 2765)';

    private ?string $oestToken = null;
    private ?string $cookieId = null;
    private ?string $snOest = null;

    /**
     * صفحة تصفح SHEIN الرئيسية
     */
    public function index()
    {
        $sheinSession = Session::get('shein_api_session', []);
        $isLoggedIn = !empty($sheinSession['token']);
        $categories = Category::where('is_active', true)->orderBy('name_ar')->get(['id', 'name_ar']);
        return view('admin.shein.browse', compact('isLoggedIn', 'sheinSession', 'categories'));
    }

    /**
     * البحث عن منتجات في SHEIN API — يستخدم endpoint البحث الصحيح من APK
     */
    public function search(Request $request)
    {
        $request->validate([
            'keyword' => 'required|string|min:2',
            'page'    => 'nullable|integer|min:1',
        ]);

        $keyword = $request->keyword;
        $page    = $request->page ?? 1;

        // 1. endpoint الصحيح لجلب نتائج منتجات (من APK: SearchGoodsListModel)
        $results = $this->callSheinApi('/category-api/product/search/getSearchContentCarrier', [
            'keyword'      => $keyword,
            'page'         => $page,
            'limit'        => 20,
            'store_code'   => 'ar',
            'language'     => 'ar',
            'country_code' => 'SA',
            'currency'     => 'SAR',
        ]);

        // 2. fallback لو فشل — جرب endpoint أخف
        if (!$results) {
            $results = $this->callSheinApi('/product/search_feed_hot_word', [
                'keyword'      => $keyword,
                'store_code'   => 'ar',
                'language'     => 'ar',
                'country_code' => 'SA',
            ]);
        }

        return response()->json([
            'success' => !is_null($results),
            'data'    => $results,
            'keyword' => $keyword,
            'page'    => $page,
        ]);
    }

    /**
     * جلب تفاصيل منتج واحد من SHEIN API
     */
    public function fetchProduct(Request $request)
    {
        $request->validate(['goods_id' => 'required|string']);

        $goodsId = $request->goods_id;

        $staticData = $this->callSheinApi('/product/get_goods_detail_static_data_v2', [
            'goods_id'     => $goodsId,
            'store_code'   => 'ar',
            'language'     => 'ar',
            'country_code' => 'SA',
        ]);

        $realtimeData = $this->callSheinApi('/product/get_goods_detail_realtime_data', [
            'goods_id'     => $goodsId,
            'store_code'   => 'ar',
            'language'     => 'ar',
            'country_code' => 'SA',
        ]);

        return response()->json([
            'success'       => true,
            'static_data'   => $staticData,
            'realtime_data' => $realtimeData,
            'goods_id'      => $goodsId,
        ]);
    }

    /**
     * حفظ المنتج في shein_products فقط (للمراجعة لاحقاً)
     */
    public function importToShein(Request $request)
    {
        $request->validate([
            'goods_id'          => 'required|string',
            'name'              => 'nullable|string',
            'description'       => 'nullable|string',
            'price'             => 'nullable|numeric',
            'sale_price'        => 'nullable|numeric',
            'currency'          => 'nullable|string',
            'main_image_url'    => 'nullable|string',
            'image_urls'        => 'nullable|array',
            'colors_json'       => 'nullable|array',
            'sizes_json'        => 'nullable|array',
            'attributes_json'   => 'nullable|array',
            'color_images_json' => 'nullable|array',
            'shein_category'    => 'nullable|string',
        ]);

        $existing = SheinProduct::where('shein_id', $request->goods_id)->first();
        if ($existing) {
            return response()->json([
                'success'          => false,
                'message'          => 'المنتج موجود بالفعل في قائمة Syncing Shein',
                'shein_product_id' => $existing->id,
            ]);
        }

        $sheinProduct = SheinProduct::create([
            'shein_id'          => $request->goods_id,
            'shein_category'    => $request->shein_category ?? 'API Import',
            'name'              => $request->name,
            'description'       => $request->description,
            'price'             => $request->price,
            'sale_price'        => $request->sale_price,
            'currency'          => $request->currency ?? 'SAR',
            'main_image_url'    => $request->main_image_url,
            'image_urls'        => $request->image_urls ?? [],
            'url'               => 'https://www.shein.com/product/' . $request->goods_id . '.html',
            'colors_json'       => $request->colors_json ?? [],
            'sizes_json'        => $request->sizes_json ?? [],
            'attributes_json'   => $request->attributes_json ?? [],
            'color_images_json' => $request->color_images_json ?? [],
            'variants_json'     => [],
            'status'            => 'pending',
        ]);

        return response()->json([
            'success'          => true,
            'message'          => 'تم جلب المنتج إلى قائمة Syncing Shein بنجاح',
            'shein_product_id' => $sheinProduct->id,
        ]);
    }

    /**
     * ============================================================
     * استيراد مباشر من صفحة Browse إلى المنتجات الرئيسية
     * ============================================================
     */
    public function directImport(Request $request, SheinProductVerifier $verifier)
    {
        $request->validate([
            'goods_id'          => 'required|string',
            'category_id'       => 'required|exists:categories,id',
            'price'             => 'required|numeric|min:0',
            'sale_price'        => 'nullable|numeric|min:0',
            'name'              => 'nullable|string|max:500',
            'description'       => 'nullable|string',
            'main_image_url'    => 'nullable|string',
            'image_urls'        => 'nullable|array',
            'colors_json'       => 'nullable|array',
            'sizes_json'        => 'nullable|array',
            'attributes_json'   => 'nullable|array',
            'color_images_json' => 'nullable|array',
            'shein_category'    => 'nullable|string',
            'currency'          => 'nullable|string',
            'brand_name'        => 'nullable|string',
        ]);

        $verification = $verifier->verify($request->goods_id);
        if (!$verification['valid']) {
            return response()->json([
                'success' => false,
                'message' => $verification['reason'],
            ], 422);
        }

        // 1. إنشاء أو تحديث shein_products
        $sheinProduct = SheinProduct::firstOrCreate(
            ['shein_id' => $request->goods_id],
            [
                'shein_category'    => $request->shein_category ?? 'API Import',
                'name'              => $verification['name'],
                'description'       => $request->description,
                'price'             => $verification['price']['amount'],
                'sale_price'        => $request->sale_price,
                'currency'          => $verification['price']['currency'],
                'main_image_url'    => $verification['images'][0] ?? $request->main_image_url,
                'image_urls'        => $verification['images'] ?: ($request->image_urls ?? []),
                'url'               => $verification['goods_url'],
                'colors_json'       => $request->colors_json ?? [],
                'sizes_json'        => $request->sizes_json ?? [],
                'attributes_json'   => $request->attributes_json ?? [],
                'color_images_json' => $request->color_images_json ?? [],
                'variants_json'     => [],
                'brand_name'        => $request->brand_name,
                'status'            => 'pending',
            ]
        );

        // إذا كان مستورداً مسبقاً
        if ($sheinProduct->status === 'imported' && $sheinProduct->product_id) {
            return response()->json([
                'success'     => false,
                'message'     => 'المنتج مستورد مسبقاً',
                'product_id'  => $sheinProduct->product_id,
                'product_url' => route('control-style.products.show', $sheinProduct->product_id),
            ]);
        }

        // 2. معالجة البراند
        $brandId   = null;
        $brandName = $request->brand_name ?? $sheinProduct->brand_name;
        if ($brandName) {
            $brand = Brand::where('name_en', $brandName)->orWhere('name_ar', $brandName)->first();
            if (!$brand) {
                $brand = Brand::create([
                    'name_ar'     => $brandName,
                    'name_en'     => $brandName,
                    'slug'        => Str::slug($brandName) . '-' . Str::random(4),
                    'is_active'   => true,
                    'is_featured' => false,
                    'is_local'    => false,
                ]);
            }
            $brandId = $brand->id;
        }

        // 3. إنشاء المنتج الرئيسي
        $nameAr = $request->name ?? $sheinProduct->name ?? 'منتج SHEIN ' . $request->goods_id;
        $slug   = (Str::slug($nameAr) ?: 'shein-' . $request->goods_id) . '-' . Str::random(5);

        $product = Product::create([
            'name_ar'        => $nameAr,
            'name_en'        => $nameAr,
            'slug'           => $slug,
            'sku'            => 'SHEIN-' . $request->goods_id,
            'description_ar' => $request->description ?? $sheinProduct->description,
            'description_en' => $request->description ?? $sheinProduct->description,
            'category_id'    => $request->category_id,
            'brand_id'       => $brandId,
            'price'          => $request->price,
            'sale_price'     => $request->sale_price ?: null,
            'is_active'      => true,
            'status'         => 'published',
            'is_featured'    => false,
            'is_new'         => true,
            'is_bestseller'  => false,
            'stock_quantity' => 0,
            'stock_status'   => 'instock',
            'manage_stock'   => false,
        ]);

        // 4. تحميل وحفظ الصور
        $imageUrls = $sheinProduct->image_urls ?? [];
        if ($sheinProduct->main_image_url) {
            array_unshift($imageUrls, $sheinProduct->main_image_url);
        }
        $imageUrls  = array_values(array_unique(array_filter($imageUrls)));
        $primarySet = false;
        foreach (array_slice($imageUrls, 0, 8) as $index => $url) {
            try {
                $path = $this->downloadImage($url);
                if ($path) {
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image'      => $path,
                        'is_primary' => !$primarySet,
                        'order'      => $index,
                    ]);
                    $primarySet = true;
                }
            } catch (\Throwable $e) {
                \Log::warning("Image download failed: {$url}");
            }
        }

        // 5. إنشاء المتغيرات
        $variantCount = $this->createVariants($product, $sheinProduct, $request->price, $request->sale_price);

        // 6. تحديث shein_product
        $sheinProduct->update([
            'status'       => 'imported',
            'product_id'   => $product->id,
            'category_id'  => $request->category_id,
            'brand_id'     => $brandId,
            'import_notes' => 'Direct Import from Browse - Product #' . $product->id . ' with ' . $variantCount . ' variants',
        ]);

        return response()->json([
            'success'     => true,
            'message'     => 'تم استيراد المنتج بنجاح مع ' . $variantCount . ' متغير',
            'product_id'  => $product->id,
            'product_url' => route('control-style.products.show', $product->id),
        ]);
    }

    /**
     * ============================================================
     * استيراد سريع من صفحة Syncing Shein (index) عبر AJAX
     * ============================================================
     */
    public function quickImport(Request $request, SheinProduct $sheinProduct, SheinProductVerifier $verifier)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'price'       => 'required|numeric|min:0',
            'sale_price'  => 'nullable|numeric|min:0',
        ]);

        $goodsId = $sheinProduct->shein_id ?? $sheinProduct->shein_item_id ?? '';
        if ($goodsId) {
            $verification = $verifier->verify($goodsId);
            if (!$verification['valid']) {
                return response()->json([
                    'success' => false,
                    'message' => $verification['reason'],
                ], 422);
            }
        }

        if ($sheinProduct->status === 'imported' && $sheinProduct->product_id) {
            return response()->json([
                'success'     => false,
                'message'     => 'المنتج مستورد مسبقاً',
                'product_url' => route('control-style.products.show', $sheinProduct->product_id),
            ]);
        }

        // براند
        $brandId = $sheinProduct->brand_id;
        if (!$brandId && $sheinProduct->brand_name) {
            $brand = Brand::where('name_en', $sheinProduct->brand_name)
                ->orWhere('name_ar', $sheinProduct->brand_name)->first();
            if (!$brand) {
                $brand = Brand::create([
                    'name_ar'     => $sheinProduct->brand_name,
                    'name_en'     => $sheinProduct->brand_name,
                    'slug'        => Str::slug($sheinProduct->brand_name) . '-' . Str::random(4),
                    'is_active'   => true,
                    'is_featured' => false,
                    'is_local'    => false,
                ]);
            }
            $brandId = $brand->id;
            $sheinProduct->update(['brand_id' => $brandId]);
        }

        $nameAr = $sheinProduct->name ?? 'منتج SHEIN ' . $sheinProduct->shein_id;
        $slug   = (Str::slug($nameAr) ?: 'shein-' . $sheinProduct->shein_id) . '-' . Str::random(5);

        $product = Product::create([
            'name_ar'        => $nameAr,
            'name_en'        => $sheinProduct->name ?? $nameAr,
            'slug'           => $slug,
            'sku'            => 'SHEIN-' . $sheinProduct->shein_id,
            'description_ar' => $sheinProduct->description,
            'description_en' => $sheinProduct->description,
            'category_id'    => $request->category_id,
            'brand_id'       => $brandId,
            'price'          => $request->price,
            'sale_price'     => $request->sale_price ?: null,
            'is_active'      => true,
            'status'         => 'published',
            'is_featured'    => false,
            'is_new'         => true,
            'is_bestseller'  => false,
            'stock_quantity' => 0,
            'stock_status'   => 'instock',
            'manage_stock'   => false,
        ]);

        // صور
        $imageUrls = $sheinProduct->image_urls ?? [];
        if ($sheinProduct->main_image_url) {
            array_unshift($imageUrls, $sheinProduct->main_image_url);
        }
        $imageUrls  = array_values(array_unique(array_filter($imageUrls)));
        $primarySet = false;
        foreach (array_slice($imageUrls, 0, 8) as $index => $url) {
            try {
                $path = $this->downloadImage($url);
                if ($path) {
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image'      => $path,
                        'is_primary' => !$primarySet,
                        'order'      => $index,
                    ]);
                    $primarySet = true;
                }
            } catch (\Throwable $e) {}
        }

        // متغيرات
        $variantCount = $this->createVariants($product, $sheinProduct, $request->price, $request->sale_price);

        $sheinProduct->update([
            'status'       => 'imported',
            'product_id'   => $product->id,
            'category_id'  => $request->category_id,
            'import_notes' => 'Quick Import - Product #' . $product->id . ' with ' . $variantCount . ' variants',
        ]);

        return response()->json([
            'success'     => true,
            'message'     => 'تم الاستيراد بنجاح! المنتج #' . $product->id . ' (' . $variantCount . ' متغير)',
            'product_id'  => $product->id,
            'product_url' => route('control-style.products.show', $product->id),
        ]);
    }

    /**
     * إنشاء المتغيرات من الألوان والمقاسات
     */
    private function createVariants(Product $product, SheinProduct $sheinProduct, $price, $salePrice): int
    {
        $colors      = $sheinProduct->colors_json ?? [];
        $sizes       = $sheinProduct->sizes_json ?? [];
        $variantCount = 0;

        if (!empty($colors) && !empty($sizes)) {
            foreach ($colors as $color) {
                $cName = is_array($color) ? ($color['name'] ?? $color['value'] ?? '') : $color;
                $cVal  = is_array($color) ? ($color['value'] ?? $cName) : $color;
                $cImg  = is_array($color) && !empty($color['image']) ? $this->downloadImage($color['image']) : null;

                foreach ($sizes as $size) {
                    $sName = is_array($size) ? ($size['name'] ?? $size['value'] ?? '') : $size;
                    $sVal  = is_array($size) ? ($size['value'] ?? $sName) : $size;

                    ProductVariant::create([
                        'product_id'     => $product->id,
                        'sku'            => 'SHEIN-' . $sheinProduct->shein_id . '-' . strtoupper(substr($cVal, 0, 3)) . '-' . strtoupper($sVal),
                        'name_ar'        => $cName . ' / ' . $sName,
                        'name_en'        => $cName . ' / ' . $sName,
                        'price'          => $price,
                        'sale_price'     => $salePrice ?: null,
                        'stock_quantity' => 0,
                        'stock_status'   => 'instock',
                        'image'          => $cImg,
                        'attributes'     => ['color' => $cName, 'size' => $sName],
                        'is_default'     => $variantCount === 0,
                        'is_active'      => true,
                    ]);
                    $variantCount++;
                }
            }
        } elseif (!empty($colors)) {
            foreach ($colors as $i => $color) {
                $cName = is_array($color) ? ($color['name'] ?? '') : $color;
                $cVal  = is_array($color) ? ($color['value'] ?? $cName) : $color;
                $cImg  = is_array($color) && !empty($color['image']) ? $this->downloadImage($color['image']) : null;

                ProductVariant::create([
                    'product_id'     => $product->id,
                    'sku'            => 'SHEIN-' . $sheinProduct->shein_id . '-' . strtoupper(substr($cVal, 0, 3)),
                    'name_ar'        => $cName,
                    'name_en'        => $cName,
                    'price'          => $price,
                    'sale_price'     => $salePrice ?: null,
                    'stock_quantity' => 0,
                    'stock_status'   => 'instock',
                    'image'          => $cImg,
                    'attributes'     => ['color' => $cName],
                    'is_default'     => $i === 0,
                    'is_active'      => true,
                ]);
                $variantCount++;
            }
        } elseif (!empty($sizes)) {
            foreach ($sizes as $i => $size) {
                $sName = is_array($size) ? ($size['name'] ?? '') : $size;
                $sVal  = is_array($size) ? ($size['value'] ?? $sName) : $size;

                ProductVariant::create([
                    'product_id'     => $product->id,
                    'sku'            => 'SHEIN-' . $sheinProduct->shein_id . '-' . strtoupper($sVal),
                    'name_ar'        => $sName,
                    'name_en'        => $sName,
                    'price'          => $price,
                    'sale_price'     => $salePrice ?: null,
                    'stock_quantity' => 0,
                    'stock_status'   => 'instock',
                    'image'          => null,
                    'attributes'     => ['size' => $sName],
                    'is_default'     => $i === 0,
                    'is_active'      => true,
                ]);
                $variantCount++;
            }
        }

        return $variantCount;
    }

    /**
     * توليد OEST token (نفس طريقة Web Client)
     */
    private function generateOest(): string
    {
        $ts = (string) (int) (microtime(true) * 1000);
        $rnd = '';
        for ($i = 0; $i < 16; $i++) {
            $rnd .= 'abcdefghijklmnopqrstuvwxyz0123456789'[rand(0, 35)];
        }
        return base64_encode($ts . '.' . $rnd);
    }

    /**
     * تهيئة session tokens بدون الاتصال بـ shein.com
     */
    private function ensureSession(): void
    {
        if ($this->cookieId && $this->oestToken) return;
        $this->oestToken = $this->generateOest();
        $this->cookieId  = str_replace('-', '', \Illuminate\Support\Str::uuid()->toString());
    }

    /**
     * اختبار الاتصال بسيرفرات SHEIN
     */
    public function testConnection()
    {
        $results = [];

        foreach ($this->apiServers as $server) {
            $info = ['server' => $server, 'reachable' => false, 'dns' => null, 'http_code' => null, 'error' => null];

            // DNS resolution
            $host = parse_url($server, PHP_URL_HOST);
            $ip = gethostbyname($host);
            $info['dns'] = $ip !== $host ? $ip : null;

            // HTTP test via Laravel Http
            try {
                $resp = Http::timeout(10)->get($server);
                $info['reachable'] = true;
                $info['http_code'] = $resp->status();
                $info['body_preview'] = substr($resp->body(), 0, 100);
            } catch (\Exception $e) {
                $info['error'] = $e->getMessage();
            }

            // HTTP test via file_get_contents (fallback)
            if (!$info['reachable']) {
                try {
                    $ctx = stream_context_create(['http' => ['timeout' => 10, 'method' => 'GET']]);
                    $body = @file_get_contents($server, false, $ctx);
                    if ($body !== false) {
                        $info['reachable'] = true;
                        $info['http_code'] = '200 (via file_get_contents)';
                        $info['body_preview'] = substr($body, 0, 100);
                    }
                } catch (\Exception $e2) {
                    $info['fallback_error'] = $e2->getMessage();
                }
            }

            $results[] = $info;
        }

        // Also test direct HTTPS to shein.com
        try {
            $resp = Http::timeout(10)->get('https://shein.com');
            $results[] = [
                'server' => 'https://shein.com',
                'reachable' => true,
                'http_code' => $resp->status(),
                'dns' => gethostbyname('shein.com'),
                'body_preview' => substr($resp->body(), 0, 100),
            ];
        } catch (\Exception $e) {
            $results[] = [
                'server' => 'https://shein.com',
                'reachable' => false,
                'error' => $e->getMessage(),
                'dns' => gethostbyname('shein.com'),
            ];
        }

        return response()->json(['success' => true, 'results' => $results]);
    }

    /**
     * استدعاء SHEIN API — مع authentication كاملة (OEST + cookies)
     */
    private function callSheinApi(string $endpoint, array $params = []): ?array
    {
        $this->ensureSession();

        foreach ($this->apiServers as $server) {
            try {
                $cookieStr = 'cookieId=' . $this->cookieId
                    . '; __snOest=' . $this->oestToken
                    . '; sensors101_eid=' . $this->cookieId
                    . '; uuid=' . $this->cookieId;

                $response = Http::timeout(30)
                    ->withHeaders([
                        'User-Agent'       => $this->userAgent,
                        'Accept'           => 'application/json',
                        'Accept-Language'  => 'ar-SA,ar;q=0.9,en-US;q=0.8',
                        'Content-Type'     => 'application/json',
                        'X-Requested-With' => 'com.zzkko',
                        'x-oest'           => $this->oestToken,
                        'eis'              => 'o',
                        'Cookie'           => $cookieStr,
                    ])
                    ->post($server . $endpoint, $params);

                if ($response->successful()) {
                    return $response->json();
                }

                \Log::warning("SHEIN API {$server}{$endpoint} - HTTP {$response->status()}: " . substr($response->body(), 0, 200));
            } catch (\Exception $e) {
                \Log::warning("SHEIN API call failed: {$server}{$endpoint} - " . $e->getMessage());
                continue;
            }
        }

        // Fallback: try via file_get_contents (يتجاوز بعض مشاكل SSL/Laravel)
        try {
            $cookieStr = 'cookieId=' . $this->cookieId
                . '; __snOest=' . $this->oestToken
                . '; sensors101_eid=' . $this->cookieId;
            $payload = json_encode($params);
            $ctx = stream_context_create([
                'http' => [
                    'method' => 'POST',
                    'timeout' => 30,
                    'header' => "User-Agent: {$this->userAgent}\r\n"
                        . "Accept: application/json\r\n"
                        . "Content-Type: application/json\r\n"
                        . "X-Requested-With: com.zzkko\r\n"
                        . "x-oest: {$this->oestToken}\r\n"
                        . "eis: o\r\n"
                        . "Cookie: {$cookieStr}\r\n"
                        . "Content-Length: " . strlen($payload) . "\r\n",
                    'content' => $payload,
                ],
                'ssl' => ['verify_peer' => false, 'verify_peer_name' => false],
            ]);

            $body = @file_get_contents($this->apiServers[0] . $endpoint, false, $ctx);
            if ($body !== false) {
                $decoded = json_decode($body, true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    return $decoded;
                }
            }
        } catch (\Exception $e) {
            \Log::warning("SHEIN API fallback failed: " . $e->getMessage());
        }

        return null;
    }

    /**
     * جلب منتجات من SHEIN حسب رابط تصنيف عبر OTCommerce API
     * يدعم روابط مثل: https://www.shein.com/Bags-Luggage-c-3637.html
     * بدون تخزين - فقط عرض مباشر
     */
    public function categoryProducts(Request $request, OtCommerceService $otCommerce)
    {
        $request->validate([
            'shein_url' => 'required|string',
            'page'      => 'nullable|integer|min:1',
        ]);

        $sheinUrl = $request->shein_url;
        $page     = $request->page ?? 1;

        // استخراج كود التصنيف من الرابط
        $categoryCode = '';
        if (preg_match('/[\/-]c-(\d+)/', $sheinUrl, $matches)) {
            $categoryCode = $matches[1];
        }

        // استخراج كلمة بحث من الرابط
        $keyword = '';
        if (preg_match('/([^\/]+)-c-\d+\.html/', $sheinUrl, $matches)) {
            $keyword = str_replace('-', ' ', $matches[1]);
        }

        $products = [];

        // البحث عبر OTCommerce (يدعم العربية والإنجليزية)
        $searchTerms = [];
        if ($keyword) {
            $searchTerms[] = $keyword;
        }
        // كلمات بديلة للتصنيف شنط
        if (preg_match('/bags|luggage|bag/i', $keyword)) {
            $searchTerms = array_merge($searchTerms, ['حقيبة', 'شنطة', 'حقيبة يد', 'حقيبة سفر']);
        }
        // استخدام كود التصنيف إذا لم نستخرج كلمة
        if (empty($searchTerms)) {
            $searchTerms = ['حقيبة', 'شنطة'];
        }

        foreach ($searchTerms as $term) {
            if (!empty($products)) break;
            $results = $otCommerce->searchProducts($term, [
                'frameSize' => 30,
                'language'  => 'ar',
            ]);
            if ($results && !empty($results['data'])) {
                $products = $results['data'];
            }
        }

        // تحويل النتائج إلى صيغة موحدة
        $formattedProducts = [];
        foreach (array_slice($products, 0, 30) as $item) {
            $goodsId   = $item['goods_id'] ?? $item['goodsId'] ?? $item['id'] ?? '';
            $goodsName = $item['goods_name'] ?? $item['goodsName'] ?? $item['name'] ?? '';
            $goodsImg  = $item['goods_img'] ?? $item['goodsImg'] ?? $item['image'] ?? $item['img'] ?? '';
            $price     = is_array($item['retailPrice'] ?? null) ? ($item['retailPrice']['amount'] ?? 0) : ($item['retailPrice'] ?? $item['retail_price'] ?? $item['price'] ?? 0);
            $salePrice = is_array($item['salePrice'] ?? null) ? ($item['salePrice']['amount'] ?? null) : ($item['salePrice'] ?? $item['sale_price'] ?? null);
            $currency  = is_array($item['salePrice'] ?? null) ? ($item['salePrice']['currency'] ?? 'SAR') : ($item['currency'] ?? 'SAR');

            if (!$goodsId) continue;

            // تنظيف رابط الصورة
            if ($goodsImg && !str_starts_with($goodsImg, 'http')) {
                $goodsImg = 'https:' . $goodsImg;
            }

            $formattedProducts[] = [
                'goods_id'       => $goodsId,
                'goods_name'     => $goodsName,
                'goods_img'      => $goodsImg,
                'image'          => $goodsImg,
                'price'          => $price,
                'sale_price'     => $salePrice,
                'currency'       => $currency,
                'url'            => 'https://www.shein.com/product/' . $goodsId . '.html',
                'category'       => $item['cat_name'] ?? $item['category'] ?? 'شنط',
                'colors'         => $item['colorList'] ?? $item['colors'] ?? [],
                'sizes'          => $item['sizeList'] ?? $item['sizes'] ?? [],
                'attributes'     => $item['attrList'] ?? $item['attributes'] ?? [],
                'color_images'   => $item['colorImages'] ?? [],
                'description'    => $item['goods_desc'] ?? $item['description'] ?? '',
            ];
        }

        return response()->json([
            'success'      => !empty($formattedProducts),
            'data'         => $formattedProducts,
            'total'        => count($formattedProducts),
            'category_url' => $sheinUrl,
            'category_code'=> $categoryCode,
            'keyword'      => $keyword,
            'page'         => $page,
        ]);
    }

    /**
     * تحميل صورة وحفظها محلياً
     */
    private function downloadImage(string $url): ?string
    {
        if (empty($url)) return null;
        try {
            $contents = @file_get_contents($url, false, stream_context_create([
                'http' => ['timeout' => 15, 'user_agent' => $this->userAgent],
                'ssl'  => ['verify_peer' => false, 'verify_peer_name' => false],
            ]));
            if (!$contents) return null;
            $ext  = pathinfo(parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION) ?: 'jpg';
            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'])) $ext = 'jpg';
            $path = 'products/shein_' . Str::random(16) . '.' . $ext;
            Storage::disk('public')->put($path, $contents);
            return $path;
        } catch (\Throwable $e) {
            return null;
        }
    }
}
