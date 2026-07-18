<?php

namespace App\Services;

use App\Models\WhatsappMessage;
use Illuminate\Support\Facades\DB;

class WhatsappRiskService
{
    /**
     * Analyze risk level based on today's messaging patterns.
     *
     * @return array{level: string, score: int, factors: array}
     */
    public function analyze(): array
    {
        $factors = [];
        $score = 0;

        // Factor 1: Message volume today
        $todayCount = WhatsappMessage::today()->count();
        if ($todayCount > 200) {
            $score += 40;
            $factors[] = [
                'label'   => 'High message volume',
                'detail'  => "{$todayCount} messages sent today (limit: 200)",
                'severity' => 'high',
            ];
        } elseif ($todayCount > 100) {
            $score += 20;
            $factors[] = [
                'label'   => 'Elevated message volume',
                'detail'  => "{$todayCount} messages sent today (warning: 100)",
                'severity' => 'medium',
            ];
        }

        // Factor 2: Failure rate
        $todaySentAndFailed = WhatsappMessage::today()
            ->whereIn('status', ['sent', 'delivered', 'failed'])
            ->count();

        $todayFailed = WhatsappMessage::today()->failed()->count();
        $failureRate = $todaySentAndFailed > 0
            ? round(($todayFailed / $todaySentAndFailed) * 100, 1)
            : 0;

        if ($failureRate > 30) {
            $score += 35;
            $factors[] = [
                'label'   => 'Critical failure rate',
                'detail'  => "{$failureRate}% of messages failed (limit: 30%)",
                'severity' => 'high',
            ];
        } elseif ($failureRate > 20) {
            $score += 20;
            $factors[] = [
                'label'   => 'High failure rate',
                'detail'  => "{$failureRate}% of messages failed (warning: 20%)",
                'severity' => 'medium',
            ];
        }

        // Factor 3: Duplicate/repeated messages
        if ($todayCount > 0) {
            $topMessage = WhatsappMessage::today()
                ->select('message', DB::raw('COUNT(*) as cnt'))
                ->groupBy('message')
                ->orderByDesc('cnt')
                ->first();

            if ($topMessage) {
                $repetitionRate = round(($topMessage->cnt / $todayCount) * 100, 1);
                if ($repetitionRate > 50) {
                    $score += 25;
                    $factors[] = [
                        'label'   => 'High message repetition',
                        'detail'  => "{$repetitionRate}% of messages are identical (limit: 50%)",
                        'severity' => 'high',
                    ];
                }
            }
        }

        // Factor 4: Rapid sending (many messages in a short window)
        $lastHourCount = WhatsappMessage::where('created_at', '>=', now()->subHour())->count();
        if ($lastHourCount > 60) {
            $score += 20;
            $factors[] = [
                'label'   => 'Rapid sending rate',
                'detail'  => "{$lastHourCount} messages in the last hour (limit: 60/hr)",
                'severity' => 'medium',
            ];
        }

        // Factor 5: Same phone number receiving too many messages
        $topPhone = WhatsappMessage::today()
            ->select('phone', DB::raw('COUNT(*) as cnt'))
            ->groupBy('phone')
            ->orderByDesc('cnt')
            ->first();

        if ($topPhone && $topPhone->cnt > 10) {
            $score += 15;
            $factors[] = [
                'label'   => 'Phone number flooding',
                'detail'  => "Phone {$topPhone->phone} received {$topPhone->cnt} messages today",
                'severity' => 'medium',
            ];
        }

        $level = $this->scoreToLevel($score);

        return [
            'level'   => $level,
            'score'   => min($score, 100),
            'factors' => $factors,
        ];
    }

    /**
     * Check if sending is allowed based on risk level.
     */
    public function canSend(): array
    {
        $risk = $this->analyze();

        if ($risk['level'] === 'high') {
            return [
                'allowed' => false,
                'reason'  => 'High risk detected. Sending paused to prevent blocking.',
                'risk'    => $risk,
            ];
        }

        if ($risk['level'] === 'medium') {
            return [
                'allowed' => true,
                'warning' => 'Medium risk detected. Proceed with caution.',
                'risk'    => $risk,
            ];
        }

        return [
            'allowed' => true,
            'risk'    => $risk,
        ];
    }

    private function scoreToLevel(int $score): string
    {
        if ($score >= 50) {
            return 'high';
        }
        if ($score >= 25) {
            return 'medium';
        }

        return 'low';
    }

    /**
     * Get risk level badge HTML.
     */
    public static function levelBadge(string $level): string
    {
        return match ($level) {
            'high' => '<span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-700">عالي</span>',
            'medium' => '<span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-700">متوسط</span>',
            'low' => '<span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">منخفض</span>',
            default => '<span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-700">غير معروف</span>',
        };
    }
}
