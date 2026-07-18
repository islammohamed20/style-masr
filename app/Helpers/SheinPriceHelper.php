<?php

namespace App\Helpers;

use App\Models\SheinSyncSetting;

class SheinPriceHelper
{
    /**
     * Convert price from foreign currency to EGP with markup
     */
    public static function convertPrice(float $price, string $currency = 'SAR'): array
    {
        $settings = SheinSyncSetting::first();
        
        if (!$settings) {
            return [
                'original_price' => $price,
                'original_currency' => $currency,
                'converted_price' => $price,
                'converted_currency' => 'EGP',
            ];
        }

        $rate = match($currency) {
            'USD' => $settings->usd_to_egp_rate,
            'EUR' => $settings->eur_to_egp_rate,
            'GBP' => $settings->gbp_to_egp_rate,
            'SAR' => $settings->sar_to_egp_rate ?? 13.0, // Default rate if not set
            default => $settings->sar_to_egp_rate ?? 13.0,
        };

        $basePrice = $price * $rate;
        $markup = $basePrice * ($settings->markup_percentage / 100);
        $convertedPrice = $basePrice + $markup;

        return [
            'original_price' => $price,
            'original_currency' => $currency,
            'converted_price' => $convertedPrice,
            'converted_currency' => 'EGP',
            'rate' => $rate,
            'markup_percentage' => $settings->markup_percentage,
        ];
    }

    /**
     * Get formatted price string
     */
    public static function formatPrice(float $price, string $currency = 'USD', bool $showOriginal = true): string
    {
        $data = self::convertPrice($price, $currency);
        
        if ($showOriginal) {
            return number_format($data['original_price'], 2) . ' ' . $data['original_currency'] . 
                   ' → ' . number_format($data['converted_price'], 2) . ' EGP';
        }
        
        return number_format($data['converted_price'], 2) . ' EGP';
    }

    /**
     * Get converted price only
     */
    public static function getConvertedPrice(float $price, string $currency = 'USD'): float
    {
        $data = self::convertPrice($price, $currency);
        return $data['converted_price'];
    }
}
