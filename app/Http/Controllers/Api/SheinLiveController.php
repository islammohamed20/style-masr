<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\ColorExtractor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SheinLiveController extends Controller
{
    /**
     * Get product details for a SHEIN Hybrid product.
     * Serves from extra_data JSON column (stored during import).
     *
     * GET /api/live-product/{product}
     */
    public function show(Request $request, $productId)
    {
        $product = Product::where('id', $productId)
            ->orWhere('sku', $productId)
            ->first();

        if (!$product) {
            return response()->json(['error' => 'Product not found'], 404);
        }

        // Check if product has extra_data
        $extraData = $product->extra_data ?? [];

        if (empty($extraData)) {
            return response()->json([
                'error' => 'No extra data available for this product',
                'product' => [
                    'name' => $product->name_ar,
                    'sku' => $product->public_sku,
                    'price' => (float) $product->price,
                ],
            ], 404);
        }

        $colors = $extraData['colors'] ?? [];
        $colorImages = $extraData['color_images'] ?? [];

        // Extract real color names from color images if colors are generic
        if (!empty($colors) && !empty($colorImages)) {
            $colors = $this->extractRealColorNames($colors, $colorImages);
        }

        $details = [
            'name'         => $product->name_ar ?? '',
            'main_image'   => $product->primaryImage ? asset('storage/' . $product->primaryImage->image_path) : null,
            'images'       => $extraData['all_images'] ?? [],
            'colors'       => $colors,
            'color_images' => $colorImages,
            // Only expose sizes that were really fetched from SHEIN (BrightData).
            // Guessed/default sizes (no sizes_fetched flag) are NOT shown, so the
            // product page keeps displaying "جاري تحميل المقاسات من SHEIN".
            'sizes'        => !empty($extraData['sizes_fetched']) ? ($extraData['sizes'] ?? []) : [],
            'description'  => \App\Support\SupplierText::clean($extraData['description'] ?? null),
            'in_stock'     => true,
            'fetched_at'   => now()->toIso8601String(),
        ];

        return response()->json([
            'product' => [
                'id'    => $product->id,
                'name'  => $product->name_ar,
                'sku'   => $product->public_sku,
                'price' => (float) $product->price,
                'sale_price' => $product->sale_price ? (float) $product->sale_price : null,
                'image' => $product->primaryImage ? asset('storage/' . $product->primaryImage->image_path) : null,
            ],
            'live' => $details,
            'cached' => true,
        ]);
    }

    /**
     * Extract real color names from images, replacing generic names.
     */
    private function extractRealColorNames(array $colors, array $colorImages): array
    {
        $result = [];
        $usedNames = [];

        foreach ($colors as $idx => $colorName) {
            $isGeneric = preg_match('/^لون \d+$/', $colorName) || $colorName === 'اللون الأساسي';

            if ($isGeneric && isset($colorImages[$idx]) && $colorImages[$idx]) {
                try {
                    $extracted = ColorExtractor::extractColorName($colorImages[$idx]);
                    if ($extracted) {
                        if (in_array($extracted, $usedNames)) {
                            $extracted = $extracted . ' ' . ($idx + 1);
                        }
                        $result[$idx] = $extracted;
                        $usedNames[] = $extracted;
                        continue;
                    }
                } catch (\Throwable $e) {
                }
            }

            $result[$idx] = $colorName;
            $usedNames[] = $colorName;
        }

        return array_values($result);
    }
}
