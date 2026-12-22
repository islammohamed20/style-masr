<?php

namespace App\Support;

use App\Models\Attribute;
use App\Models\AttributeValue;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

/**
 * The colours and sizes a product card shows, read from variants that are already loaded.
 *
 * Imported data is messy: colours often have a name but no colour code, some colour names
 * sit under the size attribute, and shoe sizes come as "EUR40" or "CN41-42". This class
 * sorts that out so the card never runs extra queries per product.
 */
class ProductCardOptions
{
    private const LETTER_SIZES = ['XXS', 'XS', 'S', 'M', 'L', 'XL', '0XL', 'XXL', '1XL', '2XL', '3XL', '4XL', '5XL', '6XL'];

    /** Common colour names (Arabic and English) found in imports, for values saved without a code. */
    private const NAMED_COLOURS = [
        'أسود' => '#111111', 'black' => '#111111',
        'أبيض' => '#FFFFFF', 'white' => '#FFFFFF',
        'أزرق' => '#0066CC', 'blue' => '#0066CC',
        'الأزرق الداكن' => '#1F2A52', 'كحلي' => '#1F2A52', 'navy' => '#1F2A52',
        'أحمر' => '#C8102E', 'red' => '#C8102E',
        'أخضر' => '#2E7D32', 'green' => '#2E7D32',
        'أخضر داكن' => '#1E4D2B', 'الجيش الأخضر' => '#4B5320',
        'ذهب' => '#C9A227', 'ذهبي' => '#C9A227', 'gold' => '#C9A227',
        'فضي' => '#BFC1C2', 'فضة' => '#BFC1C2', 'silver' => '#BFC1C2',
        'بني' => '#7B4B2A', 'brown' => '#7B4B2A',
        'بني القهوة' => '#6F4E37', 'قهوة بنية' => '#6F4E37', 'قهوة' => '#6F4E37', 'القهوة الحمراء' => '#7B3B2E',
        'رمادي' => '#8E8E8E', 'grey' => '#8E8E8E', 'gray' => '#8E8E8E',
        'رمادي فاتح' => '#CFCFCF', 'رمادي غامق' => '#555555', 'الرمادي الداكن' => '#555555',
        'بيج' => '#E3D3B8', 'beige' => '#E3D3B8', 'الكاكي' => '#B59F72', 'كاكي' => '#B59F72', 'khaki' => '#B59F72',
        'كلاريت' => '#7F1734', 'نبيتي' => '#7F1734', 'burgundy' => '#7F1734',
        'وردي' => '#F2A7B8', 'pink' => '#F2A7B8', 'لون القرنفل' => '#F4A6B5',
        'مشمش' => '#F6B98A', 'الجلد الأرجواني' => '#6E3B5C', 'بنفسجي' => '#6E3B8F', 'purple' => '#6E3B8F',
        'نشا جذر اللوتس' => '#E6C8C0',
    ];

    private const MULTI = ['متعدد الألوان', 'multicolor', 'multicolour', 'multi'];

    /**
     * @return array{colours: list<array{name: string, code: ?string}>, sizes: list<array{label: string, in_stock: bool}>, one_size: bool}
     */
    public static function for(?Collection $variants): array
    {
        $result = ['colours' => [], 'sizes' => [], 'one_size' => false];
        if (!$variants || $variants->isEmpty()) {
            return $result;
        }

        [$attributes, $valueToAttribute] = self::lookups();
        $colours = [];
        $sizes = [];

        foreach ($variants as $variant) {
            $inStock = $variant->stock_status !== 'out_of_stock' && (int) $variant->stock_quantity > 0;
            foreach ((array) ($variant->attributes ?? []) as $key => $valueId) {
                $attributeId = is_numeric($key) ? ($valueToAttribute[$valueId] ?? null) : $key;
                $attribute = $attributeId ? ($attributes[$attributeId] ?? null) : null;
                $value = $attribute?->values->firstWhere('id', $valueId);
                if (!$value) {
                    continue;
                }

                $name = trim((string) ($value->value_ar ?: $value->value_en));
                $latin = trim((string) ($value->value_en ?: $value->value_ar));

                if ($attribute->type !== 'color') {
                    $size = self::size($latin);
                    if ($size !== null) {
                        [$rank, $label] = $size;
                        $sizes[$rank] = ['label' => $label, 'in_stock' => ($sizes[$rank]['in_stock'] ?? false) || $inStock];
                        continue;
                    }
                    if (in_array(mb_strtolower($latin), ['مقاس واحد', 'one size', 'one-size', 'onesize'], true)) {
                        $result['one_size'] = true;
                        continue;
                    }
                    // Colour names saved under the size attribute.
                    if (self::code($name, $latin) === null) {
                        continue;
                    }
                }

                $colours[mb_strtolower($name)] ??= ['name' => $name, 'code' => $value->color_code ?: self::code($name, $latin)];
            }
        }

        ksort($sizes);
        $result['sizes'] = array_values($sizes);
        $result['colours'] = array_values($colours);
        // Placeholder names like "لون 1" or "اللون الأساسي" tell the shopper nothing on their own.
        if (count($result['colours']) === 1 && $result['colours'][0]['code'] === null) {
            $result['colours'] = [];
        }

        return $result;
    }

    /** @return array{0: int, 1: string}|null rank for sorting and the label to show */
    private static function size(string $raw): ?array
    {
        $size = strtoupper(str_replace(' ', '', $raw));
        $rank = array_search($size, self::LETTER_SIZES, true);
        if ($rank !== false) {
            return [$rank, $size];
        }
        if (preg_match('/^(?:EUR?|CN)?(\d{2})(?:\.5)?(?:-(\d{2}))?$/', $size, $m) && $m[1] >= 30 && $m[1] <= 50) {
            return [100 + (int) $m[1], isset($m[2]) ? "{$m[1]}-{$m[2]}" : $m[1]];
        }

        return null;
    }

    private static function code(string $name, string $latin): ?string
    {
        foreach ([$name, $latin] as $candidate) {
            $key = mb_strtolower($candidate);
            if (in_array($key, self::MULTI, true)) {
                return 'multi';
            }
            if (isset(self::NAMED_COLOURS[$key])) {
                return self::NAMED_COLOURS[$key];
            }
        }

        return null;
    }

    private static function lookups(): array
    {
        static $cached;

        return $cached ??= [
            Cache::remember('card_attributes', 3600, fn () => Attribute::with(['values' => fn ($q) => $q->orderBy('order')])
                ->where('is_visible', true)->get()->keyBy('id')),
            Cache::remember('card_value_to_attr', 3600, fn () => AttributeValue::query()->pluck('attribute_id', 'id')->toArray()),
        ];
    }
}
