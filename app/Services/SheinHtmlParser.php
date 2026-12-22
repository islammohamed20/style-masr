<?php

namespace App\Services;

/**
 * Helper to extract structured SHEIN data from ar.shein.com / m.shein.com HTML.
 *
 * The product pages embed a `multiLevelSaleAttribute` JSON block that contains
 * the SKU list. The SKU list carries per-size sale/retail prices, which we need
 * when a product has a different price for each size.
 */
class SheinHtmlParser
{
    /**
     * Extract a JSON object value that follows a quoted key in a string.
     * Handles nested braces and skips quoted strings.
     */
    public static function extractNestedJsonValue(string $html, string $key): ?string
    {
        $pos = strpos($html, $key);
        if ($pos === false) {
            return null;
        }

        // Move to the colon after the key
        $colon = strpos($html, ':', $pos + strlen($key));
        if ($colon === false) {
            return null;
        }

        // Skip whitespace
        $i = $colon + 1;
        $len = strlen($html);
        while ($i < $len && ctype_space($html[$i])) {
            $i++;
        }

        if ($i >= $len || $html[$i] !== '{') {
            return null;
        }

        // Parse nested braces with string awareness
        $start = $i;
        $depth = 0;
        $inString = false;
        $escape = false;

        for (; $i < $len; $i++) {
            $char = $html[$i];

            if ($inString) {
                if ($escape) {
                    $escape = false;
                    continue;
                }
                if ($char === '\\') {
                    $escape = true;
                    continue;
                }
                if ($char === '"') {
                    $inString = false;
                }
                continue;
            }

            if ($char === '"') {
                $inString = true;
                continue;
            }

            if ($char === '{') {
                $depth++;
            } elseif ($char === '}') {
                $depth--;
                if ($depth === 0) {
                    return substr($html, $start, $i - $start + 1);
                }
            }
        }

        return null;
    }

    /**
     * Parse a map of size name => availability + price data from the embedded multiLevelSaleAttribute.
     *
     * Returned array shape:
     *   [sizeName => ['available' => bool, 'price' => float, 'sale_price' => float|null, 'retail_price' => float|null]]
     */
    public static function parseSizePrices(string $html): array
    {
        $sizePrices = [];

        $mlsaJson = self::extractNestedJsonValue($html, '"multiLevelSaleAttribute"');
        if (!$mlsaJson) {
            return $sizePrices;
        }

        $mlsaJson = preg_replace('/[\x00-\x1F\x7F]/', '', $mlsaJson);
        $mlsa = json_decode($mlsaJson, true);
        if (!is_array($mlsa) || empty($mlsa['sku_list'])) {
            return $sizePrices;
        }

        foreach ($mlsa['sku_list'] as $sku) {
            if (!is_array($sku)) {
                continue;
            }

            $available = self::skuAvailable($sku);

            $priceInfo = is_array($sku['price'] ?? null) ? $sku['price'] : [];

            $salePrice   = self::numericPrice($priceInfo['salePrice'] ?? $priceInfo['sale_price'] ?? $sku['salePrice'] ?? $sku['sale_price'] ?? null);
            $retailPrice = self::numericPrice($priceInfo['retailPrice'] ?? $priceInfo['retail_price'] ?? $sku['retailPrice'] ?? $sku['retail_price'] ?? null);

            // Some products only expose showPrice / discountPrice inside the price block.
            if (!$retailPrice) {
                $retailPrice = self::numericPrice($priceInfo['showPrice'] ?? $priceInfo['show_price'] ?? null);
            }
            if (!$salePrice) {
                $salePrice = self::numericPrice($priceInfo['discountPrice'] ?? $priceInfo['discount_price'] ?? null);
            }

            $price = $retailPrice ?? $salePrice;

            if (!$price) {
                continue;
            }

            $attrs = $sku['sku_sale_attr'] ?? $sku['skuSaleAttr'] ?? [];
            foreach ($attrs as $attr) {
                if (!is_array($attr)) {
                    continue;
                }

                $attrName = strtolower($attr['attr_name'] ?? $attr['name'] ?? '');
                $isSize = ($attr['is_size'] ?? false)
                    || str_contains($attrName, 'size')
                    || str_contains($attrName, 'مقاس')
                    || str_contains($attrName, 'قياس');

                if (!$isSize) {
                    continue;
                }

                $sizeName = $attr['attr_value_name']
                    ?? $attr['value']
                    ?? $attr['attr_value']
                    ?? null;

                if ($sizeName) {
                    $candidate = [
                        'available'    => $available,
                        'price'        => $retailPrice,
                        'sale_price'   => ($salePrice && $salePrice < $retailPrice) ? $salePrice : null,
                        'retail_price' => $retailPrice,
                    ];
                    // A size can occur once per color. Keep it available when
                    // any color has stock instead of letting the last SKU win.
                    if (!isset($sizePrices[$sizeName]) || $available || !$sizePrices[$sizeName]['available']) {
                        $sizePrices[$sizeName] = $candidate;
                    } else {
                        $sizePrices[$sizeName]['available'] = true;
                    }
                    break;
                }
            }
        }

        return $sizePrices;
    }

    /**
     * Determine whether an SKU from multiLevelSaleAttribute is available.
     */
    protected static function skuAvailable(array $sku): bool
    {
        $stock = $sku['stock'] ?? null;
        if (is_numeric($stock) && (float) $stock > 0) {
            return true;
        }

        $mallStock = $sku['mall_stock'] ?? [];
        if (is_array($mallStock)) {
            foreach ($mallStock as $ms) {
                if (is_array($ms) && isset($ms['stock']) && is_numeric($ms['stock']) && (float) $ms['stock'] > 0) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Normalize a possibly-nested price value to a float.
     */
    protected static function numericPrice($value): ?float
    {
        if (is_numeric($value)) {
            return (float) $value;
        }

        if (is_array($value)) {
            $amount = $value['amount'] ?? $value['salePrice'] ?? $value['retailPrice'] ?? $value['price'] ?? null;
            return is_numeric($amount) ? (float) $amount : null;
        }

        return null;
    }
}
