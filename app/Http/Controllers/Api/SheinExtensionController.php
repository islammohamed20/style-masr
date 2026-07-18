<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SheinProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SheinExtensionController extends Controller
{
    public function pushProducts(Request $request)
    {
        $request->validate([
            'products' => 'required|array',
            'products.*.shein_id' => 'required|string',
            'products.*.shein_category' => 'required|string',
            'products.*.brand_name' => 'nullable|string',
            'products.*.name' => 'nullable|string',
            'products.*.description' => 'nullable|string',
            'products.*.price' => 'nullable|numeric',
            'products.*.sale_price' => 'nullable|numeric',
            'products.*.currency' => 'nullable|string|max:10',
            'products.*.main_image_url' => 'nullable|string',
            'products.*.image_urls' => 'nullable',
            'products.*.url' => 'nullable|string',
            'products.*.variants_json' => 'nullable',
            'products.*.attributes_json' => 'nullable',
            'products.*.colors_json' => 'nullable',
            'products.*.sizes_json' => 'nullable',
            'products.*.color_images_json' => 'nullable',
            'products.*.seller_name' => 'nullable|string',
            'products.*.seller_store_url' => 'nullable|string',
            'products.*.seller_rating' => 'nullable|string',
            'products.*.seller_followers' => 'nullable|string',
            'products.*.seller_response_rate' => 'nullable|string',
            'products.*.seller_ship_on_time' => 'nullable|string',
            'products.*.seller_location' => 'nullable|string',
            'products.*.seller_type' => 'nullable|string',
            'products.*.seller_phone' => 'nullable|string',
        ]);

        $decodeIfJsonString = function ($value) {
            if (!is_string($value)) return $value;
            $trimmed = trim($value);
            if ($trimmed === '') return $value;
            if ($trimmed[0] !== '{' && $trimmed[0] !== '[') return $value;
            $decoded = json_decode($trimmed, true);
            return json_last_error() === JSON_ERROR_NONE ? $decoded : $value;
        };

        $toArray = function ($value) use ($decodeIfJsonString) {
            $value = $decodeIfJsonString($value);
            return is_array($value) ? $value : [];
        };

        $toObject = function ($value) use ($decodeIfJsonString) {
            $value = $decodeIfJsonString($value);
            if (is_array($value)) return $value;
            if (is_object($value)) return (array)$value;
            return [];
        };

        $normalizeColorImages = function ($colorImagesJson) {
            $normalized = [];
            if (!is_array($colorImagesJson)) return $normalized;
            foreach ($colorImagesJson as $key => $ci) {
                if (!is_array($ci)) continue;
                $name = is_string($key) && trim($key) !== '' ? trim($key) : ($ci['color'] ?? $ci['name'] ?? '');
                if ($name === '') continue;
                $all = [];
                if (!empty($ci['all_images']) && is_array($ci['all_images'])) {
                    $all = array_values(array_filter($ci['all_images']));
                }
                $main = $ci['main_image'] ?? ($ci['image'] ?? ($ci['url'] ?? ($all[0] ?? '')));
                $normalized[$name] = [
                    'main_image' => $main,
                    'all_images' => $all,
                    'goods_id' => $ci['goods_id'] ?? ($ci['goodsId'] ?? ''),
                ];
            }
            return $normalized;
        };

        $created = 0;
        $updated = 0;
        $skipped = 0;

        foreach ($request->products as $productData) {
            $forceUpdate = !empty($productData['force_update']);
            $imageUrls = $toArray($productData['image_urls'] ?? []);
            $variantsJson = $toArray($productData['variants_json'] ?? []);
            $attributesJson = $toObject($productData['attributes_json'] ?? []);
            $colorsJson = $toArray($productData['colors_json'] ?? []);
            $sizesJson = $toArray($productData['sizes_json'] ?? []);
            $colorImagesJson = $normalizeColorImages($toObject($productData['color_images_json'] ?? []));

            if (empty($colorsJson) && !empty($colorImagesJson)) {
                foreach ($colorImagesJson as $colorName => $ci) {
                    $colorsJson[] = [
                        'name' => $colorName,
                        'image' => $ci['main_image'] ?? '',
                        'all_images' => $ci['all_images'] ?? [],
                        'goods_id' => $ci['goods_id'] ?? '',
                        'available' => true,
                    ];
                }
            }

            if (!empty($colorsJson) && empty($colorImagesJson)) {
                foreach ($colorsJson as $colorItem) {
                    if (!is_array($colorItem)) continue;
                    $colorName = $colorItem['name'] ?? ($colorItem['value'] ?? '');
                    if (!$colorName) continue;
                    $all = [];
                    if (!empty($colorItem['all_images']) && is_array($colorItem['all_images'])) {
                        $all = array_values(array_filter($colorItem['all_images']));
                    }
                    $main = $colorItem['image'] ?? ($all[0] ?? '');
                    if ($main || !empty($all)) {
                        $colorImagesJson[$colorName] = [
                            'main_image' => $main,
                            'all_images' => $all,
                            'goods_id' => $colorItem['goods_id'] ?? '',
                        ];
                    }
                }
            }

            $fallbackImages = [];
            foreach ($colorsJson as $colorItem) {
                if (!is_array($colorItem)) continue;
                if (!empty($colorItem['image'])) $fallbackImages[] = $colorItem['image'];
                if (!empty($colorItem['all_images']) && is_array($colorItem['all_images'])) {
                    $fallbackImages = array_merge($fallbackImages, $colorItem['all_images']);
                }
            }
            foreach ($colorImagesJson as $ci) {
                if (!is_array($ci)) continue;
                if (!empty($ci['main_image'])) $fallbackImages[] = $ci['main_image'];
                if (!empty($ci['all_images']) && is_array($ci['all_images'])) {
                    $fallbackImages = array_merge($fallbackImages, $ci['all_images']);
                }
            }
            $fallbackImages = array_values(array_unique(array_filter($fallbackImages)));
            if (!empty($fallbackImages)) {
                $imageUrls = array_values(array_unique(array_filter(array_merge($imageUrls, $fallbackImages))));
            }
            $mainImageUrl = $productData['main_image_url'] ?? null;
            if (empty($mainImageUrl) && !empty($productData['image_url'])) {
                $mainImageUrl = $productData['image_url'];
            }
            if (empty($mainImageUrl) && !empty($imageUrls[0])) {
                $mainImageUrl = $imageUrls[0];
            }

            $existing = SheinProduct::where('shein_id', $productData['shein_id'])->first();
            
            if ($existing) {
                if ($existing->status === 'imported' && !$forceUpdate) {
                    $skipped++;
                    continue;
                }
                $existing->update([
                    'name' => $productData['name'] ?? $existing->name,
                    'description' => $productData['description'] ?? $existing->description,
                    'price' => $productData['price'] ?? $existing->price,
                    'sale_price' => $productData['sale_price'] ?? $existing->sale_price,
                    'currency' => $productData['currency'] ?? $existing->currency,
                    'main_image_url' => $mainImageUrl ?? $existing->main_image_url,
                    'image_urls' => !empty($imageUrls) ? $imageUrls : $existing->image_urls,
                    'url' => $productData['url'] ?? $existing->url,
                    'variants_json' => !empty($variantsJson) ? $variantsJson : $existing->variants_json,
                    'attributes_json' => !empty($attributesJson) ? $attributesJson : $existing->attributes_json,
                    'colors_json' => !empty($colorsJson) ? $colorsJson : $existing->colors_json,
                    'sizes_json' => !empty($sizesJson) ? $sizesJson : $existing->sizes_json,
                    'color_images_json' => !empty($colorImagesJson) ? $colorImagesJson : $existing->color_images_json,
                    'shein_category' => $productData['shein_category'] ?? $existing->shein_category,
                    'brand_name' => $productData['brand_name'] ?? $existing->brand_name,
                    'seller_name' => $productData['seller_name'] ?? $existing->seller_name,
                    'seller_store_url' => $productData['seller_store_url'] ?? $existing->seller_store_url,
                    'seller_rating' => $productData['seller_rating'] ?? $existing->seller_rating,
                    'seller_followers' => $productData['seller_followers'] ?? $existing->seller_followers,
                    'seller_response_rate' => $productData['seller_response_rate'] ?? $existing->seller_response_rate,
                    'seller_ship_on_time' => $productData['seller_ship_on_time'] ?? $existing->seller_ship_on_time,
                    'seller_location' => $productData['seller_location'] ?? $existing->seller_location,
                    'seller_type' => $productData['seller_type'] ?? $existing->seller_type,
                    'seller_phone' => $productData['seller_phone'] ?? $existing->seller_phone,
                ]);
                $updated++;
            } else {
                SheinProduct::create([
                    'shein_id' => $productData['shein_id'],
                    'shein_category' => $productData['shein_category'],
                    'brand_name' => $productData['brand_name'] ?? null,
                    'name' => $productData['name'] ?? null,
                    'description' => $productData['description'] ?? null,
                    'price' => $productData['price'] ?? null,
                    'sale_price' => $productData['sale_price'] ?? null,
                    'currency' => $productData['currency'] ?? 'USD',
                    'main_image_url' => $mainImageUrl,
                    'image_urls' => $imageUrls,
                    'url' => $productData['url'] ?? null,
                    'variants_json' => $variantsJson,
                    'attributes_json' => $attributesJson,
                    'colors_json' => $colorsJson,
                    'sizes_json' => $sizesJson,
                    'color_images_json' => $colorImagesJson,
                    'seller_name' => $productData['seller_name'] ?? null,
                    'seller_store_url' => $productData['seller_store_url'] ?? null,
                    'seller_rating' => $productData['seller_rating'] ?? null,
                    'seller_followers' => $productData['seller_followers'] ?? null,
                    'seller_response_rate' => $productData['seller_response_rate'] ?? null,
                    'seller_ship_on_time' => $productData['seller_ship_on_time'] ?? null,
                    'seller_location' => $productData['seller_location'] ?? null,
                    'seller_type' => $productData['seller_type'] ?? null,
                    'seller_phone' => $productData['seller_phone'] ?? null,
                    'status' => 'pending',
                ]);
                $created++;
            }
        }

        return response()->json([
            'success' => true,
            'message' => "تم استقبال المنتجات بنجاح",
            'data' => [
                'created' => $created,
                'updated' => $updated,
                'skipped' => $skipped,
            ],
        ]);
    }

    public function getCategories()
    {
        $categories = SheinProduct::select('shein_category')
            ->selectRaw('COUNT(*) as count')
            ->selectRaw("SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_count")
            ->selectRaw("SUM(CASE WHEN status = 'selected' THEN 1 ELSE 0 END) as selected_count")
            ->selectRaw("SUM(CASE WHEN status = 'imported' THEN 1 ELSE 0 END) as imported_count")
            ->groupBy('shein_category')
            ->orderBy('shein_category')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $categories,
        ]);
    }

    public function getStatus()
    {
        return response()->json([
            'success' => true,
            'data' => [
                'total' => SheinProduct::count(),
                'pending' => SheinProduct::where('status', 'pending')->count(),
                'selected' => SheinProduct::where('status', 'selected')->count(),
                'imported' => SheinProduct::where('status', 'imported')->count(),
                'skipped' => SheinProduct::where('status', 'skipped')->count(),
            ],
        ]);
    }
}
