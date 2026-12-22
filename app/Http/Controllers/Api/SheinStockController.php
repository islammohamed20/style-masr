<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\SheinProduct;
use App\Services\SheinHtmlParser;
use App\Helpers\SheinPriceHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * Real-time SHEIN stock check — fetched from ar.shein.com via the configured
 * fetcher (BrightData Web Unlocker or an external scraper command).
 *
 * Invoked ONLY when a customer opens a SHEIN-imported product page (not for
 * listing/category pages) so we don't hammer SHEIN/BrightData on every view.
 * Results are cached a few minutes per product to keep load + cost low.
 *
 * The stored shein_url on the product is used but NEVER shown to customers.
 * ar.shein.com embeds real stock data in the HTML (size radios with
 * data-attr_value_name + aria-disabled, and schema.org availability JSON-LD).
 */
class SheinStockController extends Controller
{
    public function check(Request $request, string $slug)
    {
        $product = Product::where('slug', $slug)
            ->where('is_active', true)
            ->where('status', 'published')
            ->first();

        if (!$product) {
            return response()->json(['error' => 'Product not found'], 404);
        }

        $sheinUrl = $this->resolveSheinUrl($product);
        if (!$sheinUrl) {
            return response()->json([
                'imported' => false,
                'in_stock' => true,
                'message'  => 'No live stock for this product',
            ]);
        }

        $cacheKey = 'shein_stock_' . md5($sheinUrl);
        $data = Cache::remember($cacheKey, 180, function () use ($sheinUrl, $product) {
            return $this->fetchFromShein($sheinUrl, $product);
        });

        return response()->json($data);
    }

    /**
     * Get the ar.shein.com product URL (stored, hidden from customers).
     */
    protected function resolveSheinUrl(Product $product): ?string
    {
        $sheinProduct = $product->sheinProduct ?? SheinProduct::where('id', $product->shein_product_id)->first();
        $url = $sheinProduct?->shein_url ?? null;

        if (!$url && !empty($product->extra_data['shein_url'])) {
            $url = $product->extra_data['shein_url'];
        }

        if ($url && str_contains($url, 'shein.com')) {
            // Force ar.shein.com — it embeds real stock data in the HTML.
            return preg_replace('#https?://(www\.|ar\.|[\w-]+\.)?shein\.com#i', 'https://ar.shein.com', $url);
        }

        // Fallback: derive the ar.shein.com URL from the SHEIN goods id in the SKU.
        // SHEIN products use SKU like "SHEIN-353218855".
        if (preg_match('/SHEIN-(\w+)/i', (string) $product->sku, $m)) {
            return 'https://ar.shein.com/product/p-' . $m[1] . '.html';
        }

        return null;
    }

    /**
     * Fetch the ar.shein.com product page via the configured fetcher and extract stock.
     */
    protected function fetchFromShein(string $sheinUrl, Product $product): array
    {
        $html = app(\App\Services\SheinHtmlFetcher::class)->fetch($sheinUrl);

        if (!$html) {
            Log::warning('SHEIN fetch failed — falling back to local data', ['url' => $sheinUrl]);
            return $this->fallback($product);
        }

        $parsed = $this->parseStock($html);

        if ($parsed === null) {
            Log::warning('SHEIN stock parse failed', ['url' => $sheinUrl]);
            return $this->fallback($product);
        }

        // Persist the latest known stock + sizes to reduce future fetch calls.
        $this->persistStock($product, $parsed);

        return $parsed;
    }

    /**
     * Extract stock / colors / sizes from ar.shein.com HTML.
     * Strategy:
     *  1. Size radios: data-attr_value_name="CN43" ... aria-disabled="true|false"
     *  2. schema.org JSON-LD: availability InStock/OutOfStock per size
     *  3. Color swatches with sold-out state
     *  4. Generic "نفذت / sold out" wording fallback
     */
    protected function parseStock(string $html): ?array
    {
        $sizes = $this->parseSizes($html);
        $colors = $this->parseColors($html);

        // Build / enrich sizes from the embedded SKU list.
        $sizePrices = SheinHtmlParser::parseSizePrices($html);
        if (!empty($sizePrices) && empty($sizes)) {
            foreach ($sizePrices as $name => $data) {
                $sizes[] = ['name' => $name] + $data;
            }
        } elseif (!empty($sizePrices)) {
            foreach ($sizes as $key => $size) {
                if (isset($sizePrices[$size['name']])) {
                    $sizes[$key] = array_merge($size, $sizePrices[$size['name']]);
                }
            }
        }

        // Global availability from schema.org.
        $schemaAll = [];
        if (preg_match_all('/availability"\s*:\s*"(https:\/\/schema\.org\/[^"]+)"/', $html, $m)) {
            $schemaAll = $m[1];
        }
        $schemaOutOf = count(array_filter($schemaAll, fn ($v) => str_contains($v, 'OutOfStock')));
        $schemaTotal = count($schemaAll);

        // Determine overall in-stock: any available size AND not fully sold out.
        $anySizeAvailable = !empty($sizes) && count(array_filter($sizes, fn ($s) => $s['available'])) > 0;
        $allSizesSoldOut  = !empty($sizes) && count(array_filter($sizes, fn ($s) => $s['available'])) === 0;

        $visibleText = strip_tags(preg_replace('#<(script|style)\b[^>]*>.*?</\1>#is', '', $html) ?? '');
        $genericSoldOut = (bool) preg_match('/نفذت\s*الكمية|غير\s*متوفر|sold\s*out|out\s*of\s*stock/i', $visibleText);

        $inStock = true;
        if ($allSizesSoldOut) {
            $inStock = false;
        } elseif ($schemaTotal > 0 && $schemaOutOf === $schemaTotal) {
            $inStock = false;
        } elseif ($schemaTotal > 0 && $schemaOutOf > 0 && !$anySizeAvailable) {
            $inStock = false;
        } elseif ($genericSoldOut && empty($sizes) && $schemaOutOf === 0) {
            // weak signal only when nothing else found
            $inStock = false;
        }

        // If we found no sizes/colors/schema at all, treat as unparseable.
        if (empty($sizes) && empty($colors) && $schemaTotal === 0 && !$genericSoldOut) {
            return null;
        }

        return [
            'imported'   => true,
            'in_stock'   => $inStock,
            'realtime'   => true,
            'colors'     => $colors,
            'sizes'      => $sizes,
            'fetched_at' => now()->toIso8601String(),
            'message'    => $inStock ? 'متوفر حالياً' : 'غير متوفر حالياً (نفذت الكمية)',
        ];
    }

    /**
     * Parse size radios: data-attr_value_name="X" aria-disabled="true|false".
     */
    protected function parseSizes(string $html): array
    {
        $sizes = [];
        if (preg_match_all(
            '/data-attr_value_name="([^"]+)"[^>]*aria-disabled="([^"]+)"/',
            $html,
            $matches,
            PREG_SET_ORDER
        )) {
            foreach ($matches as $m) {
                $sizes[] = [
                    'name'      => $m[1],
                    'available' => $m[2] !== 'true',
                ];
            }
        }
        return $sizes;
    }

    /**
     * Parse color swatches (best-effort): elements with data-attr_value_name
     * inside a color container that are marked sold-out.
     */
    protected function parseColors(string $html): array
    {
        $colors = [];
        if (preg_match_all(
            '/data-attr_value_name="([^"]+)"[^>]*class="[^"]*color[^"]*"(?:\s[^>]*)?aria-disabled="([^"]+)"/i',
            $html,
            $matches,
            PREG_SET_ORDER
        )) {
            foreach ($matches as $m) {
                $colors[] = [
                    'name'      => $m[1],
                    'available' => $m[2] !== 'true',
                ];
            }
        }
        return $colors;
    }

    /**
     * Persist real-time stock + sizes to the database so we don't burn BrightData
     * tokens on every visit. Updates extra_data.sizes, the linked SheinProduct,
     * and the product variants (real sizes with availability).
     */
    protected function persistStock(Product $product, array $parsed): void
    {
        $sizes = $parsed['sizes'] ?? [];

        // 1) Save sizes into extra_data for fast local rendering.
        if (!empty($sizes)) {
            $extra = $product->extra_data ?? [];
            $extra['sizes'] = array_map(fn ($s) => [
                'name'         => $s['name'],
                'available'    => (bool) ($s['available'] ?? true),
                'price'        => $s['price'] ?? null,
                'sale_price'   => $s['sale_price'] ?? null,
                'retail_price' => $s['retail_price'] ?? null,
            ], $sizes);
            $product->extra_data = $extra;
            $product->saveQuietly();
        }

        // 2) Update the linked SheinProduct cache.
        if ($product->shein_product_id) {
            SheinProduct::where('id', $product->shein_product_id)->update([
                'in_stock'       => $parsed['in_stock'],
                'last_synced_at' => now(),
            ]);
        }

        // 3) Sync product variants to the real SHEIN sizes.
        if (!empty($sizes)) {
            $this->syncVariants($product, $sizes);
        }
    }

    /**
     * Create/update product variants matching the real SHEIN sizes.
     * Each size becomes a real AttributeValue (so the store's standard size
     * selector shows all sizes) and is linked to a variant with stock status.
     */
    protected function syncVariants(Product $product, array $sizes): void
    {
        $sizeAttr = \App\Models\Attribute::where('type', 'button')
            ->where(function ($q) {
                $q->where('name_ar', 'like', '%مقاس%')
                  ->orWhere('name_en', 'like', '%size%')
                  ->orWhere('slug', 'like', '%size%');
            })
            ->first();
        if (!$sizeAttr) {
            return;
        }
        $attrId = $sizeAttr->id;

        // Remove dummy variants (no attributes) imported from SHEIN.
        $product->variants()
            ->where(function ($query) {
                $query->whereNull('attributes')
                    ->orWhere('attributes', '[]');
            })
            ->delete();

        $currency = $product->sheinProduct?->original_currency
            ?? $product->extra_data['currency']
            ?? 'SAR';

        foreach ($sizes as $size) {
            $name = (string) $size['name'];
            $available = (bool) ($size['available'] ?? true);

            // Find or create a real AttributeValue for this size.
            $value = \App\Models\AttributeValue::firstOrCreate(
                ['attribute_id' => $attrId, 'value_en' => $name],
                ['value_ar' => $name, 'order' => 0, 'is_active' => true]
            );

            $prices = $this->sizeVariantPrices($size, $currency);
            if (is_null($prices['price'])) {
                $prices['price'] = $product->price;
                $prices['sale_price'] = $product->sale_price;
            }

            $attrs = [$attrId => $value->id];

            // Update existing variants (size-only or color/size combos) that contain this size.
            $existing = $product->variants()
                ->whereRaw("JSON_EXTRACT(attributes, '$.\"" . $attrId . "\"') = ?", [$value->id])
                ->get();
            if ($existing->isNotEmpty()) {
                foreach ($existing as $variant) {
                    $variant->price          = $prices['price'];
                    $variant->sale_price     = $prices['sale_price'];
                    $variant->stock_quantity = $available ? 100 : 0;
                    $variant->stock_status   = $available ? 'in_stock' : 'out_of_stock';
                    $variant->save();
                }
                continue;
            }

            $variant = $product->variants()->firstOrNew(['attributes' => json_encode($attrs)]);
            $variant->product_id     = $product->id;
            $variant->sku            = $product->sku . '-' . $name;
            $variant->price          = $prices['price'];
            $variant->sale_price     = $prices['sale_price'];
            $variant->stock_quantity = $available ? 100 : 0;
            $variant->stock_status   = $available ? 'in_stock' : 'out_of_stock';
            $variant->attributes     = $attrs;
            $variant->save();
        }
    }

    /**
     * Convert a size-specific SHEIN price to EGP variant price/sale_price.
     */
    protected function sizeVariantPrices(array $size, string $currency): array
    {
        $retail = $size['retail_price'] ?? $size['price'] ?? null;
        $sale   = $size['sale_price'] ?? null;

        if (!$retail) {
            return ['price' => null, 'sale_price' => null];
        }

        $convertedRetail = SheinPriceHelper::getConvertedPrice((float) $retail, $currency);

        if ($sale && $sale < $retail) {
            return [
                'price'      => $convertedRetail,
                'sale_price' => SheinPriceHelper::getConvertedPrice((float) $sale, $currency),
            ];
        }

        return ['price' => $convertedRetail, 'sale_price' => null];
    }

    /**
     * Fallback to the last locally known status if BrightData/SHEIN is unreachable.
     */
    protected function fallback(Product $product): array
    {
        $sheinProduct = $product->sheinProduct ?? SheinProduct::where('id', $product->shein_product_id)->first();
        return [
            'imported'   => true,
            'in_stock'   => $sheinProduct ? (bool) $sheinProduct->in_stock : true,
            'realtime'   => false,
            'colors'     => [],
            'sizes'      => [],
            'fetched_at' => now()->toIso8601String(),
            'message'    => 'استخدمنا آخر حالة معروفة للمخزون',
        ];
    }
}
