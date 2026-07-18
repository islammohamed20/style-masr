<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class CurrencyExchangeService
{
    /**
     * Get SAR to EGP exchange rate from API
     */
    public function getSarToEgpRate(): ?float
    {
        // Try multiple APIs in case one fails
        $rate = $this->getFromExchangeRateApi();
        
        if ($rate === null) {
            $rate = $this->getFromFixerApi();
        }
        
        if ($rate === null) {
            $rate = $this->getFromOpenExchangeRates();
        }
        
        return $rate;
    }
    
    /**
     * Get rate from exchangerate-api.com (free tier)
     */
    private function getFromExchangeRateApi(): ?float
    {
        try {
            $cacheKey = 'currency_sar_egp_exchange_rate';
            
            // Cache for 1 hour
            return Cache::remember($cacheKey, 3600, function () {
                $response = Http::timeout(10)->get('https://api.exchangerate-api.com/v4/latest/SAR');
                
                if ($response->successful() && isset($response['rates']['EGP'])) {
                    return (float) $response['rates']['EGP'];
                }
                
                return null;
            });
        } catch (\Exception $e) {
            \Log::error('ExchangeRate API error: ' . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Get rate from fixer.io (requires API key)
     */
    private function getFromFixerApi(): ?float
    {
        try {
            $apiKey = config('services.fixer.api_key');
            
            if (!$apiKey) {
                return null;
            }
            
            $cacheKey = 'currency_sar_egp_fixer';
            
            return Cache::remember($cacheKey, 3600, function () use ($apiKey) {
                $response = Http::timeout(10)->get("https://api.fixer.io/latest?access_key={$apiKey}&base=SAR&symbols=EGP");
                
                if ($response->successful() && isset($response['rates']['EGP'])) {
                    return (float) $response['rates']['EGP'];
                }
                
                return null;
            });
        } catch (\Exception $e) {
            \Log::error('Fixer API error: ' . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Get rate from openexchangerates.org (requires API key)
     */
    private function getFromOpenExchangeRates(): ?float
    {
        try {
            $apiKey = config('services.openexchangerates.api_key');
            
            if (!$apiKey) {
                return null;
            }
            
            $cacheKey = 'currency_sar_egp_openexchange';
            
            return Cache::remember($cacheKey, 3600, function () use ($apiKey) {
                $response = Http::timeout(10)->get("https://openexchangerates.org/api/latest.json?app_id={$apiKey}&base=SAR&symbols=EGP");
                
                if ($response->successful() && isset($response['rates']['EGP'])) {
                    return (float) $response['rates']['EGP'];
                }
                
                return null;
            });
        } catch (\Exception $e) {
            \Log::error('OpenExchangeRates API error: ' . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Update SHEIN sync settings with current rate
     */
    public function updateSheinSettings(): bool
    {
        $rate = $this->getSarToEgpRate();
        
        if ($rate === null) {
            return false;
        }
        
        $settings = \App\Models\SheinSyncSetting::first();
        
        if ($settings) {
            $settings->update(['sar_to_egp_rate' => $rate]);
            return true;
        }
        
        return false;
    }
}
