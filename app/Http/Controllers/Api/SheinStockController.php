<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\SheinProduct;
use App\Services\SheinUrlParser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Real-time SHEIN stock check — fetched DIRECTLY from shein.com.
 *
 * Invoked ONLY when a customer opens a SHEIN-imported product page (not for
 * listing/category pages) so we don't hammer shein.com on every page view.
 * Results are cached a few minutes per product to keep server load low.
 *
 * The stored shein_url on the product is used but NEVER shown to customers.
 */
class SheinStockController extends Controller
{
    // Real browser user agents to appear as a normal visitor.
    private const USER_AGENTS = [
        'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36',
        'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.4 Safari/605.1.15',
        'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/125.0.0.0 Safari/537.36 Edg/125.0.0.0',
        'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/123.0.0.0 Safari/537.36',
    ];

    public function check(Request $request, string $slug)
    {
        $product = Product::where('slug', $slug)
            ->where('is_active', true)
            ->where('status', 'published')
            ->first();

        if (!$product) {
            return response()->json(['error' => 'Product not found'], 404);
        }

        $sheinUrl = $this->resolveSheinUrl($product);
        if (!$sheinUrl) {
            return response()->json([
                'is_shein' => false,
                'in_stock' => true,
                'message'  => 'Not a SHEIN product',
            ]);
        }

        $cacheKey = 'shein_stock_' . md5($sheinUrl);
        $data = Cache::remember($cacheKey, 180, function () use ($sheinUrl, $product) {
            return $this->fetchFromShein($sheinUrl, $product);
        });

        return response()->json($data);
    }

    /**
     * Get the shein.com product URL (stored, hidden from customers).
     */
    protected function resolveSheinUrl(Product $product): ?string
    {
        $sheinProduct = $product->sheinProduct ?? SheinProduct::where('id', $product->shein_product_id)->first();
        $url = $sheinProduct?->shein_url ?? null;

        return $url && str_contains($url, 'shein.com') ? $url : null;
    }

    /**
     * Fetch the shein.com product page and extract real-time stock + colors + sizes.
     */
    protected function fetchFromShein(string $sheinUrl, Product $product): array
    {
        try {
            $ua = self::USER_AGENTS[array_rand(self::USER_AGENTS)];
            $cookieId = bin2hex(random_bytes(8));

            $response = Http::timeout(20)
                ->withHeaders([
                    'User-Agent'      => $ua,
                    'Accept'          => 'text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,*/*;q=0.8',
                    'Accept-Language' => 'ar-SA,ar;q=0.9,en-US;q=0.8',
                    'Accept-Encoding' => 'gzip, deflate, br',
                    'Connection'      => 'keep-alive',
                    'Cookie'          => 'cookieId=' . $cookieId . '; sensorsdata2015jssdkcross=' . $cookieId,
                ])
                ->get($sheinUrl);

            if (!$response->successful()) {
                Log::warning('SHEIN page fetch failed', ['url' => $sheinUrl, 'status' => $response->status()]);
                return $this->fallback($product);
            }

            $html = $response->body();
            $parsed = $this->parseStock($html, $sheinUrl);

            if ($parsed === null) {
                Log::warning('SHEIN stock parse failed', ['url' => $sheinUrl]);
                return $this->fallback($product);
            }

            // Persist latest known status for offline/fallback use.
            if ($product->shein_product_id) {
                SheinProduct::where('id', $product->shein_product_id)->update([
                    'in_stock'       => $parsed['in_stock'],
                    'last_synced_at' => now(),
                ]);
            }

            return $parsed;
        } catch (\Throwable $e) {
            Log::warning('SHEIN realtime stock exception', ['url' => $sheinUrl, 'error' => $e->getMessage()]);
            return $this->fallback($product);
        }
    }

    /**
     * Extract stock / colors / sizes from the shein.com page HTML.
     * Shein embeds product data in <script> JSON blocks (Next.js / __INITIAL_STATE__).
     */
    protected function parseStock(string $html, string $sheinUrl): ?array
    {
        $scripts = [];
        if (preg_match_all('/<script[^>]*>(.*?)<\/script>/is', $html, $matches)) {
            $scripts = $matches[1];
        }

        foreach ($scripts as $script) {
            // Look for the big product state payload.
            if (!preg_match('/(__INITIAL_STATE__|window\.__([A-Z0-9_]+)__|"goodsInfo"|"productInfo"|"sellingPoint"|"color"|"size"|"stock"|"stockInfo")/i', $script)) {
                continue;
            }

            // Find JSON-like objects containing stock indicators.
            if (!preg_match('/(soldOut|outOfStock|isSoldOut|stockInfo|stockNum|goodsNumber|"stock")/i', $script)) {
                continue;
            }

            $result = $this->extractFromScript($script);
            if ($result !== null) {
                return $result;
            }
        }

        // Try to read an explicit "out of stock" / "sold out" wording from the page.
        $low = mb_strtolower(strip_tags($html));
        if (preg_match('/(sold\s*out|out\s*of\s*stock|نفذت\s*الكمية|غير\s*متوفر|أونلاين)/i', $low)) {
            return [
                'is_shein'   => true,
                'in_stock'   => false,
                'realtime'   => true,
                'colors'     => [],
                'sizes'      => [],
                'fetched_at' => now()->toIso8601String(),
                'message'    => 'غير متوفر حالياً (نفذت الكمية)',
            ];
        }

        return null;
    }

    /**
     * Pull stock + colors + sizes out of a single <script> block.
     */
    protected function extractFromScript(string $script): ?array
    {
        // Normalize assignment wrappers.
        $clean = preg_replace('/^(var|const|let|window\.[A-Za-z0-9_]+)\s*=\s*/', '', $script);
        $clean = trim($clean);
        if (str_ends_with($clean, ';')) {
            $clean = substr($clean, 0, -1);
        }

        $data = json_decode($clean, true);
        if (!is_array($data)) {
            return null;
        }

        $colors = [];
        $sizes = [];
        $inStock = true;

        // Walk the structure looking for goods info.
        $this->walk($data, function (array $node) use (&$colors, &$sizes, &$inStock) {
            if (isset($node['goodsInfo']) || isset($node['productInfo']) || isset($node['colorList']) || isset($node['sizeList'])) {
                $info = $node['goodsInfo'] ?? $node['productInfo'] ?? $node;

                if (isset($info['soldOut'])) {
                    $inStock = !$info['soldOut'];
                }
                if (isset($info['outOfStock'])) {
                    $inStock = !$info['outOfStock'];
                }
                if (isset($info['isSoldOut'])) {
                    $inStock = !$info['isSoldOut'];
                }

                foreach ($info['colorList'] ?? $node['colorList'] ?? [] as $c) {
                    $colors[] = [
                        'name'      => $c['name'] ?? $c['colorName'] ?? '',
                        'available' => !($c['soldOut'] ?? $c['isSoldOut'] ?? false),
                    ];
                }

                foreach ($info['sizeList'] ?? $node['sizeList'] ?? [] as $s) {
                    $sizes[] = [
                        'name'      => $s['name'] ?? $s['sizeName'] ?? '',
                        'available' => !($s['soldOut'] ?? $s['isSoldOut'] ?? false),
                    ];
                }
            }
        });

        return [
            'is_shein'   => true,
            'in_stock'   => $inStock,
            'realtime'   => true,
            'colors'     => $colors,
            'sizes'      => $sizes,
            'fetched_at' => now()->toIso8601String(),
            'message'    => $inStock ? 'متوفر حالياً على شي إن' : 'غير متوفر حالياً (نفذت الكمية)',
        ];
    }

    /**
     * Recursively scan a decoded structure for product state objects.
     */
    protected function walk($data, callable $hit, int $depth = 0): void
    {
        if ($depth > 12 || !is_array($data)) {
            return;
        }
        $hit($data);
        foreach ($data as $value) {
            if (is_array($value)) {
                $this->walk($value, $hit, $depth + 1);
            }
        }
    }

    /**
     * Fallback to the last locally known status if shein.com is unreachable.
     */
    protected function fallback(Product $product): array
    {
        $sheinProduct = $product->sheinProduct ?? SheinProduct::where('id', $product->shein_product_id)->first();
        return [
            'is_shein'   => true,
            'in_stock'   => $sheinProduct ? (bool) $sheinProduct->in_stock : true,
            'realtime'   => false,
            'colors'     => [],
            'sizes'      => [],
            'fetched_at' => now()->toIso8601String(),
            'message'    => 'استخدمنا آخر حالة معروفة للمخزون',
        ];
    }
}
