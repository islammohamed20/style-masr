<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ReqableTraffic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;

class ReqableReportController extends Controller
{
    public function store(Request $request)
    {
        // Debug logging
        $contentEncoding = $request->header('Content-Encoding');
        $rawBody = $request->getContent();

        Log::info('ReqableReport: Request received', [
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'content_type' => $request->header('Content-Type'),
            'content_encoding' => $contentEncoding,
            'content_length' => strlen($rawBody),
        ]);

        $body = $rawBody;

        // Handle gzip compression
        if ($contentEncoding === 'gzip') {
            $decompressed = @gzdecode($body);
            if ($decompressed !== false) {
                $body = $decompressed;
            } else {
                Log::warning('ReqableReport: Failed to decompress gzip body');
            }
        }
        // Handle zstd compression (Reqable supports Zstandard)
        if ($contentEncoding === 'zstd' && function_exists('zstd_decode')) {
            $decompressed = @zstd_decode($body);
            if ($decompressed !== false) {
                $body = $decompressed;
            } else {
                Log::warning('ReqableReport: Failed to decompress zstd body');
            }
        }

        $data = json_decode($body, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            Log::warning('ReqableReport: Invalid JSON received', [
                'error' => json_last_error_msg(),
                'body_preview' => substr($body, 0, 500),
            ]);
            return response()->json(['error' => 'Invalid JSON', 'detail' => json_last_error_msg()], 400);
        }

        // Handle both standard HAR format and Reqable's format
        $entries = $data['log']['entries'] ?? $data['entries'] ?? [];
        $sessionId = $data['log']['_sessionId'] ?? $data['_sessionId'] ?? null;
        $sheinEntries = 0;
        $totalEntries = 0;
        $sheinSamples = [];

        foreach ($entries as $entry) {
            $totalEntries++;
            $requestData = $entry['request'] ?? [];
            $responseData = $entry['response'] ?? [];
            $url = $requestData['url'] ?? null;
            $parsed = $url ? parse_url($url) : [];
            $host = $parsed['host'] ?? null;

            // Log SHEIN traffic entries
            if ($host && str_contains($host, 'shein')) {
                $sheinEntries++;
                if (count($sheinSamples) < 3) {
                    $sheinSamples[] = [
                        'method' => $requestData['method'] ?? 'GET',
                        'url' => $url,
                        'endpoint' => $this->classifySheinEndpoint($url ?? ''),
                    ];
                }
            }

            ReqableTraffic::create([
                'session_id' => $sessionId,
                'method' => $requestData['method'] ?? null,
                'url' => $url,
                'host' => $host,
                'scheme' => $parsed['scheme'] ?? null,
                'status' => $responseData['status'] ?? null,
                'content_type' => $responseData['contentType'] ?? null,
                'request_body_size' => $requestData['bodySize'] ?? null,
                'response_body_size' => $responseData['bodySize'] ?? null,
                'time' => $entry['time'] ?? null,
                'started_at' => isset($entry['startedDateTime']) ? date('Y-m-d H:i:s', strtotime($entry['startedDateTime'])) : null,
                'raw_entry' => $entry,
            ]);
        }

        Log::info('ReqableReport: Processed', [
            'total_entries' => $totalEntries,
            'shein_entries' => $sheinEntries,
            'session_id' => $sessionId,
        ]);

        // Log to traffic.log
        if ($sheinEntries > 0) {
            $time = now()->toDateTimeString();
            $sampleText = '';
            if (!empty($sheinSamples)) {
                $first = $sheinSamples[0];
                $sampleText = ' | ' . $first['method'] . ' ' . $first['endpoint'] . ' ' . $first['url'];
            }

            $line = "[{$time}] [TRAFFIC] [Reqable] SHEIN {$sheinEntries}/" . count($entries) . "{$sampleText}";
            $path = storage_path('logs/traffic.log');
            if (File::exists($path) && filesize($path) > 100000) {
                $content = File::get($path);
                $lines = preg_split("/\r\n|\n|\r/", $content);
                $lines = array_slice($lines, -200);
                File::put($path, implode("\n", $lines) . "\n");
            }
            File::append($path, $line . "\n");
        }

        // Prune traffic records older than 7 days; manual clear removes the rest.
        $this->pruneTrafficRecords();

        return response()->json([
            'status' => 'ok',
            'received' => $totalEntries,
            'shein_entries' => $sheinEntries,
        ]);
    }

    public function index()
    {
        $traffic = ReqableTraffic::latest()->paginate(50);
        return response()->json($traffic);
    }

    public function status()
    {
        $count = ReqableTraffic::count();
        $sheinCount = ReqableTraffic::where('host', 'like', '%shein%')->count();
        return response()->json([
            'status' => 'ok',
            'message' => 'Reqable Report Server endpoint is active. Use POST to send traffic data.',
            'total_records' => $count,
            'shein_records' => $sheinCount,
            'records_received' => $count, // backward compatibility
            'endpoint' => 'POST /api/reqable-report',
            'content_type' => 'application/json',
            'timestamp' => now()->toIso8601String(),
        ]);
    }

    protected function classifySheinEndpoint(string $url): string
    {
        if (str_contains($url, 'get_goods_detail_realtime_data')) {
            return '[realtime]';
        }

        if (preg_match('/-p-(\d+)\.html/', $url)) {
            return '[html-product]';
        }

        if (str_contains($url, 'mainSaleAttribute') || str_contains($url, 'multiLevelSaleAttribute')) {
            return '[product-detail]';
        }

        return '[shein]';
    }

    /**
     * Delete traffic records older than 7 days.
     * Records within the last week are kept until manually cleared.
     */
    protected function pruneTrafficRecords(): void
    {
        try {
            ReqableTraffic::where('created_at', '<', now()->subDays(7))->delete();
        } catch (\Throwable $e) {
            Log::warning('ReqableReport: Failed to prune traffic records', [
                'error' => $e->getMessage(),
            ]);
        }
    }
}
