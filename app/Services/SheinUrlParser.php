<?php

namespace App\Services;

class SheinUrlParser
{
    /**
     * Extract goods_id from SHEIN product URL
     *
     * @param string $url
     * @return string|null
     */
    public static function extractGoodsId(string $url): ?string
    {
        // Pattern 1: https://www.shein.com/product/12345678.html
        if (preg_match('/\/product\/([a-z0-9]+)\.html/i', $url, $matches)) {
            return $matches[1];
        }

        // Pattern 2: https://www.shein.com/p/12345678.html
        if (preg_match('/\/p\/([a-z0-9]+)\.html/i', $url, $matches)) {
            return $matches[1];
        }

        // Pattern 3: https://www.shein.com/xxx-12345678.html
        if (preg_match('/\-([a-z0-9]{6,})\.html/i', $url, $matches)) {
            return $matches[1];
        }

        // Pattern 4: Just the ID in the URL
        if (preg_match('/([a-z0-9]{6,})/i', $url, $matches)) {
            return $matches[1];
        }

        return null;
    }

    /**
     * Extract category ID from SHEIN category URL
     *
     * @param string $url
     * @return string|null
     */
    public static function extractCategoryId(string $url): ?string
    {
        // Pattern: https://ar.shein.com/hotsale/Bags-Hot-Sale-sc-003521678.html
        if (preg_match('/\-sc\-([0-9]+)\.html/i', $url, $matches)) {
            return $matches[1];
        }

        // Pattern: https://www.shein.com/clothing-cc-12345.html
        if (preg_match('/\-cc\-([0-9]+)\.html/i', $url, $matches)) {
            return $matches[1];
        }

        // Pattern: -ic- (item category)
        if (preg_match('/\-ic\-([0-9]+)\.html/i', $url, $matches)) {
            return $matches[1];
        }

        // Pattern: https://www.shein.com/Bags-Luggage-c-3637.html
        if (preg_match('/\-c\-([0-9]+)\.html/i', $url, $matches)) {
            return $matches[1];
        }

        return null;
    }

    /**
     * Convert SHEIN URL or numeric ID to OTCommerce CategoryId format (e.g. sh-3637).
     */
    public static function toOtCommerceCategoryId(?string $urlOrId): ?string
    {
        $ids = self::resolveOtCommerceCategoryIds($urlOrId, null);

        return $ids[0] ?? null;
    }

    /**
     * Build ordered list of OTCommerce category IDs to try for a SHEIN URL.
     *
     * @return string[]
     */
    public static function resolveOtCommerceCategoryIds(?string $url, ?string $manualId = null): array
    {
        $candidates = [];

        $add = static function (?string $id) use (&$candidates): void {
            if ($id === null || $id === '') {
                return;
            }
            $normalized = strtolower(trim($id));
            if (!str_starts_with($normalized, 'sh-')) {
                $normalized = 'sh-' . ltrim($normalized, 'sh-');
            }
            if (preg_match('/^sh-\d+$/', $normalized)) {
                $candidates[] = $normalized;
            }
        };

        if ($manualId) {
            $add($manualId);
        }

        if ($url) {
            $value = trim($url);
            $slugKeywords = self::extractCategoryKeywords($value);
            $isScUrl = (bool) preg_match('/-sc-\d+/i', $value);

            if (preg_match('/^sh-\d+$/i', $value) || preg_match('/^\d+$/', $value)) {
                $add($value);
            }

            if (preg_match('/[?&]child_cat_id=(\d+)/i', $value, $childMatch)) {
                $add($childMatch[1]);
            }

            // روابط sc- نادراً ما تعمل في OTCommerce — نجرّب التصنيفات البديلة أولاً
            if ($isScUrl) {
                foreach (self::slugFallbackCategoryIds($slugKeywords) as $fallbackId) {
                    $add($fallbackId);
                }
            }

            $extracted = self::extractCategoryId($value);
            if ($extracted !== null) {
                $add($extracted);
                $trimmed = ltrim($extracted, '0');
                if ($trimmed !== '' && $trimmed !== $extracted) {
                    $add($trimmed);
                }
            }

            if (!$isScUrl) {
                foreach (self::slugFallbackCategoryIds($slugKeywords) as $fallbackId) {
                    $add($fallbackId);
                }
            }
        }

        return array_values(array_unique($candidates));
    }

    /**
     * Known OTCommerce category IDs for common SHEIN slug themes (when sc- IDs fail).
     *
     * @return string[]
     */
    protected static function slugFallbackCategoryIds(array $keywords): array
    {
        $fallbacks = [];

        $bagTerms = ['bag', 'bags', 'luggage', 'handbag', 'tote', 'حقيبة', 'حقائب', 'شنطة', 'شنط'];
        $dressTerms = ['dress', 'dresses', 'فساتين', 'فستان'];
        $shoeTerms = ['shoe', 'shoes', 'حذاء', 'أحذية', 'نعال'];
        $topTerms = ['top', 'tops', 'blouse', 'تيشيرت', 'بلوزة'];

        if (!empty(array_intersect($keywords, $bagTerms))) {
            $fallbacks[] = 'sh-3637';
            $fallbacks[] = 'sh-2844';
        }

        if (!empty(array_intersect($keywords, $dressTerms))) {
            $fallbacks[] = 'sh-1727';
        }

        if (!empty(array_intersect($keywords, $shoeTerms))) {
            $fallbacks[] = 'sh-1747';
        }

        if (!empty(array_intersect($keywords, $topTerms))) {
            $fallbacks[] = 'sh-2223';
        }

        return $fallbacks;
    }

    /**
     * Extract searchable keywords from a SHEIN category URL slug.
     *
     * @return string[]
     */
    public static function extractCategoryKeywords(string $url): array
    {
        if (!preg_match('/([^\/\?]+)-(?:c|cc|sc|ic)-\d+\.html/i', $url, $matches)) {
            return [];
        }

        $slug = str_replace(['_', '%20'], '-', $matches[1]);
        $parts = preg_split('/-+/', $slug, -1, PREG_SPLIT_NO_EMPTY);
        $keywords = [];

        $translations = [
            'bags'     => ['bag', 'bags', 'handbag', 'tote', 'purse', 'clutch', 'backpack', 'luggage', 'حقيبة', 'حقائب', 'شنطة', 'شنط', 'محفظة'],
            'luggage'  => ['luggage', 'suitcase', 'travel', 'حقيبة سفر', 'أمتعة'],
            'dresses'  => ['dress', 'dresses', 'gown', 'فساتين', 'فستان'],
            'shoes'    => ['shoe', 'shoes', 'sneaker', 'boot', 'sandal', 'حذاء', 'أحذية', 'نعال'],
            'tops'     => ['top', 'tops', 'blouse', 'shirt', 'تيشيرت', 'بلوزة', 'توب'],
            'women'    => ['women', 'woman', 'ladies', 'نساء', 'نسائية'],
            'men'      => ['men', 'man', 'رجال', 'رجالي'],
            'jewelry'  => ['jewelry', 'jewellery', 'necklace', 'earring', 'مجوهرات', 'قلادة', 'أقراط'],
            'watch'    => ['watch', 'watches', 'ساعة', 'ساعات'],
            'phone'    => ['phone', 'case', 'جراب', 'موبايل'],
        ];

        foreach ($parts as $part) {
            $lower = strtolower($part);
            if (strlen($lower) < 3) {
                continue;
            }

            $keywords[] = $lower;

            if (isset($translations[$lower])) {
                $keywords = array_merge($keywords, $translations[$lower]);
            }
        }

        return array_values(array_unique(array_filter($keywords)));
    }

    /**
     * Check if a product name belongs to the category keywords from the SHEIN URL.
     */
    public static function productMatchesCategory(string $productName, array $keywords): bool
    {
        if (empty($keywords)) {
            return true;
        }

        $name = mb_strtolower($productName);

        foreach (self::categoryExclusionTerms($keywords) as $excluded) {
            if ($excluded !== '' && mb_stripos($name, mb_strtolower($excluded)) !== false) {
                return false;
            }
        }

        foreach ($keywords as $keyword) {
            if ($keyword !== '' && mb_stripos($name, mb_strtolower($keyword)) !== false) {
                return true;
            }
        }

        return false;
    }

    /**
     * Terms that indicate a product is NOT from the target category (e.g. nail clippers in bags).
     *
     * @return string[]
     */
    protected static function categoryExclusionTerms(array $keywords): array
    {
        $bagTerms = ['bag', 'bags', 'luggage', 'handbag', 'tote', 'حقيبة', 'حقائب', 'شنطة', 'شنط'];
        $isBagCategory = !empty(array_intersect($keywords, $bagTerms));

        if (!$isBagCategory) {
            return [];
        }

        return [
            'clipper', 'clippers', 'nail clipper', 'nail scissors',
            'مقص', 'أظافر', 'مسمار', 'مقصات',
            'sticker', 'stickers', 'ملصق', 'ملصقات', 'لاصق',
            'gift box', 'علبة هدايا', 'صندوق هدايا',
            'label', 'labels', 'بطاقة تهنئة',
        ];
    }

    /**
     * Validate if URL is a SHEIN product URL
     *
     * @param string $url
     * @return bool
     */
    public static function isSheinProductUrl(string $url): bool
    {
        return (bool) preg_match('/shein\.com\/(product|p)/i', $url);
    }

    /**
     * Validate if URL is a SHEIN category URL
     *
     * @param string $url
     * @return bool
     */
    public static function isSheinCategoryUrl(string $url): bool
    {
        return (bool) preg_match('/shein\.com\/.*\-(c|cc|sc|ic)\-[0-9]+/i', $url);
    }
}
