<?php

namespace App\Services;

use App\Models\ApiUsageLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class ApiUsageService
{
    /**
     * Log an API request
     */
    public function logRequest(array $data): void
    {
        ApiUsageLog::create([
            'endpoint' => $data['endpoint'] ?? 'unknown',
            'method' => $data['method'] ?? 'GET',
            'parameters' => $data['parameters'] ?? null,
            'response_time' => $data['response_time'] ?? null,
            'success' => $data['success'] ?? true,
            'status_code' => $data['status_code'] ?? null,
            'error_message' => $data['error_message'] ?? null,
            'cache_hit' => $data['cache_hit'] ?? false,
        ]);
    }

    /**
     * Get daily usage statistics
     */
    public function getDailyStats($date = null): array
    {
        $date = $date ? \Carbon\Carbon::parse($date) : today();
        
        $stats = ApiUsageLog::whereDate('created_at', $date)
            ->selectRaw('
                COUNT(*) as total_requests,
                SUM(CASE WHEN success = 1 THEN 1 ELSE 0 END) as successful_requests,
                SUM(CASE WHEN success = 0 THEN 1 ELSE 0 END) as failed_requests,
                SUM(CASE WHEN cache_hit = 1 THEN 1 ELSE 0 END) as cache_hits,
                SUM(CASE WHEN cache_hit = 0 OR cache_hit IS NULL THEN 1 ELSE 0 END) as actual_api_calls,
                AVG(response_time) as avg_response_time
            ')
            ->first();

        return [
            'date' => $date->format('Y-m-d'),
            'total_requests' => (int) ($stats->total_requests ?? 0),
            'successful_requests' => (int) ($stats->successful_requests ?? 0),
            'failed_requests' => (int) ($stats->failed_requests ?? 0),
            'cache_hits' => (int) ($stats->cache_hits ?? 0),
            'actual_api_calls' => (int) ($stats->actual_api_calls ?? 0),
            'avg_response_time' => round($stats->avg_response_time ?? 0, 2),
        ];
    }

    /**
     * Get usage by endpoint
     */
    public function getUsageByEndpoint(string $date = null): array
    {
        $date = $date ?? today();
        
        return ApiUsageLog::whereDate('created_at', $date)
            ->selectRaw('
                endpoint,
                COUNT(*) as total_requests,
                SUM(CASE WHEN success = 1 THEN 1 ELSE 0 END) as successful_requests,
                SUM(CASE WHEN cache_hit = 1 THEN 1 ELSE 0 END) as cache_hits,
                AVG(response_time) as avg_response_time
            ')
            ->groupBy('endpoint')
            ->orderByDesc('total_requests')
            ->get()
            ->toArray();
    }

    /**
     * Get monthly usage
     */
    public function getMonthlyStats(int $year = null, int $month = null): array
    {
        $year = $year ?? now()->year;
        $month = $month ?? now()->month;
        
        $stats = ApiUsageLog::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->selectRaw('
                COUNT(*) as total_requests,
                SUM(CASE WHEN success = 1 THEN 1 ELSE 0 END) as successful_requests,
                SUM(CASE WHEN cache_hit = 1 THEN 1 ELSE 0 END) as cache_hits
            ')
            ->first();

        return [
            'year' => $year,
            'month' => $month,
            'total_requests' => (int) ($stats->total_requests ?? 0),
            'successful_requests' => (int) ($stats->successful_requests ?? 0),
            'cache_hits' => (int) ($stats->cache_hits ?? 0),
            'actual_api_calls' => (int) (($stats->total_requests ?? 0) - ($stats->cache_hits ?? 0)),
        ];
    }

    /**
     * Get last 7 days usage
     */
    public function getLast7DaysStats(): array
    {
        $stats = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $stats[] = $this->getDailyStats($date);
        }
        
        return $stats;
    }

    /**
     * Check if daily limit is reached
     */
    public function checkDailyLimit(int $limit = 300): bool
    {
        $todayStats = $this->getDailyStats();
        return $todayStats['actual_api_calls'] < $limit;
    }

    /**
     * Get remaining API calls for today
     */
    public function getRemainingCalls(int $limit = 300): int
    {
        $todayStats = $this->getDailyStats();
        return max(0, $limit - $todayStats['actual_api_calls']);
    }

    /**
     * Clear old logs (older than 30 days)
     */
    public function clearOldLogs(int $days = 30): int
    {
        return ApiUsageLog::where('created_at', '<', now()->subDays($days))->delete();
    }
}
