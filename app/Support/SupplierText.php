<?php

namespace App\Support;

/**
 * Removes the supplier's name and its own shop promises (free shipping over SAR 199,
 * cash on delivery in the Gulf...) from imported product text.
 */
class SupplierText
{
    private const NAME = '(?:\bshein\b|(?<!\p{L})شي ?[إا]ن(?!\p{L}))';

    public static function clean(?string $text): ?string
    {
        if ($text === null || ! preg_match('/'.self::NAME.'|\bSAR ?\d|السعودية|مجلس التعاون/iu', $text)) {
            return $text;
        }

        $cleaned = preg_replace([
            // The supplier's page description: keep only the product it names.
            '/^\s*Discover the latest (?:the )?(.+?) at shein\b.*$/isu',
            '/^\s*اكتشفوا أحدث (.+?) في شي ?[إا]ن.*$/su',
            '/^\s*Product from shein\s*$/iu',
            '/\s*[،,]?\s*متوفرة? في المملكة العربية السعودية(?:\s*[،,]\s*مع توصيل سريع)?/u',
            '/[^.!؟\n]*(?:\bSAR ?\d|مجلس التعاون)[^.!؟\n]*[.!؟]?/iu',
            // "... | SHEIN" at the end, then the name anywhere else.
            '/\s*[|\-–—]\s*'.self::NAME.'\s*$/iu',
            '/\s*'.self::NAME.'/iu',
            '/ {2,}/',
        ], ['$1', '$1', '', '', '', '', '', ' '], $text);

        return $cleaned === null ? $text : trim($cleaned);
    }
}
