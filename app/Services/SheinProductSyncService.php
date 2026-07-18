<?php

namespace App\Services;

use App\Models\Category;
use App\Models\SheinProduct;
use App\Models\SheinSyncSetting;
use App\Services\SheinUrlParser;
use Illuminate\Support\Facades\Log;

class SheinProductSyncService
{
    protected OtCommerceService $otCommerce;
    protected SheinProductVerifier $verifier;
    protected SheinSyncSetting $settings;

    public function __construct(OtCommerceService $otCommerce, SheinProductVerifier $verifier)
    {
        $this->otCommerce = $otCommerce;
        $this->verifier = $verifier;
        $this->settings = SheinSyncSetting::getSettings();
    }

    /**
     * Sync products for a specific category
     */
    public function syncCategory(Category $category, int $limit = 50): array
    {
        if ($category->shein_fetch_method === 'none') {
            return [
                'success' => false,
                'message' => 'Category does not have Shein sync enabled',
                'products_count' => 0,
            ];
        }

        $products = $this->fetchFromApi($category, $limit);

        if (empty($products)) {
            $status = $this->otCommerce->getLastStatusCode();
            $errorBody = $this->otCommerce->getLastErrorMessage() ?? '';

            if ($status === 403 && str_contains(strtolower($errorBody), 'not subscribed')) {
                return [
                    'success' => false,
                    'message' => 'فشل جلب منتجات شي إن: اشتراك API غير مفعل (403 - You are not subscribed). فعل الاشتراك في RapidAPI أو حدّث مفتاح API.',
                    'products_count' => 0,
                ];
            }

            if ($status === 429) {
                return [
                    'success' => false,
                    'message' => 'فشل جلب منتجات شي إن: تم تجاوز حد الطلبات المسموح (429). حاول لاحقاً.',
                    'products_count' => 0,
                ];
            }

            if (str_contains(strtolower($errorBody), 'itemprovidertype') || str_contains(strtolower($errorBody), 'contractviolation')) {
                return [
                    'success' => false,
                    'message' => 'فشل جلب منتجات شي إن: إعدادات API الحالية غير متوافقة مع مزود SHEIN (ItemProviderType Undefined). يلزم تفعيل اشتراك/مزود SHEIN الصحيح في OTCommerce أو استخدام مفتاح RapidAPI مفعل.',
                    'products_count' => 0,
                ];
            }

            return [
                'success' => false,
                'message' => 'تعذر جلب منتجات من شي إن حالياً. تحقق من إعدادات API والاتصال.',
                'products_count' => 0,
            ];
        }

        Log::info("Fetched {count} products to sync", ['count' => count($products), 'method' => $category->shein_fetch_method]);

        $syncedCount = 0;
        $errorCount = 0;
        
        foreach ($products as $productData) {
            try {
                $goodsId = $productData['shein_item_id'] ?? '';
                if (empty($goodsId)) {
                    $errorCount++;
                    continue;
                }

                $verification = $this->verifier->verify($goodsId);
                if (!$verification['valid']) {
                    $errorCount++;
                    Log::warning('Skipped invalid SHEIN product during sync', [
                        'goods_id' => $goodsId,
                        'reason'   => $verification['reason'],
                    ]);
                    continue;
                }

                $categoryKeywords = SheinUrlParser::extractCategoryKeywords(
                    $category->shein_category_url ?? $category->shein_url ?? ''
                );
                if (!SheinUrlParser::productMatchesCategory($verification['name'], $categoryKeywords)) {
                    $errorCount++;
                    Log::warning('Skipped SHEIN product outside category', [
                        'goods_id' => $goodsId,
                        'category' => $category->name_ar,
                        'name'     => $verification['name'],
                    ]);
                    continue;
                }

                $productData['name_en'] = mb_substr($verification['name'], 0, 255);
                $productData['name_ar'] = $productData['name_en'];
                $productData['original_price'] = $verification['price']['amount'];
                $productData['original_currency'] = $verification['price']['currency'];
                $productData['price_egp'] = $this->settings->calculatePriceEgp(
                    $verification['price']['amount'],
                    $verification['price']['currency']
                );
                $productData['image'] = $verification['images'][0];
                $productData['images'] = array_slice($verification['images'], 0, 10);
                $productData['shein_url'] = $verification['goods_url'];

                $this->saveProduct($productData, $category->id);
                $syncedCount++;
            } catch (\Exception $e) {
                $errorCount++;
                Log::error("Failed to save product: " . $e->getMessage());
            }
        }

        $this->settings->update(['last_sync_at' => now()]);

        return [
            'success' => true,
            'message' => "Successfully synced {$syncedCount} products",
            'synced' => $syncedCount,
            'errors' => $errorCount,
            'products_count' => $syncedCount,
        ];
    }

    /**
     * Fetch products from OTCommerce API
     */
    protected function fetchFromApi(Category $category, int $limit): array
    {
        $products = [];

        try {
            // استخراج CategoryId بصيغة OTCommerce (مثل sh-3637)
            $categoryId = SheinUrlParser::resolveOtCommerceCategoryIds(
                $category->shein_category_url ?? $category->shein_url,
                $category->shein_category_id
            )[0] ?? null;

            $filters = [
                'language'      => 'ar',
                'framePosition' => 0,
                'frameSize'     => $limit,
            ];

            // المفتاح الصحيح للـ API هو CategoryId وليس category
            if (!empty($categoryId)) {
                $filters['CategoryId'] = $categoryId;
            }

            // استخدام اسم التصنيف كـ keyword بالإنجليزية لنتائج أفضل
            $keyword = $category->name_en ?? $category->name_ar ?? '';

            // مسح الـ cache لهذا البحث لضمان جلب بيانات جديدة
            $this->otCommerce->forceSearchRefresh($keyword, $filters);

            $result = $this->otCommerce->searchProducts($keyword, $filters);

            Log::info("Shein API search", [
                'category' => $category->name_ar,
                'categoryId' => $categoryId,
                'keyword' => $keyword,
                'has_result' => !is_null($result),
            ]);

            if (!$result && !empty($categoryId)) {
                // محاولة بدون keyword
                $this->otCommerce->forceSearchRefresh('', $filters);
                $result = $this->otCommerce->searchProducts('', $filters);
            }

            if (!$result) {
                Log::warning("API returned no results", ['category' => $category->name_ar, 'categoryId' => $categoryId]);
                return [];
            }

            $goodsList = $result['data'] ?? $result['goodsList'] ?? [];

            if (empty($goodsList)) {
                Log::warning("Empty goodsList in API response", ['keys' => array_keys($result)]);
                return [];
            }

            Log::info("Fetched products from API", ['count' => count($goodsList), 'category' => $category->name_ar]);

            foreach ($goodsList as $item) {
                try {
                    $products[] = $this->transformApiProduct($item);
                } catch (\Exception $e) {
                    Log::error("Failed to transform product: " . $e->getMessage());
                }
            }
        } catch (\Exception $e) {
            Log::error("API fetch failed: " . $e->getMessage());
        }

        return $products;
    }



    /**
     * Transform API product data — basic data only, no extra API calls
     */
    protected function transformApiProduct(array $item): array
    {
        $originalPrice = $item['salePrice']['amount'] ?? $item['retailPrice']['amount'] ?? 0;
        $currency      = $item['salePrice']['currency'] ?? $item['retailPrice']['currency'] ?? 'USD';

        $priceEgp = $this->settings->calculatePriceEgp($originalPrice, $currency);

        $goodsId  = $item['goods_id'] ?? '';
        $sheinUrl = $goodsId ? "https://www.shein.com/product/{$goodsId}.html" : '';
        $image    = $item['goods_img'] ?? '';

        // استخراج الاسم
        $name = $item['goods_name'] ?? '';

        // استخراج الألوان من بيانات البحث إذا كانت موجودة
        $colors      = [];
        $colorImages = [];
        if (!empty($item['detail']['colors']) && is_array($item['detail']['colors'])) {
            foreach ($item['detail']['colors'] as $color) {
                if (!empty($color['name'])) $colors[] = $color['name'];
                if (!empty($color['image'])) $colorImages[] = $color['image'];
            }
        }

        // جمع الصور
        $images = array_values(array_filter(array_unique(array_merge(
            $image ? [$image] : [],
            $colorImages
        ))));

        return [
            'shein_item_id'     => $goodsId,
            'name_en'           => $name,
            'name_ar'           => $name,
            'description_en'    => '',
            'description_ar'    => '',
            'image'             => $image,
            'images'            => $images,
            'original_price'    => $originalPrice,
            'original_currency' => $currency,
            'price_egp'         => $priceEgp,
            'price_usd'         => $originalPrice,
            'shein_url'         => $sheinUrl,
            'shein_color'       => !empty($colors) ? implode(', ', array_slice($colors, 0, 5)) : null,
            'shein_color_image' => $colorImages[0] ?? null,
            'is_active'         => true,
            'in_stock'          => true,
            'stock_quantity'    => 100,
            'attributes'        => $item['detail']['productDetails'] ?? [],
        ];
    }

    /**
     * Save product to database
     */
    protected function saveProduct(array $productData, int $categoryId): void
    {
        SheinProduct::updateOrCreate(
            ['shein_item_id' => $productData['shein_item_id']],
            array_merge($productData, [
                'category_id' => $categoryId,
                'last_synced_at' => now(),
            ])
        );
    }

    /**
     * Check stock status for a product
     */
    public function checkStockStatus(SheinProduct $product): array
    {
        try {
            $productInfo = $this->otCommerce->getItemFullInfo(
                $product->shein_item_id,
                app()->getLocale() === 'ar' ? 'ar' : 'en'
            );

            $inStock = ($productInfo['info']['stock'] ?? 0) > 0;
            $stockQuantity = $productInfo['info']['stock'] ?? 0;

            $product->update([
                'in_stock' => $inStock,
                'stock_quantity' => $stockQuantity,
                'last_synced_at' => now(),
            ]);

            return [
                'success' => true,
                'in_stock' => $inStock,
                'stock_quantity' => $stockQuantity,
            ];
        } catch (\Exception $e) {
            Log::error("Stock check failed: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to check stock status',
            ];
        }
    }

    /**
     * Sync all active categories
     */
    public function syncAllCategories(): array
    {
        $categories = Category::where('is_active', true)
            ->where('shein_fetch_method', '!=', 'none')
            ->get();

        $totalSynced = 0;
        $results = [];

        foreach ($categories as $category) {
            $result = $this->syncCategory($category);
            $results[$category->id] = $result;
            $totalSynced += $result['products_count'];
        }

        return [
            'success' => true,
            'total_categories' => $categories->count(),
            'total_products_synced' => $totalSynced,
            'results' => $results,
        ];
    }
}
