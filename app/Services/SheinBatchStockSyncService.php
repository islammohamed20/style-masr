<?php

namespace App\Services;

use App\Models\Product;
use App\Models\SheinProduct;
use App\Models\SheinSyncBatch;
use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Helpers\SheinPriceHelper;
use Illuminate\Support\Facades\Log;

/**
 * Batch stock + sizes synchronisation for SHEIN-imported products.
 *
 * The product page is fetched through the configured driver (BrightData Web
 * Unlocker or an external scraper command). For each product we parse the
 * stock + sizes from the ar.shein.com HTML and persist them to the database
 * (extra_data.sizes, the linked SheinProduct, and real product variants) —
 * mirroring SheinStockController.
 */
class SheinBatchStockSyncService
{
    /**
     * Resolve the ar.shein.com product URL (hidden from customers) for a product.
     */
    public function resolveSheinUrl(Product $product): ?string
    {
        $sheinProduct = $product->sheinProduct
            ?? SheinProduct::where('id', $product->shein_product_id)->first();
        $url = $sheinProduct?->shein_url ?? null;

        if (!$url && !empty($product->extra_data['shein_url'])) {
            $url = $product->extra_data['shein_url'];
        }

        if ($url && str_contains($url, 'shein.com')) {
            return preg_replace('#https?://(www\.|ar\.|[\w-]+\.)?shein\.com#i', 'https://ar.shein.com', $url);
        }

        if (preg_match('/SHEIN-(\w+)/i', (string) $product->sku, $m)) {
            return 'https://ar.shein.com/product/p-' . $m[1] . '.html';
        }

        return null;
    }

    /**
     * Fetch + parse a single product via the configured fetcher (BrightData or scraper).
     * Returns parsed array or null on failure / unparseable.
     */
    public function fetchFromShein(string $sheinUrl): ?array
    {
        $html = app(SheinHtmlFetcher::class)->fetch($sheinUrl);

        if (!$html) {
            return null;
        }

        try {
            return $this->parseStock($html);
        } catch (\Throwable $e) {
            Log::warning('SheinBatchStockSync: parse exception', [
                'url'   => $sheinUrl,
                'error' => $e->getMessage(),
            ]);
            return null;
        }
    }

    /**
     * Parse stock / colors / sizes from ar.shein.com HTML.
     */
    public function parseStock(string $html): ?array
    {
        $sizes   = $this->parseSizes($html);
        $colors  = $this->parseColors($html);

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

        $schemaAll = [];
        if (preg_match_all('/availability"\s*:\s*"(https:\/\/schema\.org\/[^"]+)"/', $html, $m)) {
            $schemaAll = $m[1];
        }
        $schemaOutOf = count(array_filter($schemaAll, fn ($v) => str_contains($v, 'OutOfStock')));
        $schemaTotal = count($schemaAll);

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
            $inStock = false;
        }

        if (empty($sizes) && empty($colors) && $schemaTotal === 0 && !$genericSoldOut) {
            return null;
        }

        return [
            'in_stock'   => $inStock,
            'colors'     => $colors,
            'sizes'      => $sizes,
            'fetched_at' => now()->toIso8601String(),
        ];
    }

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
     * Persist parsed stock + sizes to the database for a product.
     */
    public function persistStock(Product $product, array $parsed): void
    {
        $sizes = $parsed['sizes'] ?? [];
        $extra = $product->extra_data ?? [];

        if (!empty($sizes)) {
            $extra['sizes'] = array_map(fn ($s) => [
                'name'      => $s['name'],
                'available' => (bool) ($s['available'] ?? true),
                'price'     => $s['price'] ?? null,
                'sale_price'=> $s['sale_price'] ?? null,
                'retail_price'=> $s['retail_price'] ?? null,
            ], $sizes);
            // Mark sizes as really fetched from SHEIN (not guessed defaults).
            $extra['sizes_fetched'] = true;
        } else {
            // No real sizes found — clear any stale guessed sizes.
            unset($extra['sizes']);
            unset($extra['sizes_fetched']);
        }
        $product->extra_data = $extra;
        $product->saveQuietly();

        if ($product->shein_product_id) {
            SheinProduct::where('id', $product->shein_product_id)->update([
                'in_stock'       => $parsed['in_stock'],
                'last_synced_at' => now(),
            ]);
        }

        if (!empty($sizes)) {
            $this->syncVariants($product, $sizes);
        }
    }

    protected function syncVariants(Product $product, array $sizes): void
    {
        $sizeAttr = Attribute::where('type', 'button')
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
            $name      = (string) $size['name'];
            $available = (bool) ($size['available'] ?? true);

            $value = AttributeValue::firstOrCreate(
                ['attribute_id' => $attrId, 'value_en' => $name],
                ['value_ar' => $name, 'order' => 0, 'is_active' => true]
            );

            $prices  = $this->sizeVariantPrices($size, $currency);
            if (is_null($prices['price'])) {
                $prices['price'] = $product->price;
                $prices['sale_price'] = $product->sale_price;
            }
            $attrs   = [$attrId => $value->id];

            // Update existing variants that contain this size (size-only or color/size combos).
            $existing = $product->variants()
                ->whereRaw("JSON_EXTRACT(attributes, '$.\"" . $attrId . "\"') = ?", [$value->id])
                ->get();

            if ($existing->isNotEmpty()) {
                foreach ($existing as $variant) {
                    $variant->price        = $prices['price'];
                    $variant->sale_price   = $prices['sale_price'];
                    $variant->stock_quantity = $available ? 100 : 0;
                    $variant->stock_status = $available ? 'in_stock' : 'out_of_stock';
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
     * Build the product query for a batch sync.
     */
    public function productQuery(bool $force): \Illuminate\Database\Eloquent\Builder
    {
        $query = Product::where('sku', 'like', 'SHEIN-%')
            ->where('is_active', true)
            ->where('status', 'published');

        if (!$force) {
            // Skip products synced in the last 6 hours.
            $query->where(function ($q) {
                $q->whereNull('extra_data->last_stock_sync')
                  ->orWhere('extra_data->last_stock_sync', '<', now()->subHours(6)->timestamp);
            });
        }

        return $query->orderBy('id');
    }

    /**
     * Mark a product as synced in extra_data.
     */
    public function markSynced(Product $product): void
    {
        $extra = $product->extra_data ?? [];
        $extra['last_stock_sync'] = now()->timestamp;
        $product->extra_data = $extra;
        $product->saveQuietly();
    }
}
