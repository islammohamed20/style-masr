<?php

namespace App\Console\Commands;

use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Models\Category;
use App\Models\Product;
use App\Services\OtCommerceService;
use App\Services\SheinProductVerifier;
use App\Services\SheinUrlParser;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class FetchSheinCategoryProducts extends Command
{
    protected $signature = 'shein:fetch-category {categoryId?}';
    protected $description = 'Fetch products from SHEIN category URL';

    public function handle(OtCommerceService $otCommerce, SheinProductVerifier $verifier): int
    {
        $categoryId = $this->argument('categoryId');

        if ($categoryId) {
            $category = Category::find($categoryId);
            if (!$category) {
                $this->error("Category not found");
                return 1;
            }
            $categories = collect([$category]);
        } else {
            $categories = Category::where('is_active', true)
                ->whereNotNull('shein_category_url')
                ->where('shein_category_url', '!=', '')
                ->get();
        }

        foreach ($categories as $category) {
            $this->info("Processing: {$category->name_ar}");

            if (!$category->shein_category_url) {
                $this->warn("  No SHEIN URL configured");
                continue;
            }

            $maxProducts = $category->shein_fetch_limit ?? 50;
            $defaultStock = $category->shein_default_stock ?? 100;
            $this->info("  Fetching up to {$maxProducts} products (default stock: {$defaultStock})...");

            $products = $this->fetchSearchResults($otCommerce, $category, $maxProducts);

            if (!$products || !isset($products['data'])) {
                $this->warn("  No products found");
                continue;
            }

            $imported = 0;
            $skipped = 0;
            $skippedCategory = 0;

            $categoryKeywords = SheinUrlParser::extractCategoryKeywords($category->shein_category_url);

            foreach ($products['data'] as $sheinProduct) {
                $goodsId = $sheinProduct['goods_id'] ?? '';
                if (!$goodsId) {
                    continue;
                }

                // Skip sold-out products early from search results
                if (($sheinProduct['out_of_stock'] ?? false) === true) {
                    $skipped++;
                    $this->warn("  Skipped {$goodsId}: غير متوفر حالياً (Sold Out)");
                    continue;
                }

                $verification = $verifier->verify($goodsId);
                if (!$verification['valid']) {
                    $skipped++;
                    $this->warn("  Skipped {$goodsId}: {$verification['reason']}");
                    continue;
                }

                if (!SheinUrlParser::productMatchesCategory($verification['name'], $categoryKeywords)) {
                    $skippedCategory++;
                    $this->warn("  Skipped {$goodsId}: لا ينتمي لتصنيف شي إن ({$category->name_ar})");
                    continue;
                }

                $shortName = mb_substr($verification['name'], 0, 150);
                $originalPrice = $verification['price']['amount'];
                $currency = $verification['price']['currency'];

                $priceData = \App\Helpers\SheinPriceHelper::convertPrice($originalPrice, $currency);
                $priceEgp = $priceData['converted_price'];

                $sku = 'SHEIN-' . $goodsId;
                $product = Product::withTrashed()->where('sku', $sku)->first();

                if ($product) {
                    if ($product->trashed()) {
                        $product->restore();
                    }
                    $product->update([
                        'name_ar'        => $shortName,
                        'name_en'        => $shortName,
                        'price'          => $priceEgp,
                        'cost'           => $originalPrice,
                        'category_id'    => $category->id,
                        'is_active'      => true,
                        'status'         => 'published',
                        'stock_quantity' => $defaultStock,
                    ]);
                } else {
                    $product = Product::create([
                        'sku'              => $sku,
                        'name_ar'          => $shortName,
                        'name_en'          => $shortName,
                        'slug'             => 'shein-' . $verifier->normalizeId($goodsId) . '-' . Str::random(5),
                        'description_ar'   => 'منتج من SHEIN',
                        'description_en'   => 'Product from SHEIN',
                        'price'            => $priceEgp,
                        'compare_price'    => null,
                        'cost'             => $originalPrice,
                        'category_id'      => $category->id,
                        'brand_id'         => null,
                        'stock_quantity'   => $defaultStock,
                        'is_active'        => true,
                        'status'           => 'published',
                        'is_featured'      => false,
                        'meta_title'       => $shortName,
                        'meta_description' => null,
                    ]);
                }

                $product->images()->delete();

                foreach (array_slice($verification['images'], 0, 10) as $index => $imageUrl) {
                    $localPath = $this->downloadImage($imageUrl, $goodsId, $index);
                    $product->images()->create([
                        'image_path'   => $localPath,
                        'alt_text_ar'  => $product->name_ar,
                        'alt_text_en'  => $product->name_en,
                        'order'        => $index,
                        'is_primary'   => $index === 0,
                    ]);
                }

                // Create color variants from OTCommerce data
                $colors = $verification['itemInfo']['info']['colors'] ?? [];
                if (!empty($colors)) {
                    $product->variants()->delete();

                    // Get or create the "Color" attribute (id=1 typically)
                    $colorAttribute = \App\Models\Attribute::firstOrCreate(
                        ['name_en' => 'color'],
                        ['name_ar' => 'اللون', 'type' => 'color', 'is_filterable' => true, 'is_visible' => true]
                    );

                    foreach ($colors as $index => $color) {
                        $colorName = $color['name'] ?? $color['original_name'] ?? 'Default';
                        $variantSku = 'SHEIN-' . $goodsId . '-' . preg_replace('/[^a-zA-Z0-9]/', '-', $colorName);
                        $variantImage = $color['image'] ?? ($color['mini_image'] ?? '');

                        // Find or create the color value
                        $colorValue = \App\Models\AttributeValue::firstOrCreate(
                            ['attribute_id' => $colorAttribute->id, 'value_ar' => $colorName],
                            ['value_en' => $color['original_name'] ?? $colorName]
                        );

                        $variant = $product->variants()->create([
                            'sku'            => $variantSku,
                            'name_ar'        => $colorName,
                            'name_en'        => $color['original_name'] ?? $colorName,
                            'price'          => $priceEgp,
                            'sale_price'     => null,
                            'stock_quantity' => $defaultStock,
                            'stock_status'   => 'in_stock',
                            'image'          => $variantImage,
                            'attributes'     => [(string) $colorAttribute->id => (string) $colorValue->id],
                            'is_default'     => $index === 0,
                            'is_active'      => true,
                        ]);

                        // Link variant to attribute value via pivot table
                        $variant->attributeValues()->syncWithoutDetaching([$colorValue->id]);
                    }
                    $this->info("    Created " . count($colors) . " color variants");
                }

                $imported++;
            }

            $this->info("  Imported: {$imported}, Skipped (not on SHEIN): {$skipped}, Skipped (wrong category): {$skippedCategory}");
        }

        $this->info("Done!");
        return 0;
    }

    protected function fetchSearchResults(OtCommerceService $otCommerce, Category $category, int $maxProducts): ?array
    {
        $candidateIds = SheinUrlParser::resolveOtCommerceCategoryIds(
            $category->shein_category_url,
            $category->shein_category_id
        );

        if (empty($candidateIds)) {
            $this->error('  Could not resolve OTCommerce category ID from SHEIN URL');
            return null;
        }

        $slugKeywords = SheinUrlParser::extractCategoryKeywords($category->shein_category_url);
        $titleKeyword = $slugKeywords[0] ?? ($category->name_en ?: null);

        foreach ($candidateIds as $otCategoryId) {
            $this->info("  Trying OTCommerce CategoryId: {$otCategoryId}");

            $filters = [
                'language'      => 'ar',
                'framePosition' => 0,
                'frameSize'     => $maxProducts,
                'CategoryId'    => $otCategoryId,
            ];

            $otCommerce->forceSearchRefresh('', $filters);
            $products = $otCommerce->searchProducts('', $filters);

            if ($products && !empty($products['data'])) {
                $this->info("  Using category ID: {$otCategoryId}");
                return $products;
            }

            if ($titleKeyword) {
                $this->warn("  Retrying {$otCategoryId} with keyword: {$titleKeyword}");
                $otCommerce->forceSearchRefresh($titleKeyword, $filters);
                $products = $otCommerce->searchProducts($titleKeyword, $filters);

                if ($products && !empty($products['data'])) {
                    $this->info("  Using category ID: {$otCategoryId} + keyword");
                    return $products;
                }
            }
        }

        $this->error('  No products found for this SHEIN category — check the category URL or ID');
        return null;
    }

    private function downloadImage(string $imageUrl, string $goodsId, int $index = 0): string
    {
        $extension = pathinfo(parse_url($imageUrl, PHP_URL_PATH) ?? '', PATHINFO_EXTENSION);
        $extension = $extension ?: 'webp';
        $localPath = sprintf('products/shein-%s-%d.%s', preg_replace('/^sh-/i', '', $goodsId), $index, $extension);
        $fullPath = storage_path('app/public/' . $localPath);

        $dir = dirname($fullPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        try {
            $imageData = file_get_contents($imageUrl);
            if ($imageData === false) {
                throw new \RuntimeException('Unable to download image');
            }
            file_put_contents($fullPath, $imageData);
            return $localPath;
        } catch (\Exception $e) {
            $this->warn("  Failed to download image for {$goodsId} (#{$index}): " . $e->getMessage());
            return $imageUrl;
        }
    }
}
