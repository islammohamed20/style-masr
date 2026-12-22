<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * Fetch live product details from SHEIN on demand.
 * Uses SHEIN's public product detail API endpoint.
 * Results are cached for 1 hour to reduce API calls.
 */
class SheinLiveService
{
    /**
     * Cache TTL in seconds (1 hour).
     */
    private const CACHE_TTL = 3600;

    /**
     * Fetch product details from SHEIN by goods_id.
     *
     * @param string $goodsId SHEIN product goods_id
     * @param string|null $country Country code (default: ar for Arabic)
     * @return array|null Product details or null on failure
     */
    public static function getProductDetails(string $goodsId, ?string $country = 'ar'): ?array
    {
        $cacheKey = "shein_live_{$goodsId}_{$country}";

        $cached = Cache::get($cacheKey);
        if ($cached) {
            return $cached;
        }

        try {
            $data = self::fetchFromSheinApi($goodsId, $country);
            if (!$data) {
                return null;
            }

            $details = self::parseProductDetails($data);
            if ($details) {
                Cache::put($cacheKey, $details, self::CACHE_TTL);
            }

            return $details;
        } catch (\Throwable $e) {
            Log::warning("SheinLiveService: Failed to fetch product {$goodsId}: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Fetch raw product data from SHEIN API via BrightData Web Unlocker.
     *
     * All SHEIN traffic is routed through BrightData (no direct scraping /
     * headless browser) to avoid blocks and keep costs predictable.
     */
    private static function fetchFromSheinApi(string $goodsId, string $country): ?array
    {
        // SHEIN H5 product detail API
        $url = "https://www.shein.com/h5/product/detail";

        $params = [
            'goods_id' => $goodsId,
            'country' => $country,
            'language' => 'ar',
            'currency' => 'SAR',
        ];
        $targetUrl = $url . '?' . http_build_query($params);

        $apiKey = config('services.brightdata.api_key');
        $zone   = config('services.brightdata.zone', 'web_unlocker1');
        $apiUrl = config('services.brightdata.api_url', 'https://api.brightdata.com/request');

        if (!$apiKey) {
            Log::warning('SheinLiveService: BrightData API key missing — cannot fetch SHEIN product');
            return null;
        }

        $response = Http::timeout(90)
            ->withHeaders([
                'Content-Type'  => 'application/json',
                'Authorization' => 'Bearer ' . $apiKey,
            ])
            ->post($apiUrl, [
                'zone'   => $zone,
                'url'    => $targetUrl,
                'format' => 'raw',
            ]);

        if (!$response->successful()) {
            Log::info("SheinLiveService: BrightData returned {$response->status()} for goods_id={$goodsId}");
            return null;
        }

        $json = $response->json();
        if (!is_array($json)) {
            return null;
        }

        return $json;
    }

    /**
     * Parse raw SHEIN API response into normalized product details.
     */
    private static function parseProductDetails(array $data): ?array
    {
        // Try multiple response shapes
        $detail = data_get($data, 'info.goods_detail')
               ?? data_get($data, 'info.goodsInfo')
               ?? data_get($data, 'goods_detail')
               ?? data_get($data, 'data.goods_detail')
               ?? data_get($data, 'data.product')
               ?? data_get($data, 'data.info.goods_detail')
               ?? data_get($data, 'result.goods')
               ?? null;

        if (!$detail || !is_array($detail)) {
            return null;
        }

        // Extract images
        $images = [];
        $mainImage = $detail['main_image']
                  ?? $detail['mainImage']
                  ?? $detail['goods_img']
                  ?? $detail['cover']
                  ?? $detail['image']
                  ?? null;

        if (!empty($detail['detail_image']) && is_array($detail['detail_image'])) {
            $images = array_values(array_filter($detail['detail_image']));
        } elseif (!empty($detail['goods_img']) && is_array($detail['goods_img'])) {
            $images = array_values(array_filter($detail['goods_img']));
        } elseif (!empty($detail['images']) && is_array($detail['images'])) {
            foreach ($detail['images'] as $img) {
                if (is_array($img)) {
                    $images[] = $img['url'] ?? $img['src'] ?? $img['image'] ?? null;
                } else {
                    $images[] = $img;
                }
            }
        }
        $images = array_values(array_filter($images));
        if ($mainImage && !in_array($mainImage, $images)) {
            array_unshift($images, $mainImage);
        }

        // Extract colors
        $colors = [];
        $colorImages = [];
        if (!empty($detail['relatedColorNew']) && is_array($detail['relatedColorNew'])) {
            foreach ($detail['relatedColorNew'] as $c) {
                if (!is_array($c)) continue;
                $colorName = $c['skc_name'] ?? $c['color_name'] ?? $c['colorName'] ?? $c['name'] ?? null;
                $colorImg = $c['colorImage'] ?? $c['image'] ?? $c['img'] ?? null;
                if ($colorName) {
                    $colors[] = $colorName;
                } elseif ($colorImg) {
                    $colors[] = 'لون ' . (count($colors) + 1);
                }
                if ($colorImg) $colorImages[] = $colorImg;
            }
        }

        // Extract sizes from multiple sources
        $sizes = [];
        if (!empty($detail['multiLevelSaleAttr']) && is_array($detail['multiLevelSaleAttr'])) {
            foreach ($detail['multiLevelSaleAttr'] as $attr) {
                if (!is_array($attr)) continue;
                $attrName = strtolower($attr['attr_name'] ?? $attr['name'] ?? '');
                if (str_contains($attrName, 'size') || str_contains($attrName, 'مقاس') || str_contains($attrName, 'قياس')) {
                    $attrValue = $attr['attr_value'] ?? $attr['value'] ?? $attr['attr_value_list'] ?? [];
                    $vals = is_array($attrValue) ? $attrValue : [$attrValue];
                    foreach ($vals as $v) {
                        $sizeName = is_array($v) ? ($v['name'] ?? $v['value'] ?? $v['attr_value_name'] ?? '') : $v;
                        if ($sizeName) $sizes[] = $sizeName;
                    }
                }
            }
        }

        if (empty($sizes) && !empty($detail['attrList']) && is_array($detail['attrList'])) {
            foreach ($detail['attrList'] as $attr) {
                if (!is_array($attr)) continue;
                $attrName = strtolower($attr['attr_name'] ?? $attr['name'] ?? '');
                if (str_contains($attrName, 'size') || str_contains($attrName, 'مقاس')) {
                    $attrValues = $attr['attr_value_list'] ?? $attr['values'] ?? $attr['attr_value'] ?? [];
                    if (is_array($attrValues)) {
                        foreach ($attrValues as $val) {
                            $sizeName = is_array($val) ? ($val['attr_value_name'] ?? $val['name'] ?? $val['value'] ?? '') : $val;
                            if ($sizeName) $sizes[] = $sizeName;
                        }
                    }
                }
            }
        }

        if (empty($sizes) && !empty($detail['skuList']) && is_array($detail['skuList'])) {
            foreach ($detail['skuList'] as $sku) {
                if (!is_array($sku)) continue;
                $sizeName = $sku['size'] ?? $sku['size_name'] ?? $sku['attr_value'] ?? null;
                if ($sizeName) $sizes[] = $sizeName;
            }
        }

        $sizes = array_values(array_unique(array_filter($sizes)));

        // Extract price
        $retailPrice = data_get($detail, 'retailPrice.amount')
                    ?? data_get($detail, 'retail_price.amount')
                    ?? null;
        $salePrice = data_get($detail, 'salePrice.amount')
                  ?? data_get($detail, 'sale_price.amount')
                  ?? data_get($detail, 'discountPrice.amount')
                  ?? null;
        $price = $salePrice ?? $retailPrice
               ?? data_get($detail, 'price.currentPrice')
               ?? data_get($detail, 'price.salePrice')
               ?? null;

        $amountWithSymbol = data_get($detail, 'retailPrice.amountWithSymbol')
                         ?? data_get($detail, 'salePrice.amountWithSymbol')
                         ?? '';
        if (str_contains($amountWithSymbol, 'SR') || str_contains($amountWithSymbol, 'SAR')) {
            $currency = 'SAR';
        } elseif (str_contains($amountWithSymbol, 'EGP')) {
            $currency = 'EGP';
        } else {
            $currency = data_get($detail, 'retailPrice.currency')
                     ?? data_get($detail, 'salePrice.currency')
                     ?? 'SAR';
        }

        // Extract description
        $description = $detail['goods_desc']
                    ?? $detail['description']
                    ?? $detail['detail']
                    ?? null;

        // Extract stock status
        $inStock = ($detail['is_on_sale'] ?? true) && ($detail['stock'] ?? 1) > 0;

        return [
            'goods_id'    => (string) ($detail['goods_id'] ?? $detail['goodsId'] ?? ''),
            'name'        => $detail['goods_name'] ?? $detail['goodsName'] ?? $detail['name'] ?? '',
            'main_image'  => $mainImage,
            'images'      => array_slice($images, 0, 10),
            'colors'      => array_values(array_unique(array_filter($colors))),
            'color_images'=> $colorImages,
            'sizes'       => $sizes,
            'price'       => $price,
            'retail_price'=> $retailPrice,
            'sale_price'  => $salePrice,
            'currency'    => $currency,
            'description' => $description,
            'in_stock'    => $inStock,
            'fetched_at'  => now()->toIso8601String(),
        ];
    }

    /**
     * Clear cached product details.
     */
    public static function clearCache(string $goodsId): void
    {
        Cache::forget("shein_live_{$goodsId}_ar");
    }
}
