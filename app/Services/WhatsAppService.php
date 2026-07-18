<?php

namespace App\Services;

use App\Models\WhatsappMessage;
use App\Models\WhatsappTemplate;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    public function send(string $phone, string $message): array
    {
        // Check risk before sending
        $riskCheck = app(WhatsappRiskService::class)->canSend();
        if (!$riskCheck['allowed']) {
            return [
                'success' => false,
                'status_code' => null,
                'response' => null,
                'data' => null,
                'error' => $riskCheck['reason'] ?? 'Sending blocked due to high risk',
                'risk_blocked' => true,
                'risk' => $riskCheck['risk'] ?? null,
            ];
        }

        $baseUrl = rtrim((string) config('whatsapp.base_url'), '/');
        $session = (string) config('whatsapp.session');
        $token = (string) config('whatsapp.token');
        $timeout = (int) config('whatsapp.timeout', 25);

        if ($baseUrl === '') {
            return [
                'success' => false,
                'status_code' => null,
                'response' => null,
                'data' => null,
                'error' => 'WhatsApp gateway base URL is not configured',
            ];
        }

        $normalizedPhone = $this->normalizePhone($phone);

        // Evolution API v2.3.7 compatible endpoints
        $payloads = [
            // Primary endpoint for Evolution API v2.3.7
            ['path' => "/message/sendText/{$session}", 'body' => ['number' => $normalizedPhone, 'text' => $message]],
            // Alternative endpoints for compatibility
            ['path' => "/api/{$session}/send-message", 'body' => ['phone' => $normalizedPhone, 'message' => $message, 'isGroup' => false]],
            ['path' => '/api/sendText', 'body' => ['session' => $session, 'phone' => $normalizedPhone, 'message' => $message]],
            ['path' => '/send', 'body' => ['phone' => $normalizedPhone, 'message' => $message]],
        ];

        foreach ($payloads as $candidate) {
            try {
                $request = Http::timeout($timeout)->acceptJson();
                if ($token !== '') {
                    $request = $request->withHeaders(['apikey' => $token]);
                }

                $response = $request->post($baseUrl.$candidate['path'], $candidate['body']);

                if ($response->successful()) {
                    // Log the message
                    WhatsappMessage::create([
                        'phone' => $phone,
                        'message' => $message,
                        'status' => 'sent',
                        'response' => $response->json(),
                        'sent_at' => now(),
                    ]);

                    return [
                        'success' => true,
                        'status_code' => $response->status(),
                        'response' => $response->body(),
                        'data' => $response->json(),
                        'error' => null,
                    ];
                }
            } catch (\Throwable $e) {
                Log::channel('whatsapp')->warning('WhatsApp send candidate failed', [
                    'phone' => $phone,
                    'path' => $candidate['path'],
                    'error' => $e->getMessage(),
                ]);
            }
        }

        // Log failed attempt
        WhatsappMessage::create([
            'phone' => $phone,
            'message' => $message,
            'status' => 'failed',
            'response' => ['error' => 'All configured WhatsApp gateway endpoints failed'],
        ]);

        return [
            'success' => false,
            'status_code' => null,
            'response' => null,
            'data' => null,
            'error' => 'All configured WhatsApp gateway endpoints failed',
        ];
    }

    public function sendByTemplate(string $phone, string $templateSlug, array $data = []): array
    {
        $template = WhatsappTemplate::where('slug', $templateSlug)->where('is_active', true)->first();

        if (!$template) {
            return [
                'success' => false,
                'error' => "Template not found or inactive: {$templateSlug}",
            ];
        }

        $message = $template->render($data);

        $result = $this->send($phone, $message);

        if ($result['success'] ?? false) {
            WhatsappMessage::where('phone', $phone)
                ->where('message', $message)
                ->latest()
                ->limit(1)
                ->update([
                    'template_slug' => $template->slug,
                    'template_data' => $data,
                ]);
        }

        return $result;
    }

    public function sendByEvent(string $event, string $phone, array $data = []): array
    {
        $template = WhatsappTemplate::forEvent($event)->first();

        if (!$template) {
            return [
                'success' => false,
                'error' => "No active template for event: {$event}",
            ];
        }

        if (!$template->auto_send) {
            return [
                'success' => false,
                'error' => "Template '{$template->slug}' has auto_send disabled",
            ];
        }

        return $this->sendByTemplate($phone, $template->slug, $data);
    }

    private function normalizePhone(string $phone): string
    {
        $normalized = preg_replace('/\D+/', '', $phone) ?? '';

        if (str_starts_with($normalized, '0')) {
            $normalized = '20' . ltrim($normalized, '0');
        }

        return $normalized;
    }
}
