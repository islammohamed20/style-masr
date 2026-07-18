<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class EvolutionApiService
{
    protected string $baseUrl;
    protected ?string $apiKey;
    protected string $instance;

    public function __construct()
    {
        $this->baseUrl = rtrim(config('whatsapp.base_url', ''), '/');
        $this->apiKey = config('whatsapp.token');
        $this->instance = config('whatsapp.session', 'Master');
    }

    /**
     * Get connection status from Evolution API
     */
    public function getConnectionStatus(): array
    {
        try {
            // First try to get all instances and find the current one
            $instancesResponse = Http::timeout(10)
                ->withHeaders(['apikey' => $this->apiKey])
                ->get("{$this->baseUrl}/instance/fetchInstances");

            if ($instancesResponse->successful()) {
                $instances = $instancesResponse->json();
                $currentInstance = collect($instances)->firstWhere('name', $this->instance);

                if ($currentInstance) {
                    return [
                        'success' => true,
                        'data' => [
                            'state' => $currentInstance['connectionStatus'] ?? 'unknown',
                            'instance' => $currentInstance['name'] ?? $this->instance,
                            'ownerJid' => $currentInstance['ownerJid'] ?? null,
                            'profileName' => $currentInstance['profileName'] ?? null,
                            'connected' => ($currentInstance['connectionStatus'] ?? '') === 'open',
                        ],
                        'status_code' => $instancesResponse->status(),
                    ];
                }
            }

            return [
                'success' => false,
                'error' => 'Instance not found: ' . $this->instance,
                'status_code' => 404,
            ];
        } catch (\Throwable $e) {
            Log::channel('whatsapp')->error('Failed to get connection status', [
                'error' => $e->getMessage(),
                'instance' => $this->instance,
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
                'status_code' => null,
            ];
        }
    }

    /**
     * Get instance information
     */
    public function getInstanceInfo(): array
    {
        try {
            $response = Http::timeout(10)
                ->withHeaders(['apikey' => $this->apiKey])
                ->get("{$this->baseUrl}/instance/fetchInstances");

            if ($response->successful()) {
                $instances = $response->json();
                $currentInstance = collect($instances)->firstWhere('instance.name', $this->instance);

                return [
                    'success' => true,
                    'data' => $currentInstance,
                    'all_instances' => $instances,
                ];
            }

            return [
                'success' => false,
                'error' => $response->body(),
            ];
        } catch (\Throwable $e) {
            Log::channel('whatsapp')->error('Failed to get instance info', [
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Get QR code for connection
     */
    public function getQrCode(): array
    {
        try {
            $response = Http::timeout(10)
                ->withHeaders(['apikey' => $this->apiKey])
                ->get("{$this->baseUrl}/instance/connect/{$this->instance}");

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json(),
                ];
            }

            return [
                'success' => false,
                'error' => $response->body(),
            ];
        } catch (\Throwable $e) {
            Log::channel('whatsapp')->error('Failed to get QR code', [
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Check if instance is connected
     */
    public function isConnected(): bool
    {
        $status = $this->getConnectionStatus();
        return $status['success'] && ($status['data']['connected'] ?? false);
    }
}
