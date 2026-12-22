<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class OtCommerceService extends BaseService
{
    private ?string $apiKey;
    private string $baseUrl;
    private bool $useRapidApi;
    private ApiUsageService $apiUsageService;
    private ?int $lastStatusCode = null;
    private ?string $lastErrorMessage = null;

    public function __construct(ApiUsageService $apiUsageService)
    {
        $this->apiKey = config('services.otcommerce.api_key');
        $this->baseUrl = config('services.otcommerce.base_url') ?? 'https://api.otapi.net';
        $this->apiUsageService = $apiUsageService;
        
        // Auto-detect if using RapidAPI or direct OTCommerce
        $this->useRapidApi = str_contains($this->baseUrl, 'rapidapi.com');
    }

    public function getLastStatusCode(): ?int
    {
        return $this->lastStatusCode;
    }

    public function getLastErrorMessage(): ?string
    {
        return $this->lastErrorMessage;
    }

    /**
     * Search for Shein products
     *
     * @param string $keyword
     * @param array $filters
     * @return array|null
     */
    public function searchProducts(string $keyword = '', array $filters = []): ?array
    {
        if ($this->useRapidApi) {
            return $this->searchProductsRapidApi($keyword, $filters);
        }
        
        return $this->searchProductsDirect($keyword, $filters);
    }

    /**
     * Force clear search cache for given keyword and filters (call before re-syncing)
     */
    public function forceSearchRefresh(string $keyword, array $filters): void
    {
        $params = [
            'language'      => $filters['language'] ?? 'en',
            'framePosition' => $filters['framePosition'] ?? 0,
            'frameSize'     => $filters['frameSize'] ?? 50,
        ];
        if (!empty($keyword))             $params['ItemTitle']    = $keyword;
        if (!empty($filters['CategoryId'])) $params['CategoryId'] = $filters['CategoryId'];
        if (!empty($filters['OrderBy']))  $params['OrderBy']     = $filters['OrderBy'];

        $cacheKey = 'otcommerce_search_' . md5(json_encode($params));
        Cache::forget($cacheKey);
    }

    /**
     * Search products via RapidAPI
     */
    private function searchProductsRapidApi(string $keyword, array $filters): ?array
    {
        $params = [
            'language' => $filters['language'] ?? 'en',
            'framePosition' => $filters['framePosition'] ?? 0,
            'frameSize' => $filters['frameSize'] ?? 50,
        ];

        if (!empty($keyword)) {
            $params['ItemTitle'] = $keyword;
        }

        if (!empty($filters['CategoryId'])) {
            $params['CategoryId'] = $filters['CategoryId'];
        }

        if (!empty($filters['OrderBy'])) {
            $params['OrderBy'] = $filters['OrderBy'];
        }

        if (!empty($filters['MinPrice'])) {
            $params['MinPrice'] = $filters['MinPrice'];
        }

        if (!empty($filters['MaxPrice'])) {
            $params['MaxPrice'] = $filters['MaxPrice'];
        }

        $cacheKey = 'otcommerce_search_' . md5(json_encode($params));
        
        // Check if cache exists - return without logging
        $cached = Cache::get($cacheKey);
        if ($cached !== null) {
            return $cached;
        }
        
        // Cache miss - make actual API call (will be logged in makeRequest)
        return Cache::remember($cacheKey, 1800, function () use ($params) {
            return $this->makeRequest('BatchSearchItemsFrame', $params);
        });
    }

    /**
     * Search products via Direct OTCommerce API
     */
    private function searchProductsDirect(string $keyword, array $filters): ?array
    {
        $xmlParams = '<SearchItemsParameters>';
        
        if (!empty($keyword)) {
            $xmlParams .= '<ItemTitle>' . htmlspecialchars($keyword) . '</ItemTitle>';
        }
        
        if (!empty($filters['CategoryId'])) {
            $xmlParams .= '<CategoryId>' . htmlspecialchars($filters['CategoryId']) . '</CategoryId>';
        }
        
        if (!empty($filters['MinPrice'])) {
            $xmlParams .= '<MinPrice>' . $filters['MinPrice'] . '</MinPrice>';
        }
        
        if (!empty($filters['MaxPrice'])) {
            $xmlParams .= '<MaxPrice>' . $filters['MaxPrice'] . '</MaxPrice>';
        }
        
        $xmlParams .= '</SearchItemsParameters>';
        
        $params = [
            'language' => $filters['language'] ?? 'en',
            'sessionId' => 'godMode',
            'framePosition' => $filters['framePosition'] ?? 0,
            'frameSize' => $filters['frameSize'] ?? 50,
            'blockList' => '',
            'xmlParameters' => $xmlParams,
        ];

        $cacheKey = 'otcommerce_search_' . md5(json_encode($params));
        
        // Check if cache exists - return without logging
        $cached = Cache::get($cacheKey);
        if ($cached !== null) {
            return $cached;
        }
        
        // Cache miss - make actual API call (will be logged in makeRequest)
        return Cache::remember($cacheKey, 1800, function () use ($params) {
            $response = $this->makeRequest('BatchSearchItemsFrame', $params);
            return $this->normalizeSearchResponse($response);
        });
    }

    /**
     * Get full catalog
     *
     * @return array|null
     */
    public function getCatalog(): ?array
    {
        if ($this->useRapidApi) {
            return Cache::remember('otcommerce_catalog', 3600, function () {
                return $this->makeRequest('GetBriefCatalog');
            });
        }
        
        // Direct API doesn't provide catalog in the same way
        // Return empty array for now
        return ['data' => []];
    }

    /**
     * Get item full information
     *
     * @param string $itemId
     * @param string $language
     * @return array|null
     */
    public function getItemFullInfo(string $itemId, string $language = 'en'): ?array
    {
        if ($this->useRapidApi) {
            $params = [
                'itemId' => $itemId,
                'language' => $language,
            ];

            $cacheKey = 'otcommerce_item_' . $itemId . '_' . $language;
            
            return Cache::remember($cacheKey, 3600, function () use ($params) {
                return $this->makeRequest('BatchGetItemFullInfo', $params);
            });
        }
        
        return $this->getItemFullInfoDirect($itemId, $language);
    }
    
    /**
     * Get item full info via Direct API
     */
    private function getItemFullInfoDirect(string $itemId, string $language): ?array
    {
        $params = [
            'itemId' => $itemId,
            'language' => $language,
            'sessionId' => 'godMode',
        ];

        $cacheKey = 'otcommerce_item_' . $itemId . '_' . $language;
        
        return Cache::remember($cacheKey, 3600, function () use ($params) {
            $response = $this->makeRequest('GetItemFullInfo', $params);
            return $this->normalizeItemFullInfoResponse($response);
        });
    }

    /**
     * Get item reviews
     *
     * @param string $itemId
     * @param string $language
     * @param int $framePosition
     * @param int $frameSize
     * @return array|null
     */
    public function getItemReviews(string $itemId, string $language = 'en', int $framePosition = 0, int $frameSize = 50): ?array
    {
        if ($this->useRapidApi) {
            $params = [
                'itemId' => $itemId,
                'language' => $language,
                'framePosition' => $framePosition,
                'frameSize' => $frameSize,
            ];

            $cacheKey = 'otcommerce_reviews_' . $itemId . '_' . $framePosition;
            
            return Cache::remember($cacheKey, 3600, function () use ($params) {
                return $this->makeRequest('SearchItemReviews', $params);
            });
        }
        
        // Direct API - reviews not available easily
        return ['comments' => []];
    }

    /**
     * Get item full info by SHEIN URL
     *
     * @param string $url
     * @param string $language
     * @return array|null
     */
    public function getItemByUrl(string $url, string $language = 'en'): ?array
    {
        $goodsId = \App\Services\SheinUrlParser::extractGoodsId($url);
        
        if (!$goodsId) {
            Log::error('Could not extract goods_id from URL: ' . $url);
            return null;
        }

        return $this->getItemFullInfo($goodsId, $language);
    }

    /**
     * Get products by SHEIN category URL
     *
     * @param string $url
     * @param string $language
     * @param int $framePosition
     * @param int $frameSize
     * @return array|null
     */
    public function getProductsByCategoryUrl(string $url, string $language = 'en', int $framePosition = 0, int $frameSize = 50): ?array
    {
        $categoryId = SheinUrlParser::toOtCommerceCategoryId($url);

        if (!$categoryId) {
            Log::error('Could not extract category_id from URL: ' . $url);
            return null;
        }

        return $this->searchProducts('', [
            'language' => $language,
            'CategoryId' => $categoryId,
            'framePosition' => $framePosition,
            'frameSize' => $frameSize,
        ]);
    }

    /**
     * Get category tree from SHEIN
     *
     * @param string $language
     * @return array|null
     */
    public function getCategoryTree(string $language = 'en'): ?array
    {
        if ($this->useRapidApi) {
            $params = [
                'language' => $language,
            ];

            $cacheKey = 'otcommerce_category_tree_' . $language;
            
            return Cache::remember($cacheKey, 3600, function () use ($params) {
                return $this->makeRequest('GetCategoryTree', $params);
            });
        }
        
        // Direct API - try to get categories
        return Cache::remember('otcommerce_categories', 3600, function () {
            $response = $this->makeRequest('GetCategoryList', []);
            return $response['Result'] ?? [];
        });
    }

    /**
     * Make API request to OTCommerce
     *
     * @param string $endpoint
     * @param array $params
     * @return array|null
     */
    private function makeRequest(string $endpoint, array $params = []): ?array
    {
        $this->lastStatusCode = null;
        $this->lastErrorMessage = null;

        if (empty($this->apiKey)) {
            Log::error('OTCommerce API Key is not configured');
            $this->lastErrorMessage = 'OTCommerce API key is not configured';
            return null;
        }

        $startTime = microtime(true);
        $success = false;
        $statusCode = null;
        $errorMessage = null;

        try {
            if ($this->useRapidApi) {
                // RapidAPI headers
                $response = Http::timeout(30)
                    ->withHeaders([
                        'X-RapidAPI-Key' => $this->apiKey,
                        'X-RapidAPI-Host' => 'otapi-shein.p.rapidapi.com',
                    ])
                    ->get($this->baseUrl . '/' . $endpoint, $params);
            } else {
                // Direct OTCommerce API - add InstanceKey to params
                $params['InstanceKey'] = $this->apiKey;
                $response = Http::timeout(30)
                    ->withHeaders(['Accept' => 'application/json'])
                    ->get($this->baseUrl . '/' . $endpoint, $params);
            }

            $responseTime = (microtime(true) - $startTime) * 1000;
            $statusCode = $response->status();

            if ($response->successful()) {
                $success = true;
                
                // Log successful API call
                $this->apiUsageService->logRequest([
                    'endpoint' => $endpoint,
                    'method' => 'GET',
                    'parameters' => $params,
                    'response_time' => round($responseTime, 2),
                    'success' => true,
                    'status_code' => $statusCode,
                    'cache_hit' => false,
                ]);

                return $response->json();
            }

            $errorMessage = $response->body();
            $this->lastStatusCode = $statusCode;
            $this->lastErrorMessage = $errorMessage;
            
            // Log failed API call
            $this->apiUsageService->logRequest([
                'endpoint' => $endpoint,
                'method' => 'GET',
                'parameters' => $params,
                'response_time' => round($responseTime, 2),
                'success' => false,
                'status_code' => $statusCode,
                'error_message' => substr($errorMessage, 0, 500),
                'cache_hit' => false,
            ]);

            Log::warning('OTCommerce API request failed', [
                'endpoint' => $endpoint,
                'status' => $statusCode,
                'response' => $errorMessage,
            ]);

            return null;
        } catch (\Exception $e) {
            $responseTime = (microtime(true) - $startTime) * 1000;
            $errorMessage = $e->getMessage();
            $this->lastStatusCode = null;
            $this->lastErrorMessage = $errorMessage;
            
            // Log exception
            $this->apiUsageService->logRequest([
                'endpoint' => $endpoint,
                'method' => 'GET',
                'parameters' => $params,
                'response_time' => round($responseTime, 2),
                'success' => false,
                'status_code' => null,
                'error_message' => substr($errorMessage, 0, 500),
                'cache_hit' => false,
            ]);

            Log::error('OTCommerce API exception', [
                'endpoint' => $endpoint,
                'message' => $errorMessage,
                'trace' => $e->getTraceAsString(),
            ]);

            return null;
        }
    }

    /**
     * Clear cache for specific item
     *
     * @param string $itemId
     * @return void
     */
    public function clearItemCache(string $itemId): void
    {
        Cache::forget('otcommerce_item_' . $itemId . '_en');
        Cache::forget('otcommerce_item_' . $itemId . '_ar');
    }

    /**
     * Clear all cache
     *
     * @return void
     */
    public function clearAllCache(): void
    {
        Cache::forget('otcommerce_catalog');
    }

    /**
     * Normalize search response from Direct API to RapidAPI format
     *
     * @param array|null $response
     * @return array|null
     */
    private function normalizeSearchResponse(?array $response): ?array
    {
        if (!$response) {
            $this->lastErrorMessage = 'Empty response from direct OTCommerce API';
            return null;
        }

        if (($response['ErrorCode'] ?? null) !== 'Ok') {
            $this->lastErrorMessage = trim(($response['ErrorCode'] ?? 'Unknown') . ': ' . ($response['ErrorDescription'] ?? ''));
            return null;
        }

        $items = $response['Result']['Items']['Items']['Content'] ?? [];
        
        $normalized = [
            'data' => []
        ];

        foreach ($items as $item) {
            $normalized['data'][] = [
                'goods_id' => $item['Id'] ?? '',
                'goods_name' => $item['Title'] ?? '',
                'goods_img' => $item['MainPictureUrl'] ?? '',
                'sale_price' => [
                    'amount' => $item['Price']['PromoPrice'] ?? $item['Price']['OriginalPrice'] ?? 0,
                    'currency' => 'SAR',
                ],
                'retail_price' => [
                    'amount' => $item['Price']['OriginalPrice'] ?? 0,
                    'currency' => 'SAR',
                ],
                'stock' => (int) ($item['Stock'] ?? $item['StockQuantity'] ?? 0),
                'out_of_stock' => ($item['OutOfStock'] ?? false) === true || ($item['IsAvailable'] ?? true) === false,
                'comment_num' => 0,
                'comment_rank_average' => 0,
            ];
        }

        return $normalized;
    }

    /**
     * Normalize item full info response from Direct API to RapidAPI format
     *
     * @param array|null $response
     * @return array|null
     */
    private function normalizeItemFullInfoResponse(?array $response): ?array
    {
        if (!$response) {
            $this->lastErrorMessage = 'Empty response from direct OTCommerce API';
            return null;
        }

        if (($response['ErrorCode'] ?? null) !== 'Ok') {
            $this->lastErrorMessage = trim(($response['ErrorCode'] ?? 'Unknown') . ': ' . ($response['ErrorDescription'] ?? ''));
            return null;
        }

        $item = $response['OtapiItemFullInfo'] ?? null;
        if (!$item) {
            return null;
        }

        // Extract colors from attributes
        $colors = [];
        foreach ($item['Attributes'] ?? [] as $attr) {
            if (($attr['PropertyName'] === 'اللون' || $attr['OriginalPropertyName'] === 'Color') && isset($attr['Value'])) {
                $colors[] = [
                    'name' => $attr['Value'],
                    'original_name' => $attr['OriginalValue'] ?? $attr['Value'],
                    'image' => $attr['ImageUrl'] ?? '',
                    'mini_image' => $attr['MiniImageUrl'] ?? '',
                ];
            }
        }

        return [
            'info' => [
                'goods_id' => $item['Id'] ?? '',
                'goods_name' => $item['Title'] ?? '',
                'goods_img' => $item['MainPictureUrl'] ?? '',
                'goods_url' => $item['ExternalItemUrl'] ?? $item['TaobaoItemUrl'] ?? '',
                'colors' => $colors,
                'sale_price' => [
                    'amount' => $item['Price']['PromoPrice'] ?? $item['Price']['OriginalPrice'] ?? 0,
                    'currency' => 'SAR',
                ],
                'retail_price' => [
                    'amount' => $item['Price']['OriginalPrice'] ?? 0,
                    'currency' => 'SAR',
                ],
                'stock' => (int) ($item['Stock'] ?? $item['StockQuantity'] ?? 0),
                'out_of_stock' => ($item['OutOfStock'] ?? false) === true || ($item['IsAvailable'] ?? true) === false,
                'comment_num' => 0,
                'comment_rank_average' => 0,
            ],
            'detail' => [
                'goods_desc' => strip_tags($item['Description'] ?? ''),
                'goods_imgs' => array_map(function($pic) {
                    return [
                        'origin_image' => $pic['Url'] ?? '',
                        'thumbnail' => $pic['Small']['Url'] ?? '',
                    ];
                }, $item['Pictures'] ?? []),
                'productDetails' => [], // Not available in direct API
            ],
        ];
    }
}
