@props([
    'price' => 0,
    'currency' => 'USD',
    'showOriginal' => true,
    'showConverted' => true,
])

@php
    $settings = \App\Models\SheinSyncSetting::first();
    $convertedPrice = $price;
    $convertedCurrency = 'EGP';

    if ($settings) {
        $rate = match($currency) {
            'USD' => $settings->usd_to_egp_rate,
            'EUR' => $settings->eur_to_egp_rate,
            'GBP' => $settings->gbp_to_egp_rate,
            default => $settings->usd_to_egp_rate,
        };
        
        $basePrice = $price * $rate;
        $markup = $basePrice * ($settings->markup_percentage / 100);
        $convertedPrice = $basePrice + $markup;
    }
@endphp

<div class="shein-price">
    @if($showOriginal)
        <span class="text-gray-400 text-sm">{{ number_format($price, 2) }} {{ $currency }}</span>
    @endif
    
    @if($showConverted && $showOriginal)
        <span class="mx-1 text-gray-300">→</span>
    @endif
    
    @if($showConverted)
        <span class="font-bold text-blue-600">{{ number_format($convertedPrice, 2) }} EGP</span>
    @endif
</div>
