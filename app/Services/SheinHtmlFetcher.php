<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Process\Process;

/**
 * Fetch the raw ar.shein.com product page HTML using either BrightData or an
 * external scraper command (e.g. a Python/Playwright script such as the
 * DanielWTE/shein-scraper project).
 *
 * The returned HTML is then parsed by SheinHtmlParser / SheinBatchStockSyncService.
 */
class SheinHtmlFetcher
{
    public function fetch(string $url): ?string
    {
        $driver = config('services.shein.fetcher', 'brightdata');

        if ($driver === 'scraper') {
            $html = $this->fetchWithScraper($url);
            if ($html) {
                return $html;
            }

            if (config('services.shein.scraper.fallback_to_brightdata', false)) {
                return $this->fetchWithBrightData($url);
            }

            return null;
        }

        return $this->fetchWithBrightData($url);
    }

    /**
     * Run the configured external scraper command and return its stdout.
     *
     * The command string may contain `{url}` which will be replaced with the
     * shell-escaped product URL. Example:
     *   python3 /opt/shein-scraper/fetch_html.py {url}
     */
    protected function fetchWithScraper(string $url): ?string
    {
        $commandTemplate = config('services.shein.scraper.command');

        if (!$commandTemplate) {
            Log::warning('SheinHtmlFetcher: scraper command not configured');
            return null;
        }

        $command = str_replace('{url}', escapeshellarg($url), $commandTemplate);
        $process = Process::fromShellCommandline($command);
        $process->setTimeout(config('services.shein.scraper.timeout', 90));

        try {
            $process->run();
        } catch (\Throwable $e) {
            Log::warning('SheinHtmlFetcher: scraper exception', [
                'url'   => $url,
                'error' => $e->getMessage(),
            ]);
            return null;
        }

        if (!$process->isSuccessful()) {
            Log::warning('SheinHtmlFetcher: scraper failed', [
                'url'   => $url,
                'error' => $process->getErrorOutput(),
            ]);
            return null;
        }

        $html = $process->getOutput();

        if (empty($html) || !str_contains($html, 'multiLevelSaleAttribute')) {
            Log::warning('SheinHtmlFetcher: scraper returned empty or invalid HTML', [
                'url' => $url,
            ]);
            return null;
        }

        return $html;
    }

    protected function fetchWithBrightData(string $url): ?string
    {
        $apiKey = config('services.brightdata.api_key');

        if (!$apiKey) {
            Log::warning('SheinHtmlFetcher: BrightData API key missing');
            return null;
        }

        try {
            $response = Http::timeout(90)
                ->withHeaders([
                    'Content-Type'  => 'application/json',
                    'Authorization' => 'Bearer ' . $apiKey,
                ])
                ->post(config('services.brightdata.api_url', 'https://api.brightdata.com/request'), [
                    'zone'   => config('services.brightdata.zone', 'web_unlocker1'),
                    'url'    => $url,
                    'format' => 'raw',
                ]);

            if (!$response->successful()) {
                Log::warning('SheinHtmlFetcher: BrightData failed', [
                    'url'    => $url,
                    'status' => $response->status(),
                ]);
                return null;
            }

            return $response->body();
        } catch (\Throwable $e) {
            Log::warning('SheinHtmlFetcher: BrightData exception', [
                'url'   => $url,
                'error' => $e->getMessage(),
            ]);
            return null;
        }
    }
}
