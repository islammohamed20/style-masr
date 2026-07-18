<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class SyncOtCommerceUsage extends Command
{
    protected $signature = 'otcommerce:sync-usage';
    protected $description = 'Sync API usage from OTCommerce billing page';

    public function handle()
    {
        $this->info('Fetching usage data from OTCommerce...');

        try {
            // Fetch the billing page
            $response = Http::timeout(30)->get('https://account.otcommerce.com/page/billing?id=41859');

            if (!$response->successful()) {
                $this->error('Failed to fetch billing page');
                return 1;
            }

            $html = $response->body();

            // Extract remaining_calls using regex
            if (preg_match('/data-field-selector="remaining_calls:"\s*>([^<]+)</', $html, $matches)) {
                $remainingCalls = trim($matches[1]);
                
                // Store in cache
                Cache::put('otcommerce_remaining_calls', $remainingCalls, now()->addHours(1));
                
                $this->info("✅ Remaining calls from OTCommerce: {$remainingCalls}");
                
                // Compare with our local count
                $apiUsage = app(\App\Services\ApiUsageService::class);
                $localRemaining = $apiUsage->getRemainingCalls(300);
                
                $this->info("📊 Local remaining calls: {$localRemaining}");
                
                $diff = abs($remainingCalls - $localRemaining);
                if ($diff > 0) {
                    $this->warn("⚠️  Difference: {$diff} calls");
                } else {
                    $this->info("✅ Perfect match!");
                }
                
                return 0;
            }

            $this->error('Could not extract remaining_calls from page');
            return 1;

        } catch (\Exception $e) {
            $this->error('Error: ' . $e->getMessage());
            Log::error('OTCommerce sync error: ' . $e->getMessage());
            return 1;
        }
    }
}
