<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\AttributeValue;
use App\Models\ReqableTraffic;
use App\Models\SheinProduct;
use App\Models\SheinSyncBatch;
use App\Models\SheinSyncSetting;
use App\Services\ImageService;
use App\Services\SheinProductSyncService;
use App\Services\SheinBatchStockSyncService;
use App\Services\OtCommerceService;
use App\Helpers\SheinPriceHelper;
use App\Jobs\SyncSheinStockBatch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class SheinSyncController extends Controller
{
    /** Cache category keyword / shein_category_id maps to avoid N+1 queries while normalizing many products. */
    protected static ?array $categoryKeywordMap = null;
    protected static ?array $sheinCategoryIdMap = null;

    public function __construct(
        protected ImageService $imageService,
        protected SheinProductSyncService $sheinSyncService,
        protected OtCommerceService $otCommerce
    ) {}

    public function index(Request $request)
    {
        // Get sync settings for price conversion
        $settings = SheinSyncSetting::getSettings();

        // Get categories for filter - all active categories
        $categories = Category::where('is_active', true)
            ->orderBy('name_ar')
            ->get();

        // Categories that have SHEIN products imported (via Traffic or direct fetch)
        $sheinCategoryIds = Product::where('sku', 'like', 'SHEIN-%')
            ->whereNotNull('category_id')
            ->distinct()
            ->pluck('category_id')
            ->toArray();

        // Also include categories with SheIn config fields set
        $configuredCats = Category::where(function ($q) {
                $q->whereNotNull('shein_url')
                  ->orWhere('shein_category_id', '!=', '')
                  ->orWhere('shein_fetch_method', '!=', 'none')
                  ->orWhere('traffic_auto_import', true)
                  ->orWhere('traffic_keywords', '!=', '');
            })
            ->pluck('id')
            ->toArray();

        $allCatIds = array_unique(array_merge($sheinCategoryIds, $configuredCats));

        $sheinCategories = Category::whereIn('id', $allCatIds)
            ->with('parent')
            ->orderBy('name_ar')
            ->get(['id', 'name_ar', 'slug', 'parent_id', 'order', 'shein_url', 'shein_category_id', 'shein_fetch_method']);

        // Attach product counts
        foreach ($sheinCategories as $cat) {
            $cat->fetched_count = Product::where('category_id', $cat->id)->where('sku', 'like', 'SHEIN-%')->count();
            $cat->stored_count = $cat->fetched_count;
        }

        return view('admin.shein.index', compact(
            'categories',
            'sheinCategories',
            'settings'
        ));
    }

    /**
     * BrightData batch stock sync — monitoring page.
     */
    public function brightdataSync(Request $request)
    {
        $totalShein = Product::where('sku', 'like', 'SHEIN-%')->count();
        $inStock    = SheinProduct::where('in_stock', true)->count();
        $outOfStock = SheinProduct::where('in_stock', false)->count();
        $neverSynced = Product::where('sku', 'like', 'SHEIN-%')
            ->whereNull('extra_data->last_stock_sync')
            ->count();

        $batches = SheinSyncBatch::latest()->take(10)->get();

        return view('admin.shein.brightdata-sync', compact(
            'totalShein',
            'inStock',
            'outOfStock',
            'neverSynced',
            'batches'
        ));
    }

    /**
     * Start a new batch sync (dispatches jobs to the queue).
     */
    public function startBrightdataSync(Request $request)
    {
        $force     = (bool) $request->input('force', false);
        $batchSize = (int) $request->input('batch_size', 20);
        $batchSize = max(1, min(100, $batchSize));

        $service = app(SheinBatchStockSyncService::class);
        $productIds = $service->productQuery($force)->pluck('id')->toArray();

        if (empty($productIds)) {
            return back()->with('info', 'لا توجد منتجات تحتاج إلى مزامنة حالياً.');
        }

        $batch = SheinSyncBatch::create([
            'status'     => 'running',
            'total'      => count($productIds),
            'batch_size' => $batchSize,
            'force'      => $force,
            'started_at' => now(),
        ]);

        // Each job processes a chunk of $batchSize products in a single loop,
        // so a handful of workers can drain thousands of products quickly.
        $chunks = array_chunk($productIds, $batchSize);
        foreach ($chunks as $chunk) {
            SyncSheinStockBatch::dispatch($batch->id, $chunk, count($chunk));
        }

        return redirect()->route('control-style.shein.brightdata-sync')
            ->with('success', "تم تشغيل المزامنة لـ {$batch->total} منتجاً.");
    }

    /**
     * Stop the currently running batch sync (cancel + clear pending jobs).
     */
    public function stopBrightdataSync(Request $request)
    {
        $batch = SheinSyncBatch::where('status', 'running')->latest()->first();

        if (!$batch) {
            return back()->with('info', 'لا توجد مزامنة قيد التشغيل لإيقافها.');
        }

        // Mark the batch as cancelled so running jobs bail out early.
        $batch->status = 'cancelled';
        $batch->finished_at = now();
        $batch->saveQuietly();

        // Remove any queued jobs so nothing else gets processed.
        // Pending SHEIN jobs will observe the cancelled batch and exit. Keep
        // the shared jobs table intact because it may contain unrelated work.

        return redirect()->route('control-style.shein.brightdata-sync')
            ->with('warning', 'تم إيقاف المزامنة وإلغاء المهام المتبقية.');
    }

    /**
     * Live status endpoint (polled by the page).
     */
    public function brightdataSyncStatus(Request $request)
    {
        $batch = SheinSyncBatch::latest()->first();

        if (!$batch) {
            return response()->json([
                'has_batch' => false,
                'counts'    => [
                    'total'       => Product::where('sku', 'like', 'SHEIN-%')->count(),
                    'in_stock'    => SheinProduct::where('in_stock', true)->count(),
                    'out_of_stock'=> SheinProduct::where('in_stock', false)->count(),
                    'never_synced'=> Product::where('sku', 'like', 'SHEIN-%')
                                        ->whereNull('extra_data->last_stock_sync')->count(),
                ],
            ]);
        }

        return response()->json([
            'has_batch' => true,
            'batch'     => [
                'id'         => $batch->id,
                'status'     => $batch->status,
                'total'      => $batch->total,
                'processed'  => $batch->processed,
                'succeeded'  => $batch->succeeded,
                'failed'     => $batch->failed,
                'skipped'    => $batch->skipped,
                'progress'   => $batch->total > 0
                    ? round(($batch->processed / $batch->total) * 100) : 0,
                'errors'     => $batch->errors,
                'started_at' => $batch->started_at?->toIso8601String(),
                'finished_at'=> $batch->finished_at?->toIso8601String(),
            ],
            'counts' => [
                'total'        => Product::where('sku', 'like', 'SHEIN-%')->count(),
                'in_stock'     => SheinProduct::where('in_stock', true)->count(),
                'out_of_stock' => SheinProduct::where('in_stock', false)->count(),
                'never_synced' => Product::where('sku', 'like', 'SHEIN-%')
                                        ->whereNull('extra_data->last_stock_sync')->count(),
            ],
        ]);
    }

    /**
     * Sync a single product immediately (via BrightData).
     */
    public function brightdataSyncSingle(Request $request, Product $product)
    {
        $service = app(SheinBatchStockSyncService::class);
        $sheinUrl = $service->resolveSheinUrl($product);

        if (!$sheinUrl) {
            return back()->with('error', 'تعذّر تحديد رابط منتج SHEIN.');
        }

        $parsed = $service->fetchFromShein($sheinUrl);
        if ($parsed === null) {
            return back()->with('error', 'فشل تحليل بيانات المنتج من BrightData.');
        }

        $service->persistStock($product, $parsed);
        $service->markSynced($product);

        return back()->with('success', "تمت مزامنة المنتج #{$product->id} عبر BrightData.");
    }

    /**
     * Show SHEIN categories
     */
    public function showCategories()
    {
        try {
            $categories = $this->otCommerce->getCategoryTree('ar');
            
            return view('admin.shein.categories', compact('categories'));
        } catch (\Exception $e) {
            return back()->with('error', 'حدث خطأ في جلب التصنيفات');
        }
    }

    /**
     * Sync usage from OTCommerce billing page
     */
    public function syncOtCommerceUsage()
    {
        try {
            // Fetch the billing page
            $response = Http::timeout(30)->get('https://account.otcommerce.com/page/billing?id=41859');

            if (!$response->successful()) {
                return response()->json([
                    'success' => false,
                    'message' => '┘╪┤┘ ╪د┘╪د╪ز╪╡╪د┘ ╪ذ╪╡┘╪ص╪ر ╪د┘┘╪د╪ز┘ê╪▒╪ر'
                ]);
            }

            $html = $response->body();

            // Try multiple patterns to extract remaining calls
            $patterns = [
                '/data-field-selector="remaining_calls:"\s*[^>]*>([^<]+)</i',
                '/remaining_calls[:\s]*([0-9]+)/i',
                '/╪د┘╪╖┘╪ذ╪د╪ز ╪د┘┘à╪ز╪ذ┘é┘è╪ر[:\s]*([0-9]+)/i',
                '/remaining[^0-9]*([0-9]+)/i',
            ];

            $remainingCalls = null;

            foreach ($patterns as $pattern) {
                if (preg_match($pattern, $html, $matches)) {
                    $remainingCalls = (int) preg_replace('/[^0-9]/', '', $matches[1]);
                    if ($remainingCalls > 0) {
                        break;
                    }
                }
            }

            if ($remainingCalls === null || $remainingCalls === 0) {
                // Try to find any number that looks like remaining calls (between 0-300)
                if (preg_match_all('/\b([0-9]{1,3})\b/', $html, $numbers)) {
                    // Look for numbers that could be remaining calls (0-300)
                    foreach ($numbers[1] as $num) {
                        $n = (int) $num;
                        if ($n >= 0 && $n <= 300) {
                            $remainingCalls = $n;
                            break;
                        }
                    }
                }
            }

            if ($remainingCalls !== null && $remainingCalls > 0) {
                // Store in cache
                Cache::put('otcommerce_remaining_calls', $remainingCalls, now()->addHours(1));
                
                // Get local remaining
                $apiUsageService = app(\App\Services\ApiUsageService::class);
                $localRemaining = $apiUsageService->getRemainingCalls(300);
                
                $difference = abs($remainingCalls - $localRemaining);
                
                return response()->json([
                    'success' => true,
                    'otcommerce_remaining' => $remainingCalls,
                    'local_remaining' => $localRemaining,
                    'difference' => $difference,
                    'match' => $difference === 0
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => '┘┘à ┘è╪ز┘à ╪د┘╪╣╪س┘ê╪▒ ╪╣┘┘ë ╪ذ┘è╪د┘╪د╪ز ╪د┘╪د╪│╪ز╪«╪»╪د┘à ┘┘è ╪د┘╪╡┘╪ص╪ر. ┘é╪» ╪ز╪ز╪╖┘╪ذ ╪د┘╪╡┘╪ص╪ر ╪ز╪│╪ش┘è┘ ╪»╪«┘ê┘.'
            ]);

        } catch (\Exception $e) {
            \Log::error('OTCommerce sync error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => '╪ص╪»╪س ╪«╪╖╪ث: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Realtime logs stream for admin/shein screen — focused on Traffic operations.
     * Uses tail to avoid loading multi-megabyte log files into memory.
     */
    public function logsStream(Request $request)
    {
        $lines = max(10, min((int) $request->input('lines', 40), 200));

        // Build logs from traffic activity log file + laravel.log
        $trafficLogPath = storage_path('logs/traffic.log');
        $logPath = storage_path('logs/laravel.log');
        $logs = [];

        $pushLogs = function (array $sourceLines) use (&$logs): void {
            foreach ($sourceLines as $line) {
                $line = trim($line);
                if ($line === '') {
                    continue;
                }

                $timestamp = 0;
                if (preg_match('/^\[(.*?)\]/', $line, $m)) {
                    $timestamp = strtotime($m[1]) ?: 0;
                }

                $logs[] = [
                    'timestamp' => $timestamp,
                    'line' => $line,
                ];
            }
        };

        // Read last N lines from traffic log (avoid loading the whole file)
        $trafficLines = $this->tailFile($trafficLogPath, $lines * 2);
        $pushLogs($trafficLines);

        // Read last N lines from laravel.log then filter in-memory
        $laravelLines = $this->tailFile($logPath, $lines * 3);
        $filtered = array_values(array_filter($laravelLines, function ($line) {
            $l = mb_strtolower($line);
            return str_contains($l, 'traffic')
                || str_contains($l, 'reqable')
                || str_contains($l, 'import')
                || str_contains($l, 'shein');
        }));
        $pushLogs($filtered);

        usort($logs, function (array $a, array $b) {
            return $b['timestamp'] <=> $a['timestamp'];
        });

        $logs = array_map(static fn (array $entry) => $entry['line'], $logs);

        // If no logs, show system message
        if (empty($logs)) {
            $logs = ['[' . now()->toDateTimeString() . '] [SYSTEM] لا توجد أحداث Traffic بعد. تصفح منتجات SHEIN على التابلت لبدء استقبال البيانات.'];
        }

        // Keep only the newest N lines at the top of the stream.
        $logs = array_slice($logs, 0, $lines);

        return response()->json([
            'success' => true,
            'logs' => $logs,
            'cursor' => count($logs),
            'updated_at' => now()->toDateTimeString(),
        ]);
    }

    /**
     * Read the last N lines from a file without loading the whole file.
     * Falls back to a full read on systems without the tail command.
     */
    protected function tailFile(string $path, int $lines): array
    {
        $lines = max(1, $lines);

        if (!File::exists($path)) {
            return [];
        }

        $output = [];
        $command = 'tail -n ' . escapeshellarg($lines) . ' ' . escapeshellarg($path) . ' 2>/dev/null';
        exec($command, $output, $returnCode);

        if ($returnCode === 0) {
            return $output;
        }

        // Fallback: limited full read (acceptable for small files)
        $content = File::get($path);
        $allLines = preg_split("/\r\n|\n|\r/", $content);

        return array_slice(array_values(array_filter($allLines)), -$lines);
    }

    /**
     * Show products for a specific category
     */
    public function categoryProducts(Category $category)
    {
        $query = SheinProduct::where('category_id', $category->id)
            ->with('category');

        if (request('search')) {
            $search = request('search');
            $query->where(function ($q) use ($search) {
                $q->where('name_ar', 'like', "%{$search}%")
                    ->orWhere('name_en', 'like', "%{$search}%")
                    ->orWhere('shein_item_id', 'like', "%{$search}%");
            });
        }

        if (request('status') === 'active') {
            $query->where('is_active', true);
        } elseif (request('status') === 'inactive') {
            $query->where('is_active', false);
        }

        if (request('stock') === 'in_stock') {
            $query->where('in_stock', true);
        } elseif (request('stock') === 'out_of_stock') {
            $query->where('in_stock', false);
        }

        $products = $query->latest()->paginate(50)->withQueryString();

        return view('admin.shein.category-products', compact('category', 'products'));
    }

    /**
     * Sync products for a category
     */
    public function syncCategory(Request $request, Category $category)
    {
        $request->validate([
            'limit' => 'nullable|integer|min:1|max:200',
        ]);

        // Use the new command to fetch from SHEIN category URL
        if ($category->shein_category_url) {
            \Illuminate\Support\Facades\Artisan::call('shein:fetch-category', [
                'categoryId' => $category->id,
            ]);

            $output = \Illuminate\Support\Facades\Artisan::output();
            \Log::info('shein:fetch-category output', ['category' => $category->name_ar, 'output' => $output]);

            $imported = 0;
            $skipped = 0;
            $skippedCategory = 0;

            if (preg_match('/Imported:\s*(\d+)/', $output, $m)) {
                $imported = (int) $m[1];
            }
            if (preg_match('/Skipped \(not on SHEIN\):\s*(\d+)/', $output, $m)) {
                $skipped = (int) $m[1];
            }
            if (preg_match('/Skipped \(wrong category\):\s*(\d+)/', $output, $m)) {
                $skippedCategory = (int) $m[1];
            }

            if ($imported === 0) {
                $message = 'لم يتم جلب أي منتجات لتصنيف «' . $category->name_ar . '».';
                if (str_contains($output, 'No products found')) {
                    $message .= ' تحقق من رابط تصنيف شي إن أو جرّب رابط تصنيف أبسط (مثل Bags-Luggage-c-3637).';
                } elseif ($skipped > 0 || $skippedCategory > 0) {
                    $message .= " تم تخطي {$skipped} غير موجود على شي إن و {$skippedCategory} خارج التصنيف.";
                }

                return back()->with('error', $message);
            }

            return back()->with(
                'success',
                "تم جلب {$imported} منتج لتصنيف «{$category->name_ar}»" .
                ($skipped + $skippedCategory > 0 ? " (تم تخطي " . ($skipped + $skippedCategory) . ")" : '')
            );
        }

        // Fallback to old sync service
        $limit = $request->input('limit', $category->shein_fetch_limit ?? 50);
        $result = $this->sheinSyncService->syncCategory($category, $limit);

        if ($result['success']) {
            return back()->with('success', $result['message']);
        }

        return back()->with('error', $result['message']);
    }

    /**
     * Clear all products from a category
     */
    public function clearCategoryProducts(Category $category)
    {
        $count = Product::where('category_id', $category->id)->where('sku', 'like', 'SHEIN-%')->count();
        
        if ($count === 0) {
            return back()->with('warning', 'لا توجد منتجات لحذفها في هذا التصنيف');
        }
        
        Product::where('category_id', $category->id)->where('sku', 'like', 'SHEIN-%')->delete();
        
        return back()->with('success', "تم مسح {$count} منتج من التصنيف بنجاح");
    }

    /**
     * Check stock status for a product
     */
    public function checkStock(SheinProduct $product)
    {
        $result = $this->sheinSyncService->checkStockStatus($product);

        if ($result['success']) {
            return response()->json([
                'success' => true,
                'in_stock' => $result['in_stock'],
                'stock_quantity' => $result['stock_quantity'],
                'message' => $result['in_stock'] ? '╪د┘┘à╪«╪▓┘ê┘ ┘à╪ز╪د╪ص' : '╪║┘è╪▒ ┘à╪ز╪د╪ص ┘┘è ╪د┘┘à╪«╪▓┘ê┘',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => $result['message'],
        ], 500);
    }

    /**
     * SHEIN Sync Settings page
     */
    public function settings()
    {
        $settings = SheinSyncSetting::getSettings();

        return view('admin.shein.settings', compact('settings'));
    }

    /**
     * Update SHEIN Sync settings
     */
    public function updateSettings(Request $request)
    {
        $request->validate([
            'sar_to_egp_rate' => 'required|numeric|min:0',
            'markup_percentage' => 'required|numeric|min:0|max:100',
            'auto_sync' => 'boolean',
            'sync_interval_hours' => 'required|integer|min:1|max:720',
        ]);

        $settings = SheinSyncSetting::getSettings();
        $settings->update($request->all());

        // Recalculate all product prices
        $this->recalculateAllPrices($settings);

        return back()->with('success', '╪ز┘à ╪ز╪ص╪»┘è╪س ╪ح╪╣╪»╪د╪»╪د╪ز SHEIN Sync ╪ذ┘╪ش╪د╪ص');
    }

    /**
     * Update exchange rate from API
     */
    public function updateExchangeRate()
    {
        $currencyService = app(\App\Services\CurrencyExchangeService::class);
        $rate = $currencyService->getSarToEgpRate();
        
        if ($rate === null) {
            return response()->json([
                'success' => false,
                'message' => 'فشل جلب سعر الصرف من API'
            ]);
        }
        
        $settings = \App\Models\SheinSyncSetting::first();
        if ($settings) {
            $settings->update(['sar_to_egp_rate' => $rate]);
        }
        
        return response()->json([
            'success' => true,
            'rate' => number_format($rate, 4)
        ]);
    }

    /**
     * Recalculate all product prices based on new settings
     */
    protected function recalculateAllPrices(SheinSyncSetting $settings): void
    {
        SheinProduct::chunk(100, function ($products) use ($settings) {
            foreach ($products as $product) {
                $newPriceEgp = $settings->calculatePriceEgp(
                    $product->original_price,
                    $product->original_currency
                );
                $product->update(['price_egp' => $newPriceEgp]);
            }
        });
    }

    public function show(SheinProduct $sheinProduct)
    {
        $sheinProduct->load('category', 'product');
        $categories = Category::where('is_active', true)->orderBy('name_ar')->get(['id', 'name_ar']);

        return view('admin.shein.show', compact('sheinProduct', 'categories'));
    }

    public function updateStatus(Request $request, SheinProduct $sheinProduct)
    {
        $request->validate([
            'status' => 'required|in:pending,selected,imported,skipped',
        ]);

        $sheinProduct->update(['status' => $request->status]);

        return back()->with('success', '╪ز┘à ╪ز╪ص╪»┘è╪س ╪ص╪د┘╪ر ╪د┘┘à┘╪ز╪ش');
    }

    public function bulkSelect(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:shein_products,id',
        ]);

        SheinProduct::whereIn('id', $request->ids)->update(['status' => 'selected']);

        return response()->json([
            'success' => true,
            'message' => '╪ز┘à ╪ز╪ص╪»┘è╪» ' . count($request->ids) . ' ┘à┘╪ز╪ش',
        ]);
    }

    public function bulkSkip(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:shein_products,id',
        ]);

        SheinProduct::whereIn('id', $request->ids)->update(['status' => 'skipped']);

        return response()->json([
            'success' => true,
            'message' => '╪ز┘à ╪ز╪«╪╖┘è ' . count($request->ids) . ' ┘à┘╪ز╪ش',
        ]);
    }

    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:shein_products,id',
        ]);

        SheinProduct::whereIn('id', $request->ids)->delete();

        return response()->json([
            'success' => true,
            'message' => '╪ز┘à ╪ص╪░┘ ' . count($request->ids) . ' ┘à┘╪ز╪ش',
        ]);
    }

    public function import(SheinProduct $sheinProduct)
    {
        $sheinProduct->load('category', 'brand');

        $categories = Category::where('is_active', true)->orderBy('name_ar')->get(['id', 'name_ar']);
        $brands = Brand::where('is_active', true)->orderBy('name_ar')->get(['id', 'name_ar']);

        return view('admin.shein.import', compact('sheinProduct', 'categories', 'brands'));
    }

    public function importStore(Request $request, SheinProduct $sheinProduct)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'name_ar' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        // Resolve brand: from form selection or auto-create from shein brand_name
        $brandId = $request->brand_id;
        if (!$brandId && $sheinProduct->brand_name) {
            $brand = Brand::where('name_en', $sheinProduct->brand_name)
                ->orWhere('name_ar', $sheinProduct->brand_name)
                ->first();
            if (!$brand) {
                $brand = Brand::create([
                    'name_ar' => $sheinProduct->brand_name,
                    'name_en' => $sheinProduct->brand_name,
                    'slug' => Str::slug($sheinProduct->brand_name) . '-' . Str::random(4),
                    'is_active' => true,
                    'is_featured' => false,
                    'is_local' => false,
                ]);
            }
            $brandId = $brand->id;
            $sheinProduct->update(['brand_id' => $brandId]);
        }

        $slug = Str::slug($request->name_ar) . '-' . Str::random(5);

        $product = Product::create([
            'name_ar' => $request->name_ar,
            'name_en' => $request->name_en ?? $sheinProduct->name,
            'slug' => $slug,
            'sku' => 'SHEIN-' . $sheinProduct->shein_id,
            'description_ar' => $request->description_ar,
            'description_en' => $request->description_en ?? $sheinProduct->description,
            'category_id' => $request->category_id,
            'brand_id' => $brandId,
            'price' => $request->price,
            'sale_price' => $request->sale_price,
            'is_active' => $request->boolean('is_active'),
            'status' => 'published',
            'is_featured' => false,
            'is_new' => true,
            'is_bestseller' => false,
            'stock_quantity' => 0,
            'stock_status' => 'instock',
            'manage_stock' => false,
        ]);

        // Download and attach images
        $imageUrls = $sheinProduct->image_urls ?? [];
        if ($sheinProduct->main_image_url) {
            array_unshift($imageUrls, $sheinProduct->main_image_url);
        }
        $imageUrls = array_unique($imageUrls);

        foreach ($imageUrls as $index => $url) {
            try {
                $path = $this->downloadImage($url);
                if ($path) {
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_path' => $path,
                        'is_primary' => $index === 0,
                        'order' => $index,
                    ]);
                }
            } catch (\Throwable $e) {
                \Log::warning("Shein image download failed: {$url} - " . $e->getMessage());
            }
        }

        // Create variants from colors ├ù sizes
        $colors = $sheinProduct->colors_json ?? [];
        $sizes = $sheinProduct->sizes_json ?? [];
        $colorImages = $sheinProduct->color_images_json ?? [];
        $variantCount = 0;

        if (!empty($colors) || !empty($sizes)) {
            // If both colors and sizes exist, create color├ùsize matrix
            if (!empty($colors) && !empty($sizes)) {
                foreach ($colors as $color) {
                    $colorName = is_array($color) ? ($color['name'] ?? $color['value'] ?? json_encode($color, JSON_UNESCAPED_UNICODE)) : $color;
                    $colorValue = is_array($color) ? ($color['value'] ?? $color['name'] ?? '') : $color;
                    $colorImage = is_array($color) ? ($color['image'] ?? null) : null;

                    // Check color_images_json for this color
                    if (!$colorImage && !empty($colorImages)) {
                        foreach ($colorImages as $ci) {
                            $ciName = is_array($ci) ? ($ci['color'] ?? $ci['name'] ?? '') : '';
                            if ($ciName === $colorName || $ciName === $colorValue) {
                                $colorImage = is_array($ci) ? ($ci['image'] ?? $ci['url'] ?? null) : null;
                                break;
                            }
                        }
                    }

                    // Download color image if available
                    $variantImagePath = null;
                    if ($colorImage) {
                        $variantImagePath = $this->downloadImage($colorImage);
                    }

                    foreach ($sizes as $size) {
                        $sizeName = is_array($size) ? ($size['name'] ?? $size['value'] ?? json_encode($size, JSON_UNESCAPED_UNICODE)) : $size;
                        $sizeValue = is_array($size) ? ($size['value'] ?? $size['name'] ?? '') : $size;

                        $variantSku = 'SHEIN-' . $sheinProduct->shein_id . '-' . strtoupper(substr($colorValue, 0, 3)) . '-' . strtoupper($sizeValue);
                        $variantName = $colorName . ' / ' . $sizeName;

                        ProductVariant::create([
                            'product_id' => $product->id,
                            'sku' => $variantSku,
                            'name_ar' => $variantName,
                            'name_en' => $variantName,
                            'price' => $request->price,
                            'sale_price' => $request->sale_price,
                            'stock_quantity' => 0,
                            'stock_status' => 'instock',
                            'image' => $variantImagePath,
                            'attributes' => ['color' => $colorName, 'size' => $sizeName],
                            'is_default' => $variantCount === 0,
                            'is_active' => true,
                        ]);
                        $variantCount++;
                    }
                }
            } elseif (!empty($colors)) {
                // Only colors
                foreach ($colors as $index => $color) {
                    $colorName = is_array($color) ? ($color['name'] ?? $color['value'] ?? json_encode($color, JSON_UNESCAPED_UNICODE)) : $color;
                    $colorValue = is_array($color) ? ($color['value'] ?? $color['name'] ?? '') : $color;
                    $colorImage = is_array($color) ? ($color['image'] ?? null) : null;

                    if (!$colorImage && !empty($colorImages)) {
                        foreach ($colorImages as $ci) {
                            $ciName = is_array($ci) ? ($ci['color'] ?? $ci['name'] ?? '') : '';
                            if ($ciName === $colorName || $ciName === $colorValue) {
                                $colorImage = is_array($ci) ? ($ci['image'] ?? $ci['url'] ?? null) : null;
                                break;
                            }
                        }
                    }

                    $variantImagePath = null;
                    if ($colorImage) {
                        $variantImagePath = $this->downloadImage($colorImage);
                    }

                    $variantSku = 'SHEIN-' . $sheinProduct->shein_id . '-' . strtoupper(substr($colorValue, 0, 3));

                    ProductVariant::create([
                        'product_id' => $product->id,
                        'sku' => $variantSku,
                        'name_ar' => $colorName,
                        'name_en' => $colorName,
                        'price' => $request->price,
                        'sale_price' => $request->sale_price,
                        'stock_quantity' => 0,
                        'stock_status' => 'instock',
                        'image' => $variantImagePath,
                        'attributes' => ['color' => $colorName],
                        'is_default' => $index === 0,
                        'is_active' => true,
                    ]);
                    $variantCount++;
                }
            } else {
                // Only sizes
                foreach ($sizes as $index => $size) {
                    $sizeName = is_array($size) ? ($size['name'] ?? $size['value'] ?? json_encode($size, JSON_UNESCAPED_UNICODE)) : $size;
                    $sizeValue = is_array($size) ? ($size['value'] ?? $size['name'] ?? '') : $size;

                    $variantSku = 'SHEIN-' . $sheinProduct->shein_id . '-' . strtoupper($sizeValue);

                    ProductVariant::create([
                        'product_id' => $product->id,
                        'sku' => $variantSku,
                        'name_ar' => $sizeName,
                        'name_en' => $sizeName,
                        'price' => $request->price,
                        'sale_price' => $request->sale_price,
                        'stock_quantity' => 0,
                        'stock_status' => 'instock',
                        'image' => null,
                        'attributes' => ['size' => $sizeName],
                        'is_default' => $index === 0,
                        'is_active' => true,
                    ]);
                    $variantCount++;
                }
            }
        }

        $sheinProduct->update([
            'status' => 'imported',
            'product_id' => $product->id,
            'category_id' => $request->category_id,
            'import_notes' => 'Imported as product #' . $product->id . ' with ' . $variantCount . ' variants',
        ]);

        return redirect()->route('control-style.shein.index')
            ->with('success', "╪ز┘à ╪د╪│╪ز┘è╪▒╪د╪» ╪د┘┘à┘╪ز╪ش ╪ذ┘╪ش╪د╪ص - ╪د┘┘à┘╪ز╪ش #{$product->id} ({$variantCount} ┘à╪ز╪║┘è╪▒)");
    }

    public function destroy(SheinProduct $sheinProduct)
    {
        $sheinProduct->delete();

        return back()->with('success', '╪ز┘à ╪ص╪░┘ ╪د┘┘à┘╪ز╪ش ┘à┘ ╪د┘┘é╪د╪خ┘à╪ر');
    }

    public function clearAll(Request $request)
    {
        $status = $request->input('status', 'pending');
        SheinProduct::where('status', $status)->delete();

        return back()->with('success', "╪ز┘à ╪ص╪░┘ ╪ش┘à┘è╪╣ ╪د┘┘à┘╪ز╪ش╪د╪ز ╪░╪د╪ز ╪د┘╪ص╪د┘╪ر: {$status}");
    }

    protected function downloadImage(string $url): ?string
    {
        try {
            $contents = @file_get_contents($url, false, stream_context_create([
                'http' => ['timeout' => 15, 'user_agent' => 'Mozilla/5.0'],
                'ssl' => ['verify_peer' => false, 'verify_peer_name' => false],
            ]));

            if (!$contents) {
                return null;
            }

            $extension = pathinfo(parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION) ?: 'jpg';
            if (!in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'gif'])) {
                $extension = 'jpg';
            }

            // Customers see this file name in the picture's address: it must not name the supplier
            $filename = 'sm_' . Str::random(16) . '.' . $extension;
            $path = 'products/' . $filename;

            \Illuminate\Support\Facades\Storage::disk('public')->put($path, $contents);

            return $path;
        } catch (\Throwable $e) {
            \Log::warning("Image download failed: {$url} - " . $e->getMessage());
            return null;
        }
    }

    /**
     * Show products extracted from Reqable traffic (tablet app)
     */
    public function trafficProducts(Request $request)
    {
        $perPage = 30;
        $trafficLimit = 100;
        $page = max(1, (int) $request->input('page', 1));

        // Use cache to avoid re-extracting from all entries on every page
        // But force refresh if _t (cache-bust) param is present
        $cacheKey = 'reqable_extracted_products_v2';
        $forceRefresh = $request->filled('_t');
        $allProducts = $forceRefresh ? null : Cache::get($cacheKey);

        if (!is_array($allProducts) || empty($allProducts)) {
            $query = ReqableTraffic::where(function ($q) {
                    $q->where('host', 'like', '%shein%')
                      ->orWhere('url', 'like', '%shein%');
                })
                ->where('status', 200)
                ->whereNotNull('raw_entry')
                ->orderByDesc('id')
                ->select(['id', 'url', 'raw_entry']);

            // Limit to last 500 entries to capture detail and realtime pages
            $entries = $query->limit(500)->cursor();

            $products = [];
            $detailDataByGoodsId = []; // Enrichment data from realtime API and HTML pages

            foreach ($entries as $entry) {
                $raw = $entry->raw_entry;
                $responseContent = $raw['response']['content']['text'] ?? null;
                if (empty($responseContent)) {
                    continue;
                }

                $url = $entry->url ?? '';

                // 1) Extract from realtime API (get_goods_detail_realtime_data)
                if (str_contains($url, 'get_goods_detail_realtime_data')) {
                    $json = json_decode($responseContent, true);
                    if (is_array($json)) {
                        $this->extractRealtimeDetailData($json, $detailDataByGoodsId);
                    }
                    continue;
                }

                // 2) Extract from HTML product pages (contain colors with names + images)
                if (preg_match('/-p-(\d+)\.html/', $url, $m) || str_contains($url, '/user/auth/login?redirection=')) {
                    $goodsId = $m[1] ?? null;
                    if (!$goodsId && preg_match('/-p-(\d+)\.html/', $responseContent, $m2)) {
                        $goodsId = $m2[1];
                    }
                    if ($goodsId && str_contains($responseContent, 'mainSaleAttribute')) {
                        $this->extractHtmlProductDetail($responseContent, $goodsId, $detailDataByGoodsId);
                    }
                    continue;
                }

                // 3) Extract from category listing / search results
                $json = json_decode($responseContent, true);
                if (!is_array($json)) {
                    continue;
                }

                $extracted = $this->extractSheinProductsFromResponse($json);
                foreach ($extracted as $product) {
                    $product['_traffic_id'] = $entry->id;
                    $product['_traffic_url'] = $entry->url;
                    $products[] = $product;
                }
            }

            // Merge enrichment data into products
            foreach ($products as &$p) {
                $gid = $p['goods_id'] ?? null;
                if ($gid && isset($detailDataByGoodsId[$gid])) {
                    $dd = $detailDataByGoodsId[$gid];
                    // Override colors with real names if available
                    if (!empty($dd['colors'])) {
                        $p['colors'] = $dd['colors'];
                    }
                    if (!empty($dd['color_images'])) {
                        $p['color_images'] = $dd['color_images'];
                    }
                    if (!empty($dd['color_goods_images'])) {
                        $p['color_goods_images'] = $dd['color_goods_images'];
                    }
                    if (!empty($dd['all_images'])) {
                        $p['all_images'] = $dd['all_images'];
                    }
                    // Override sizes with stock info
                    if (!empty($dd['sizes_with_stock'])) {
                        $p['sizes_with_stock'] = $dd['sizes_with_stock'];
                        $p['sizes'] = array_keys($dd['sizes_with_stock']);
                    }
                    if (!empty($dd['sizes_with_prices'])) {
                        $p['sizes_with_prices'] = $dd['sizes_with_prices'];
                    }
                    // Override price if available
                    if (!empty($dd['sale_price'])) {
                        $p['sale_price'] = $dd['sale_price'];
                    }
                    if (!empty($dd['retail_price'])) {
                        $p['retail_price'] = $dd['retail_price'];
                    }
                    if (isset($dd['total_stock'])) {
                        $p['total_stock'] = $dd['total_stock'];
                    }
                    if (isset($dd['is_on_sale'])) {
                        $p['is_on_sale'] = $dd['is_on_sale'];
                    }
                    if (!empty($dd['description'])) {
                        $p['description'] = $dd['description'];
                    }
                }
            }
            unset($p);

            // Also add products that only appeared in detail pages (not in listings)
            foreach ($detailDataByGoodsId as $gid => $dd) {
                $exists = false;
                foreach ($products as $p) {
                    if (($p['goods_id'] ?? null) == $gid) { $exists = true; break; }
                }
                if (!$exists && !empty($dd['name'])) {
                    $products[] = [
                        'goods_id'   => $gid,
                        'name'       => $dd['name'],
                        'main_image' => $dd['main_image'] ?? null,
                        'colors'     => $dd['colors'] ?? [],
                        'color_images' => $dd['color_images'] ?? [],
                        'color_goods_images' => $dd['color_goods_images'] ?? [],
                        'all_images' => $dd['all_images'] ?? [],
                        'sizes'      => array_keys($dd['sizes_with_stock'] ?? []),
                        'sizes_with_stock' => $dd['sizes_with_stock'] ?? [],
                        'sizes_with_prices' => $dd['sizes_with_prices'] ?? [],
                        'sale_price' => $dd['sale_price'] ?? null,
                        'retail_price' => $dd['retail_price'] ?? null,
                        'total_stock' => $dd['total_stock'] ?? null,
                        'is_on_sale' => $dd['is_on_sale'] ?? null,
                        'description' => $dd['description'] ?? null,
                        'url'        => $dd['url'] ?? null,
                        '_traffic_id' => $dd['traffic_id'] ?? null,
                        '_traffic_url' => $dd['traffic_url'] ?? null,
                    ];
                }
            }

            // Deduplicate by goods_id
            $seen = [];
            $allProducts = [];
            foreach ($products as $p) {
                $id = $p['goods_id'] ?? null;
                if (!$id || isset($seen[$id])) {
                    continue;
                }
                $seen[$id] = true;
                $allProducts[] = $p;
            }

            // Free memory from large raw data
            unset($entries, $products, $seen, $detailDataByGoodsId);

            // Normalize any product arrays that came from detail-only enrichment
            // to ensure required keys (price, currency, category) exist.
            foreach ($allProducts as &$p) {
                $p['price'] = $p['sale_price'] ?? $p['retail_price'] ?? $p['price'] ?? null;
                $p['currency'] = $p['currency'] ?? 'SAR';
                $p['category'] = $p['category'] ?? null;
                $p['url'] = $p['url'] ?? null;
                $p['description'] = $p['description'] ?? null;
                $p['all_images'] = $p['all_images'] ?? [];
                $p['colors'] = $p['colors'] ?? [];
                $p['color_images'] = $p['color_images'] ?? [];
                $p['sizes'] = $p['sizes'] ?? [];
                $p['sizes_with_stock'] = $p['sizes_with_stock'] ?? [];
                $p['sizes_with_prices'] = $p['sizes_with_prices'] ?? [];
                $p['shein_cat_id'] = $p['shein_cat_id'] ?? null;
                $p['local_category_id'] = $p['local_category_id'] ?? null;
            }
            unset($p);

            // Only keep products with complete product-page details:
            // main image, real colors, sizes, and positive stock for every size.
            $allProducts = array_values(array_filter($allProducts, function (array $p): bool {
                if (empty($p['main_image'])) {
                    return false;
                }
                if (empty($p['colors']) || !is_array($p['colors'])) {
                    return false;
                }
                if (empty($p['sizes']) || !is_array($p['sizes'])) {
                    return false;
                }
                if (empty($p['sizes_with_stock']) || !is_array($p['sizes_with_stock'])) {
                    return false;
                }
                // Each listed size must have a matching positive stock entry.
                foreach ($p['sizes'] as $size) {
                    if (!isset($p['sizes_with_stock'][$size]) || (int) $p['sizes_with_stock'][$size] <= 0) {
                        return false;
                    }
                }
                return true;
            }));
            unset($p);

            // Cap extracted products at the configured traffic limit
            $allProducts = array_slice($allProducts, 0, $trafficLimit);

            Cache::put($cacheKey, $allProducts, now()->addMinutes(5));
        }

        // Always respect the traffic product limit (defensive against old caches)
        $allProducts = array_slice($allProducts, 0, $trafficLimit);

        $reachedLimit = count($allProducts) >= $trafficLimit;
        $totalProducts = count($allProducts);

        // Manual pagination on products
        $offset = ($page - 1) * $perPage;
        $pageProducts = array_slice($allProducts, $offset, $perPage);

        $paginator = new \Illuminate\Pagination\LengthAwarePaginator(
            $pageProducts,
            $totalProducts,
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        // EGP conversion settings
        $settings = SheinSyncSetting::getSettings();
        $egpRate = $settings->sar_to_egp_rate ?? 13.0;
        $markupPercentage = $settings->markup_percentage ?? 20.0;

        // Categories for import selector
        $categories = Category::where('is_active', true)->orderBy('name_ar')->get(['id', 'name_ar', 'traffic_keywords']);

        // Build category mapping with scoring system
        // Maps SHEIN Arabic categories to local site categories using keyword matching
        $categoryMapping = $this->getBuiltInCategoryRules();

        // Override/extend with database traffic_keywords
        foreach ($categories as $cat) {
            if (!empty($cat->traffic_keywords)) {
                $keywords = array_map('trim', explode(',', strtolower($cat->traffic_keywords)));
                foreach ($keywords as $keyword) {
                    if (!empty($keyword)) {
                        $categoryMapping[$keyword] = $cat->id;
                    }
                }
            }
        }

        // Lightweight live endpoint for real-time polling (used by JS auto-refresh)
        if ($request->has('live')) {
            return response()->json([
                'total' => $totalProducts,
                'limit' => $trafficLimit,
                'reached_limit' => $reachedLimit,
                'products' => $pageProducts,
                'egp_rate' => $egpRate,
                'markup_percentage' => $markupPercentage,
            ]);
        }

        return view('admin.shein.traffic-products', compact(
            'paginator',
            'totalProducts',
            'trafficLimit',
            'reachedLimit',
            'egpRate',
            'markupPercentage',
            'categories',
            'categoryMapping'
        ));
    }

    /**
     * Clear all Reqable traffic data and cached products
     */
    public function clearTrafficProducts(Request $request)
    {
        $count = ReqableTraffic::count();
        ReqableTraffic::truncate();
        Cache::forget('reqable_extracted_products_v2');

        $this->logTraffic('CLEAR', 'عام', "تم مسح {$count} سجل من بيانات Traffic");

        return redirect()->route('control-style.shein.traffic-products')
            ->with('success', "تم مسح {$count} سجل من بيانات Traffic بنجاح");
    }

    /**
     * Import a product from Reqable traffic into the store (Hybrid mode).
     * Only stores: name, price, main image, category, SHEIN URL.
     * Full details (colors, sizes, all images) are fetched live on product page.
     */
    public function importTrafficProduct(Request $request)
    {
        $request->validate([
            'goods_id'    => 'required',
            'category_id' => 'nullable|string',
        ]);

        $goodsId = $request->input('goods_id');
        $categoryId = $request->input('category_id');

        // Allow "auto" (or null) to use the detected category from the product data
        if ($categoryId === 'auto' || $categoryId === null || $categoryId === '') {
            $categoryId = null;
        }

        // Find the product from cached traffic data
        $cacheKey = 'reqable_extracted_products_v2';
        $allProducts = Cache::get($cacheKey, []);

        $productData = null;
        foreach ($allProducts as $p) {
            if (($p['goods_id'] ?? null) == $goodsId) {
                $productData = $p;
                break;
            }
        }

        if (!$productData) {
            // The cache may have been cleared by a traffic report or expired.
            // Force a fresh extraction from ReqableTraffic and try again.
            $this->trafficProducts(new Request(['_t' => time()]));
            $allProducts = Cache::get($cacheKey, []);
            foreach ($allProducts as $p) {
                if (($p['goods_id'] ?? null) == $goodsId) {
                    $productData = $p;
                    break;
                }
            }

            if (!$productData) {
                return response()->json([
                    'success' => false,
                    'message' => 'لم يتم العثور على المنتج في بيانات Traffic',
                ], 404);
            }
        }

        // Resolve the best matching category automatically when not explicitly selected
        if (!$categoryId) {
            $categoryId = $productData['local_category_id']
                ?? $this->mapSheinCategoryToLocal(
                    $productData['category'] ?? null,
                    $productData['name'] ?? null,
                    $productData['shein_cat_id'] ?? null
                );
        }

        if (!$categoryId || !Category::where('id', $categoryId)->where('is_active', true)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'لم يتم العثور على فئة مناسبة للمنتج',
            ], 422);
        }

        $sku = 'SHEIN-' . $goodsId;
        $cleanName = $this->cleanImportedProductName($productData['name'] ?? 'منتج SHEIN');
        $productName = mb_substr($cleanName, 0, 50);
        $originalPrice = (float)($productData['price'] ?? $productData['sale_price'] ?? 0);
        $currency = $productData['currency'] ?? 'SAR';
        $settings = SheinSyncSetting::getSettings();
        $egpPrice = $settings->calculatePriceEgp($originalPrice, $currency);
        $this->logTraffic('IMPORT', $productName, "بدء استيراد المنتج #{$goodsId} - السعر الأصلي {$originalPrice} {$currency} → {$egpPrice} EGP");
        $existing = Product::withTrashed()->where('sku', $sku)->first();

        if ($existing) {
            if ($existing->trashed()) {
                $existing->restore();
            }
            $existing->update([
                'name_ar'        => mb_substr($cleanName, 0, 255),
                'name_en'        => mb_substr($cleanName, 0, 255),
                'price'          => $egpPrice,
                'category_id'    => $categoryId,
                'is_active'      => true,
                'status'         => 'published',
                'stock_quantity' => 100,
            ]);
            $product = $existing;
            // Only delete old images if we're replacing with a new main image
            $product->images()->delete();
            $product->variants()->delete();
        } else {
            $product = Product::create([
                'sku'            => $sku,
                'name_ar'        => mb_substr($cleanName, 0, 255),
                'name_en'        => mb_substr($cleanName, 0, 255),
                'slug'           => 'shein-' . $goodsId . '-' . Str::random(5),
                'description_ar' => $productData['description'] ?? 'منتج من SHEIN',
                'description_en' => 'Product from SHEIN',
                'price'          => $egpPrice,
                'cost'           => $productData['retail_price'] ?? null,
                'category_id'    => $categoryId,
                'stock_quantity' => 100,
                'is_active'      => true,
                'status'         => 'published',
                'is_featured'    => false,
                'is_new'         => true,
                'meta_title'     => mb_substr($productData['name'], 0, 255),
            ]);
        }

        // Download ONLY the main image (1 image, not all 10)
        $mainImage = $productData['main_image'] ?? null;
        if ($mainImage) {
            try {
                $path = $this->downloadImage($mainImage);
                if ($path) {
                    ProductImage::create([
                        'product_id'  => $product->id,
                        'image_path'  => $path,
                        'is_primary'  => true,
                        'order'       => 0,
                    ]);
                    $this->logTraffic('IMPORT', $productName, "Main image saved: {$path}");
                }
            } catch (\Throwable $e) {
                $this->logTraffic('IMPORT', $productName, "Main image failed: " . $e->getMessage());
            }
        }

        // Store SHEIN goods_id for live fetching
        $product->update([
            'shein_goods_id' => $goodsId,
            'extra_data' => [
                'colors'       => $productData['colors'] ?? [],
                'color_images' => $productData['color_images'] ?? [],
                'sizes'        => $productData['sizes'] ?? [],
                'all_images'   => array_slice($productData['all_images'] ?? [], 0, 10),
                'description'  => $productData['description'] ?? null,
                'shein_url'    => $productData['url'] ?? null,
            ],
        ]);

        $this->logTraffic('IMPORT', $productName, "تم استيراد المنتج #{$product->id} بنجاح (Hybrid mode - تفاصيل Live)");

        return response()->json([
            'success'  => true,
            'message'  => "تم استيراد المنتج بنجاح - المنتج #{$product->id}",
            'product_id' => $product->id,
            'hybrid'    => true,
        ]);
    }

    /**
     * Get product counts per category (for bulk import display)
     */
    public function trafficCategoryCounts()
    {
        $categories = \App\Models\Category::withCount('products')->get();
        $counts = [];
        foreach ($categories as $cat) {
            $counts[$cat->id] = $cat->products_count;
        }
        return response()->json([
            'success' => true,
            'counts' => $counts,
        ]);
    }

    /**
     * Create size attribute, values, and variants for an imported product
     */
    protected function createProductVariantsAndAttributes($product, array $productData, float $egpPrice, string $sku): void
    {
        $sizes = $productData['sizes'] ?? [];
        $colors = $productData['colors'] ?? [];
        $colorImages = $productData['color_images'] ?? [];

        // Extract real color names from color images
        if (!empty($colors) && !empty($colorImages)) {
            $colors = $this->extractRealColorNames($colors, $colorImages);
        }

        // Skip if no sizes or if sizes is just "مقاسات متعددة"
        $hasRealSizes = !empty($sizes) && !(count($sizes) === 1 && $sizes[0] === 'مقاسات متعددة');
        $hasRealColors = !empty($colors);

        if (!$hasRealSizes && !$hasRealColors) {
            return;
        }

        // Get or create size attribute
        $sizeAttribute = \App\Models\Attribute::firstOrCreate(
            ['name_en' => 'size'],
            ['name_ar' => 'المقاس', 'type' => 'select', 'is_filterable' => true, 'is_visible' => true]
        );

        // Get or create color attribute
        $colorAttribute = null;
        if ($hasRealColors) {
            $colorAttribute = \App\Models\Attribute::firstOrCreate(
                ['name_en' => 'color'],
                ['name_ar' => 'اللون', 'type' => 'color', 'is_filterable' => true, 'is_visible' => true]
            );
        }

        // Delete existing default variant since we'll create proper ones
        $product->variants()->where('name_ar', 'افتراضي')->delete();

        // Create size attribute values
        $sizeValues = [];
        if ($hasRealSizes) {
            foreach ($sizes as $sizeName) {
                $sizeValue = AttributeValue::firstOrCreate(
                    ['attribute_id' => $sizeAttribute->id, 'value_ar' => $sizeName],
                    ['value_en' => $sizeName]
                );
                $sizeValues[$sizeName] = $sizeValue;
            }
        }

        // Create color attribute values (if not already created by importTrafficProduct)
        $colorValues = [];
        if ($hasRealColors) {
            foreach ($colors as $colorName) {
                $colorValue = AttributeValue::firstOrCreate(
                    ['attribute_id' => $colorAttribute->id, 'value_ar' => $colorName],
                    ['value_en' => $colorName]
                );
                $colorValues[$colorName] = $colorValue;
            }
        }

        // Generate variants: if both colors and sizes, create combinations
        // If only sizes, create one variant per size
        // If only colors, create one variant per color (with color image)
        if ($hasRealSizes && $hasRealColors) {
            // Create color × size combinations
            foreach ($colors as $colorIdx => $colorName) {
                // Download color image once per color
                $variantImagePath = null;
                $colorImg = $colorImages[$colorIdx] ?? null;
                if ($colorImg) {
                    try {
                        $variantImagePath = $this->downloadImage($colorImg);
                    } catch (\Throwable $e) {}
                }

                foreach ($sizes as $sizeName) {
                    $variantSku = $sku . '-' . preg_replace('/[^a-zA-Z0-9]/', '-', $colorName) . '-' . preg_replace('/[^a-zA-Z0-9]/', '-', $sizeName);
                    $attrs = [
                        (string) $sizeAttribute->id => (string) $sizeValues[$sizeName]->id,
                        (string) $colorAttribute->id => (string) $colorValues[$colorName]->id,
                    ];

                    $variant = $product->variants()->create([
                        'sku'            => $variantSku,
                        'name_ar'        => $colorName . ' - ' . $sizeName,
                        'name_en'        => $colorName . ' - ' . $sizeName,
                        'price'          => $egpPrice,
                        'sale_price'     => null,
                        'stock_quantity' => 100,
                        'stock_status'   => 'in_stock',
                        'image'          => $variantImagePath,
                        'attributes'     => $attrs,
                        'is_default'     => ($colorIdx === 0 && $sizeName === ($sizes[0] ?? '')),
                        'is_active'      => true,
                    ]);

                    $variant->attributeValues()->syncWithoutDetaching([
                        $sizeValues[$sizeName]->id,
                        $colorValues[$colorName]->id,
                    ]);
                }
            }
        } elseif ($hasRealSizes) {
            // Only sizes, no colors — create one variant per size
            foreach ($sizes as $idx => $sizeName) {
                $variantSku = $sku . '-' . preg_replace('/[^a-zA-Z0-9]/', '-', $sizeName);
                $attrs = [
                    (string) $sizeAttribute->id => (string) $sizeValues[$sizeName]->id,
                ];

                $variant = $product->variants()->create([
                    'sku'            => $variantSku,
                    'name_ar'        => $sizeName,
                    'name_en'        => $sizeName,
                    'price'          => $egpPrice,
                    'sale_price'     => null,
                    'stock_quantity' => 100,
                    'stock_status'   => 'in_stock',
                    'attributes'     => $attrs,
                    'is_default'     => $idx === 0,
                    'is_active'      => true,
                ]);

                $variant->attributeValues()->syncWithoutDetaching([$sizeValues[$sizeName]->id]);
            }
        } elseif ($hasRealColors) {
            // Only colors, no sizes — create one variant per color
            foreach ($colors as $idx => $colorName) {
                $variantSku = $sku . '-' . preg_replace('/[^a-zA-Z0-9]/', '-', $colorName);
                $variantImagePath = null;
                $colorImg = $colorImages[$idx] ?? null;
                if ($colorImg) {
                    try {
                        $variantImagePath = $this->downloadImage($colorImg);
                    } catch (\Throwable $e) {}
                }

                $attrs = [
                    (string) $colorAttribute->id => (string) $colorValues[$colorName]->id,
                ];

                $variant = $product->variants()->create([
                    'sku'            => $variantSku,
                    'name_ar'        => $colorName,
                    'name_en'        => $colorName,
                    'price'          => $egpPrice,
                    'sale_price'     => null,
                    'stock_quantity' => 100,
                    'stock_status'   => 'in_stock',
                    'image'          => $variantImagePath,
                    'attributes'     => $attrs,
                    'is_default'     => $idx === 0,
                    'is_active'      => true,
                ]);

                $variant->attributeValues()->syncWithoutDetaching([$colorValues[$colorName]->id]);
            }
        }
    }

    /**
     * Extract real color names from product images, replacing generic names like 'لون 1'.
     *
     * @param array $colors Original color names
     * @param array $colorImages Corresponding image URLs
     * @return array Updated color names
     */
    protected function extractRealColorNames(array $colors, array $colorImages): array
    {
        $result = [];
        $usedNames = [];

        foreach ($colors as $idx => $colorName) {
            // Only extract if the name is generic (لون X or اللون الأساسي)
            $isGeneric = preg_match('/^لون \d+$/', $colorName) || $colorName === 'اللون الأساسي';

            if ($isGeneric && isset($colorImages[$idx]) && $colorImages[$idx]) {
                try {
                    $extracted = \App\Services\ColorExtractor::extractColorName($colorImages[$idx]);
                    if ($extracted) {
                        // Avoid duplicate color names
                        if (in_array($extracted, $usedNames)) {
                            $extracted = $extracted . ' ' . ($idx + 1);
                        }
                        $result[$idx] = $extracted;
                        $usedNames[] = $extracted;
                        continue;
                    }
                } catch (\Throwable $e) {
                    // Fall through to original name
                }
            }

            $result[$idx] = $colorName;
            $usedNames[] = $colorName;
        }

        return array_values($result);
    }

    /**
     * Re-sync variants (colors/sizes) for already-imported SHEIN products
     */
    public function resyncTrafficVariants(Request $request)
    {
        $request->validate([
            'goods_ids' => 'required|array|min:1',
            'goods_ids.*' => 'required|string',
        ]);

        $goodsIds = $request->input('goods_ids');
        $products = Cache::get('reqable_extracted_products_v2', []);

        $synced = 0;
        $failed = 0;
        $errors = [];

        foreach ($goodsIds as $goodsId) {
            $productData = collect($products)->firstWhere('goods_id', $goodsId);

            if (!$productData) {
                $errors[] = "Product {$goodsId} not found in traffic data";
                $failed++;
                continue;
            }

            $product = Product::where('sku', 'SHEIN-' . $goodsId)->first();
            if (!$product) {
                $errors[] = "Product {$goodsId} not imported yet";
                $failed++;
                continue;
            }

            try {
                // Delete existing variants
                $product->variants()->delete();

                $settings = SheinSyncSetting::getSettings();
                $egpPrice = $settings->calculatePriceEgp((float)($productData['price'] ?? 0), $productData['currency'] ?? 'SAR');

                $this->createProductVariantsAndAttributes($product, $productData, $egpPrice, 'SHEIN-' . $goodsId);

                $synced++;
            } catch (\Exception $e) {
                $errors[] = "Product {$goodsId}: " . $e->getMessage();
                $failed++;
            }
        }

        return response()->json([
            'success'       => true,
            'synced_count'  => $synced,
            'failed_count'  => $failed,
            'total'         => count($goodsIds),
            'errors'        => $errors,
            'message'       => "تم تحديث {$synced} منتج من أصل " . count($goodsIds),
        ]);
    }

    /**
     * Bulk import multiple products from traffic data
     */
    public function bulkImportTrafficProducts(Request $request)
    {
        $request->validate([
            'goods_ids' => 'required|array|min:1',
            'goods_ids.*' => 'required|string',
            'category_id' => 'nullable|string',
        ]);

        $goodsIds = $request->input('goods_ids');
        $categoryId = $request->input('category_id');

        // When "auto" is passed, each product will resolve to its own detected category
        $bulkFallbackId = null;
        if ($categoryId === 'auto' || $categoryId === null || $categoryId === '') {
            $categoryId = null;
        } else {
            $bulkFallbackId = $categoryId;
        }
        
        $products = Cache::get('reqable_extracted_products_v2', []);
        
        $imported = 0;
        $failed = 0;
        $errors = [];

        foreach ($goodsIds as $goodsId) {
            $productData = collect($products)->firstWhere('goods_id', $goodsId);
            
            if (!$productData) {
                $errors[] = "Product {$goodsId} not found";
                $failed++;
                continue;
            }

            try {
                // Check if already imported
                $existing = Product::where('sku', 'SHEIN-' . $goodsId)->first();
                if ($existing) {
                    $errors[] = "Product {$goodsId} already imported";
                    $failed++;
                    continue;
                }

                // Import the product (reuse logic from importTrafficProduct)
                $settings = SheinSyncSetting::getSettings();
                $egpPrice = $settings->calculatePriceEgp((float)($productData['price'] ?? 0), $productData['currency'] ?? 'SAR');

                // Determine the best category for this product
                $targetCategoryId = $productData['local_category_id']
                    ?? $this->mapSheinCategoryToLocal(
                        $productData['category'] ?? null,
                        $productData['name'] ?? null,
                        $productData['shein_cat_id'] ?? null
                    );

                // If a specific category was selected (not auto), use it as fallback
                $targetCategoryId = $targetCategoryId ?? $bulkFallbackId;

                if (!$targetCategoryId) {
                    $failed++;
                    $errors[] = "Product {$goodsId} has no matching category";
                    continue;
                }

                $cleanName = $this->cleanImportedProductName($productData['name'] ?? 'منتج SHEIN');
                $product = Product::create([
                    'name_ar'            => $cleanName,
                    'name_en'            => $cleanName,
                    'slug'               => Str::slug($productData['name'] ?? 'shein-' . $goodsId),
                    'sku'                => 'SHEIN-' . $goodsId,
                    'category_id'        => $targetCategoryId,
                    'brand_id'           => null,
                    'price'              => $egpPrice,
                    'sale_price'         => null,
                    'description_ar'     => $productData['description'] ?? '',
                    'description_en'     => $productData['description'] ?? '',
                    'short_description_ar' => Str::limit($productData['name'] ?? '', 150),
                    'short_description_en' => Str::limit($productData['name'] ?? '', 150),
                    'stock_quantity'     => 100,
                    'stock_status'       => 'in_stock',
                    'is_active'          => true,
                    'status'             => 'published',
                    'is_featured'        => false,
                    'is_new'             => true,
                    'new_expires_at'     => now()->addDays(30),
                    'meta_title_ar'      => $productData['name'] ?? '',
                    'meta_description_ar' => Str::limit($productData['name'] ?? '', 160),
                ]);

                // Create default variant
                $product->variants()->create([
                    'sku'            => 'SHEIN-' . $goodsId . '-default',
                    'name_ar'        => 'افتراضي',
                    'name_en'        => 'Default',
                    'price'          => $egpPrice,
                    'stock_quantity' => 100,
                    'stock_status'   => 'in_stock',
                    'is_default'     => true,
                    'is_active'      => true,
                ]);

                // Download ONLY main image
                $mainImage = $productData['main_image'] ?? null;
                if ($mainImage) {
                    try {
                        $path = $this->downloadImage($mainImage);
                        if ($path) {
                            ProductImage::create([
                                'product_id'  => $product->id,
                                'image_path'  => $path,
                                'is_primary'  => true,
                                'order'       => 0,
                            ]);
                        }
                    } catch (\Throwable $e) {
                        \Log::warning("Bulk import main image failed: {$mainImage} - " . $e->getMessage());
                    }
                }

                // Store goods_id and extra data for live fetching
                $product->update([
                    'shein_goods_id' => $goodsId,
                    'extra_data' => [
                        'colors'       => $productData['colors'] ?? [],
                        'color_images' => $productData['color_images'] ?? [],
                        'sizes'        => $productData['sizes'] ?? [],
                        'all_images'   => array_slice($productData['all_images'] ?? [], 0, 10),
                        'description'  => $productData['description'] ?? null,
                        'shein_url'    => $productData['url'] ?? null,
                    ],
                ]);

                $imported++;
            } catch (\Exception $e) {
                $errors[] = "Product {$goodsId}: " . $e->getMessage();
                $failed++;
            }
        }

        return response()->json([
            'success'         => true,
            'imported_count'  => $imported,
            'failed_count'    => $failed,
            'total'           => count($goodsIds),
            'errors'          => $errors,
            'message'         => "تم استيراد {$imported} منتج من أصل " . count($goodsIds),
        ]);
    }

    /**
     * Extract SHEIN product data from various API response shapes
     */
    protected function extractSheinProductsFromResponse(array $json): array
    {
        $products = [];

        // Pattern 1: nested detail structures (mobile app / h5)
        $detail = data_get($json, 'info.goods_detail')
               ?? data_get($json, 'info.goodsInfo')
               ?? data_get($json, 'goods_detail')
               ?? data_get($json, 'data.goods_detail')
               ?? data_get($json, 'data.product')
               ?? data_get($json, 'data.info.goods_detail')
               ?? data_get($json, 'result.goods')
               ?? null;

        if ($detail && is_array($detail)) {
            $normalized = $this->normalizeSheinTrafficProduct($detail);
            if ($normalized) {
                $products[] = $normalized;
            }
        }

        // Pattern 2: informationFlow (SHEIN app recommend / home feed)
        $flow = data_get($json, 'info.informationFlow', []);
        if (is_array($flow) && !empty($flow)) {
            foreach ($flow as $group) {
                $productList = $group['productList'] ?? [];
                if (!is_array($productList)) {
                    continue;
                }
                foreach ($productList as $item) {
                    if (!is_array($item)) {
                        continue;
                    }
                    $normalized = $this->normalizeSheinTrafficProduct($item);
                    if ($normalized) {
                        $products[] = $normalized;
                    }
                }
            }
        }

        // Pattern 3: product list / search results
        $lists = [
            data_get($json, 'info.goods'),
            data_get($json, 'data.goods'),
            data_get($json, 'data.products'),
            data_get($json, 'data.list'),
            data_get($json, 'info.products'),
            data_get($json, 'data.result'),
            data_get($json, 'result'),
            data_get($json, 'info.list'),
        ];

        foreach ($lists as $list) {
            if (!is_array($list)) {
                continue;
            }
            // If associative array with product keys, skip (not a list)
            if (array_keys($list) !== range(0, count($list) - 1)) {
                continue;
            }
            foreach ($list as $item) {
                if (!is_array($item)) {
                    continue;
                }
                $normalized = $this->normalizeSheinTrafficProduct($item);
                if ($normalized) {
                    $products[] = $normalized;
                }
            }
        }

        // Pattern 4: single product at root
        if (isset($json['goods_id']) || isset($json['goodsId']) || isset($json['productId'])) {
            $normalized = $this->normalizeSheinTrafficProduct($json);
            if ($normalized) {
                $products[] = $normalized;
            }
        }

        return $products;
    }

    /**
     * Normalize a raw SHEIN product array into a consistent shape
     */
    protected function normalizeSheinTrafficProduct(array $item): ?array
    {
        $goodsId = $item['goods_id']
                ?? $item['goodsId']
                ?? $item['id']
                ?? $item['productId']
                ?? $item['item_id']
                ?? null;

        if (!$goodsId) {
            return null;
        }

        $name = $item['goods_name']
             ?? $item['goodsName']
             ?? $item['product_name']
             ?? $item['name']
             ?? $item['title']
             ?? 'منتج SHEIN';

        // Main image extraction
        $mainImage = $item['main_image']
                  ?? $item['mainImage']
                  ?? $item['goods_img']
                  ?? $item['cover']
                  ?? $item['image']
                  ?? $item['img']
                  ?? null;

        // All images extraction
        $allImages = [];
        if (!empty($item['detail_image']) && is_array($item['detail_image'])) {
            $allImages = array_values(array_filter($item['detail_image']));
        } elseif (!empty($item['goods_img']) && is_array($item['goods_img'])) {
            $allImages = array_values(array_filter($item['goods_img']));
        } elseif (!empty($item['images']) && is_array($item['images'])) {
            foreach ($item['images'] as $img) {
                if (is_array($img)) {
                    $allImages[] = $img['url'] ?? $img['src'] ?? $img['image'] ?? null;
                } else {
                    $allImages[] = $img;
                }
            }
        }
        if (!$mainImage && !empty($allImages)) {
            $mainImage = $allImages[0];
        }
        $allImages = array_values(array_filter($allImages));

        // Price extraction — SHEIN app traffic already has EGP prices
        $retailPrice = data_get($item, 'retailPrice.amount')
                    ?? data_get($item, 'retail_price.amount')
                    ?? null;
        $salePrice = data_get($item, 'salePrice.amount')
                  ?? data_get($item, 'sale_price.amount')
                  ?? data_get($item, 'discountPrice.amount')
                  ?? data_get($item, 'retailDiscountPrice.amount')
                  ?? null;
        // Use sale price if available (the price shown to user), otherwise retail
        $price = $salePrice ?? $retailPrice
               ?? data_get($item, 'price.currentPrice')
               ?? data_get($item, 'price.salePrice')
               ?? data_get($item, 'price')
               ?? data_get($item, 'amount')
               ?? null;

        // Currency — detect from amountWithSymbol, default SAR for SHEIN app traffic
        $amountWithSymbol = data_get($item, 'retailPrice.amountWithSymbol')
                         ?? data_get($item, 'salePrice.amountWithSymbol')
                         ?? data_get($item, 'discountPrice.amountWithSymbol')
                         ?? '';
        if (str_contains($amountWithSymbol, 'SR') || str_contains($amountWithSymbol, 'SAR')) {
            $currency = 'SAR';
        } elseif (str_contains($amountWithSymbol, 'EGP')) {
            $currency = 'EGP';
        } elseif (str_contains($amountWithSymbol, 'USD') || str_contains($amountWithSymbol, '$')) {
            $currency = 'USD';
        } else {
            $currency = data_get($item, 'retailPrice.currency')
                     ?? data_get($item, 'salePrice.currency')
                     ?? data_get($item, 'currency')
                     ?? 'SAR';
        }

        // Category — extract early so it can be used for size defaults
        $category = data_get($item, 'cate_name')
                  ?? data_get($item, 'category_name')
                  ?? data_get($item, 'categoryName')
                  ?? data_get($item, 'cat_name')
                  ?? null;
        $sheinCatId = data_get($item, 'cat_id')
                   ?? data_get($item, 'category_id')
                   ?? data_get($item, 'categoryId')
                   ?? null;

        // Colors extraction — comprehensive approach
        $colors = [];
        $colorImages = [];
        
        // Method 1: relatedColorNew (SHEIN app format)
        if (!empty($item['relatedColorNew']) && is_array($item['relatedColorNew'])) {
            foreach ($item['relatedColorNew'] as $c) {
                if (is_array($c)) {
                    $colorName = $c['skc_name'] ?? $c['color_name'] ?? $c['colorName'] ?? $c['name'] ?? null;
                    $colorImg = $c['colorImage'] ?? $c['image'] ?? $c['img'] ?? null;
                    if ($colorName && !$this->looksLikeId($colorName) && mb_strlen($colorName) > 1) {
                        $colors[] = $this->translateColor($colorName);
                    } elseif ($colorImg) {
                        $colors[] = 'لون ' . (count($colors) + 1);
                    }
                    if ($colorImg) $colorImages[] = $colorImg;
                }
            }
        }
        
        // Method 2: attrList or productDetails
        if (empty($colors) && !empty($item['attrList']) && is_array($item['attrList'])) {
            foreach ($item['attrList'] as $attr) {
                if (is_array($attr)) {
                    $attrName = strtolower($attr['attr_name'] ?? $attr['name'] ?? '');
                    if (str_contains($attrName, 'color') || str_contains($attrName, 'colour') || str_contains($attrName, 'لون')) {
                        $attrValues = $attr['attr_value_list'] ?? $attr['values'] ?? $attr['attr_value'] ?? [];
                        if (is_array($attrValues)) {
                            foreach ($attrValues as $val) {
                                $cname = is_array($val) ? ($val['attr_value_name'] ?? $val['name'] ?? $val['value'] ?? '') : $val;
                                if ($cname && !is_numeric($cname)) {
                                    $colors[] = $this->translateColor($cname);
                                }
                            }
                        }
                    }
                }
            }
        }
        
        // Method 3: productRelationID or skuList
        if (empty($colors) && !empty($item['productRelationID']) && is_array($item['productRelationID'])) {
            foreach ($item['productRelationID'] as $rel) {
                if (is_array($rel)) {
                    $cname = $rel['color'] ?? $rel['color_name'] ?? null;
                    if ($cname && !$this->looksLikeId($cname)) {
                        $colors[] = $this->translateColor($cname);
                    }
                }
            }
        }
        
        // Method 4: goodsColorImage
        if (empty($colorImages) && !empty($item['goodsColorImage'])) {
            $colorImages[] = $item['goodsColorImage'];
            if (empty($colors)) $colors[] = 'اللون الأساسي';
        }
        
        // Method 5: Generic color/colors field
        if (empty($colors)) {
            $colorData = $item['color'] ?? $item['colors'] ?? $item['sku_color'] ?? $item['colorList'] ?? null;
            if (!empty($colorData) && is_array($colorData)) {
                foreach ($colorData as $c) {
                    if (is_array($c)) {
                        $cname = $c['name'] ?? $c['value'] ?? $c['color_name'] ?? $c['colorName'] ?? null;
                        if ($cname && !$this->looksLikeId($cname)) {
                            $colors[] = $this->translateColor($cname);
                        }
                        $img = $c['image'] ?? $c['colorImage'] ?? null;
                        if ($img) $colorImages[] = $img;
                    } elseif (is_string($c) && !$this->looksLikeId($c)) {
                        $colors[] = $this->translateColor($c);
                    }
                }
            }
        }
        
        // Remove duplicates and clean
        $colors = array_values(array_unique(array_filter($colors)));
        $colorImages = array_values(array_unique(array_filter($colorImages)));

        // Sizes extraction — comprehensive approach
        $sizes = [];
        
        // Method 1: Direct size/sizes fields
        $sizeData = $item['size'] ?? $item['sizes'] ?? $item['sku_size'] ?? $item['sizeList'] ?? null;
        if (!empty($sizeData) && is_array($sizeData)) {
            foreach ($sizeData as $s) {
                if (is_array($s)) {
                    $sizeName = $s['name'] ?? $s['value'] ?? $s['size_name'] ?? $s['sizeName'] ?? $s['attr_value_name'] ?? null;
                    if ($sizeName) $sizes[] = $this->normalizeSize($sizeName);
                } else {
                    $sizes[] = $this->normalizeSize($s);
                }
            }
        }
        
        // Method 2: multiLevelSaleAttr (SHEIN app format)
        if (empty($sizes) && !empty($item['multiLevelSaleAttr']) && is_array($item['multiLevelSaleAttr'])) {
            foreach ($item['multiLevelSaleAttr'] as $attr) {
                if (is_array($attr)) {
                    $attrName = strtolower($attr['attr_name'] ?? $attr['name'] ?? '');
                    if (str_contains($attrName, 'size') || str_contains($attrName, 'مقاس') || str_contains($attrName, 'قياس')) {
                        $attrValue = $attr['attr_value'] ?? $attr['value'] ?? $attr['attr_value_list'] ?? [];
                        $vals = is_array($attrValue) ? $attrValue : [$attrValue];
                        foreach ($vals as $v) {
                            $sizeName = is_array($v) ? ($v['name'] ?? $v['value'] ?? $v['attr_value_name'] ?? '') : $v;
                            if ($sizeName) $sizes[] = $this->normalizeSize($sizeName);
                        }
                    }
                }
            }
        }
        
        // Method 3: attrList
        if (empty($sizes) && !empty($item['attrList']) && is_array($item['attrList'])) {
            foreach ($item['attrList'] as $attr) {
                if (is_array($attr)) {
                    $attrName = strtolower($attr['attr_name'] ?? $attr['name'] ?? '');
                    if (str_contains($attrName, 'size') || str_contains($attrName, 'مقاس') || str_contains($attrName, 'قياس')) {
                        $attrValues = $attr['attr_value_list'] ?? $attr['values'] ?? $attr['attr_value'] ?? [];
                        if (is_array($attrValues)) {
                            foreach ($attrValues as $val) {
                                $sizeName = is_array($val) ? ($val['attr_value_name'] ?? $val['name'] ?? $val['value'] ?? '') : $val;
                                if ($sizeName) $sizes[] = $this->normalizeSize($sizeName);
                            }
                        }
                    }
                }
            }
        }
        
        // Method 4: sale_attr_list
        if (empty($sizes) && !empty($item['sale_attr_list']) && is_array($item['sale_attr_list'])) {
            foreach ($item['sale_attr_list'] as $attr) {
                if (is_array($attr)) {
                    $attrName = strtolower($attr['attr_name'] ?? $attr['name'] ?? '');
                    if (str_contains($attrName, 'size') || str_contains($attrName, 'مقاس')) {
                        $attrValues = $attr['attr_value'] ?? $attr['attr_value_list'] ?? [];
                        if (is_array($attrValues)) {
                            foreach ($attrValues as $v) {
                                $sizeName = is_array($v) ? ($v['attr_value_name'] ?? $v['name'] ?? $v['value'] ?? '') : $v;
                                if ($sizeName) $sizes[] = $this->normalizeSize($sizeName);
                            }
                        }
                    }
                }
            }
        }
        
        // Method 5: skuList or productRelationID
        if (empty($sizes) && !empty($item['skuList']) && is_array($item['skuList'])) {
            foreach ($item['skuList'] as $sku) {
                if (is_array($sku)) {
                    $sizeName = $sku['size'] ?? $sku['size_name'] ?? $sku['attr_value'] ?? null;
                    if ($sizeName) $sizes[] = $this->normalizeSize($sizeName);
                }
            }
        }
        
        // Remove duplicates and clean
        $sizes = array_values(array_unique(array_filter($sizes)));

        // Method 6: Extract sizes from product name (e.g., "Size XL", "مقاس 38", "S/M/L")
        if (empty($sizes)) {
            $nameLower = mb_strtolower($name);
            // Pattern: "Size XXL" or "size: XL"
            if (preg_match_all('/\b(?:size|مقاس|قياس)\s*[:\-]?\s*([0-9]{2,3}|XXS|XS|S|M|L|XL|XXL|XXXL|2XL|3XL|4XL|5XL)\b/i', $nameLower, $matches)) {
                foreach ($matches[1] as $m) {
                    $sizes[] = $this->normalizeSize($m);
                }
            }
            // Pattern: standalone sizes like "S/M/L" or "XS-XXL"
            if (empty($sizes) && preg_match_all('/\b(XXS|XS|S|M|L|XL|XXL|XXXL|2XL|3XL|4XL|5XL)\b(?!["\'])/i', $name, $matches)) {
                foreach ($matches[1] as $m) {
                    $sizes[] = $this->normalizeSize($m);
                }
            }
            // Pattern: shoe sizes like "38", "39", "40" in context of shoes
            if (empty($sizes) && preg_match_all('/\b(3[5-9]|4[0-5])\b/', $name, $matches)) {
                $catLower = mb_strtolower($category ?? '');
                if (str_contains($catLower, 'حذاء') || str_contains($catLower, 'أحذية')
                    || str_contains($catLower, 'صندل') || str_contains($catLower, 'صنادل')
                    || str_contains($catLower, 'شبشب') || str_contains($catLower, 'شباشب')
                    || str_contains($catLower, 'shoe') || str_contains($catLower, 'sandal')) {
                    foreach ($matches[0] as $m) {
                        $sizes[] = $m;
                    }
                }
            }
        }

        // Method 7: If is_single_sku = 0 (multi-variant) but we have NO real sizes
        // from the listing API, do NOT invent guessed sizes (e.g. S/M/L). Leave
        // sizes empty so the product page shows "المقاسات قيد التحميل من SHEIN"
        // until the real sizes are fetched via BrightData.
        if (empty($sizes)) {
            $isSingleSku = $item['is_single_sku'] ?? null;
            if ($isSingleSku === 0 || $isSingleSku === '0' || $isSingleSku === false) {
                $sizes = [];
            }
        }

        $sizes = array_values(array_unique(array_filter($sizes)));

        // URL — build from goods_url_name if no direct URL
        $url = $item['share_url']
            ?? $item['url']
            ?? $item['detail_url']
            ?? $item['link']
            ?? null;
        if (!$url && !empty($item['goods_url_name'])) {
            $url = 'https://ar.shein.com/' . $item['goods_url_name'] . '-p-' . $goodsId . '.html';
        }

        // Normalize any shein.com subdomain to ar.shein.com
        if ($url && preg_match('#https?://(www\.)?shein\.com#i', $url)) {
            $url = preg_replace('#https?://(www\.)?shein\.com#i', 'https://ar.shein.com', $url);
        }

        // Auto-map SHEIN category to local store category
        $localCategoryId = $this->mapSheinCategoryToLocal($category, $name, $sheinCatId);

        // Description
        $description = $item['goods_desc']
                    ?? $item['description']
                    ?? $item['detail']
                    ?? $item['content']
                    ?? null;

        // Normalize image URLs to include https: prefix
        $normalizeUrl = function($url) {
            if ($url && str_starts_with($url, '//')) {
                return 'https:' . $url;
            }
            return $url;
        };
        $mainImage = $normalizeUrl($mainImage);
        $allImages = array_map($normalizeUrl, $allImages);
        $colorImages = array_map($normalizeUrl, $colorImages);

        return [
            'goods_id'          => $goodsId,
            'name'              => $name,
            'main_image'        => $mainImage,
            'all_images'        => $allImages,
            'price'             => $price,
            'retail_price'      => $retailPrice,
            'sale_price'        => $salePrice,
            'currency'          => $currency,
            'colors'            => array_values(array_filter($colors)),
            'color_images'      => $colorImages,
            'sizes'             => array_values(array_filter($sizes)),
            'url'               => $url,
            'category'          => $category,
            'shein_cat_id'      => $sheinCatId,
            'local_category_id' => $localCategoryId,
            'description'       => $description,
        ];
    }

    /**
     * Detect if a string looks like an ID/code rather than a real name
     * e.g., "sg25061532522028172", "12345", "abc123xyz"
     */
    protected function looksLikeId(string $value): bool
    {
        $value = trim($value);
        if ($value === '') return true;
        if (is_numeric($value)) return true;
        // Alphanumeric codes with 10+ chars and no spaces (likely IDs)
        if (preg_match('/^[a-zA-Z0-9]{10,}$/', $value)) return true;
        // Starts with letters followed by long number (e.g., sg25061532522028172)
        if (preg_match('/^[a-zA-Z]{1,4}\d{8,}/', $value)) return true;
        return false;
    }

    /**
     * Translate common English color names to Arabic
     */
    protected function translateColor(string $color): string
    {
        $color = trim($color);
        $colorMap = [
            'black' => 'أسود',
            'white' => 'أبيض',
            'red' => 'أحمر',
            'blue' => 'أزرق',
            'green' => 'أخضر',
            'yellow' => 'أصفر',
            'pink' => 'وردي',
            'purple' => 'بنفسجي',
            'orange' => 'برتقالي',
            'brown' => 'بني',
            'gray' => 'رمادي',
            'grey' => 'رمادي',
            'navy' => 'كحلي',
            'beige' => 'بيج',
            'khaki' => 'كاكي',
            'gold' => 'ذهبي',
            'silver' => 'فضي',
            'cream' => 'كريمي',
            'burgundy' => 'عنابي',
            'maroon' => 'خمري',
            'multicolor' => 'متعدد الألوان',
            'multi' => 'متعدد الألوان',
        ];
        
        $lowerColor = strtolower($color);
        foreach ($colorMap as $en => $ar) {
            if (str_contains($lowerColor, $en)) {
                return $ar;
            }
        }
        
        return $color; // Return original if no translation found
    }

    /**
     * Normalize size names (uppercase standard sizes, clean format)
     */
    protected function normalizeSize(string $size): string
    {
        $size = trim($size);
        
        // Standard sizes should be uppercase
        $standardSizes = ['xs', 's', 'm', 'l', 'xl', 'xxl', 'xxxl', '2xl', '3xl', '4xl', '5xl'];
        $lowerSize = strtolower($size);
        
        if (in_array($lowerSize, $standardSizes)) {
            return strtoupper($size);
        }
        
        // Clean extra spaces
        $size = preg_replace('/\s+/', ' ', $size);
        
        return $size;
    }

    /**
     * Write a line to the traffic log file
     */
    protected function logTraffic(string $action, string $context, string $message): void
    {
        $time = now()->toDateTimeString();
        $line = "[{$time}] [{$action}] [{$context}] {$message}";
        $path = storage_path('logs/traffic.log');

        // Keep file under 500 lines
        if (File::exists($path) && filesize($path) > 100000) {
            $content = File::get($path);
            $lines = preg_split("/\r\n|\n|\r/", $content);
            $lines = array_slice($lines, -200);
            File::put($path, implode("\n", $lines) . "\n");
        }

        File::append($path, $line . "\n");
    }

    /**
     * Get built-in category rules mapping keywords to local category IDs
     * Based on actual site categories: 2=بلوزات وقمصان, 8=إكسسوارات, 9=شنط, 11=أحذية
     */
    protected function getBuiltInCategoryRules(): array
    {
        return [
            // === الأحذية (ID: 11) ===
            'أحذية' => 11, 'حذاء' => 11, 'حذا' => 11,
            'صندل' => 11, 'صنادل' => 11,
            'شباشب' => 11, 'شبشب' => 11,
            'قباقيب' => 11, 'قبقاب' => 11,
            'سنيكرز' => 11, 'بوت' => 11, 'بوتس' => 11, 'كعب' => 11,
            'سلايد' => 11, 'مسطحة' => 11, 'أسافين' => 11,
            'shoe' => 11, 'shoes' => 11, 'sneaker' => 11, 'sneakers' => 11,
            'boot' => 11, 'boots' => 11, 'sandal' => 11, 'sandals' => 11,
            'heel' => 11, 'heels' => 11, 'slippers' => 11, 'slipper' => 11,
            'espadrille' => 11, 'wedge' => 11,

            // === الشنط (ID: 9) ===
            'شنط' => 9, 'شنطة' => 9, 'حقيبة' => 9, 'حقائب' => 9,
            'محفظة' => 9, 'محافظ' => 9, 'كروسبودي' => 9, 'crossbody' => 9,
            'handbag' => 9, 'backpack' => 9, 'tote' => 9, 'clutch' => 9,
            'purse' => 9, 'wallet' => 9, 'bag' => 9, 'bags' => 9,
            'حقيبة يد' => 9, 'حقيبة كتف' => 9, 'حقيبة ظهر' => 9,

            // === الإكسسوارات (ID: 8) ===
            'إكسسوار' => 8, 'اكسسوار' => 8, 'إكسسوارات' => 8, 'اكسسوارات' => 8,
            'نظارات' => 8, 'نظارة' => 8, 'ساعات' => 8, 'ساعة' => 8,
            'أقراط' => 8, 'قرط' => 8, 'أساور' => 8, 'سوار' => 8,
            'خواتم' => 8, 'خاتم' => 8, 'قلادة' => 8, 'قلائد' => 8,
            'عقد' => 8, 'حزام' => 8, 'أحزمة' => 8, 'وشاح' => 8, 'أوشحة' => 8,
            'قبعة' => 8, 'قبعات' => 8, 'مخلب' => 8, 'مخلب شعر' => 8,
            'إكسسوارات شعر' => 8, 'اكسسوارات شعر' => 8, 'مشبك' => 8,
            'مراوح يد' => 8, 'مروحة' => 8, 'أغلفة الهواتف' => 8,
            'حالة هاتف' => 8, 'phone case' => 8, 'cover' => 8,
            'jewelry' => 8, 'necklace' => 8, 'earring' => 8, 'bracelet' => 8,
            'ring' => 8, 'watch' => 8, 'belt' => 8, 'scarf' => 8,
            'hat' => 8, 'cap' => 8, 'sunglass' => 8, 'glasses' => 8,
            'hair clip' => 8, 'hairpin' => 8, 'hair accessory' => 8,
            'accessor' => 8,

            // === فساتين عربية / Abayas & Dresses (ID: 1) ===
            'فستان' => 1, 'فساتين' => 1, 'الفساتين' => 1, 'الفستان' => 1,
            'عباية' => 1, 'عبايات' => 1, 'العباية' => 1, 'العبايات' => 1,
            'جلابية' => 1, 'جلابيات' => 1, 'قفطان' => 1, 'قفاطين' => 1,
            'kaftan' => 1, 'kaftans' => 1, 'jalabiya' => 1, 'jalabiyas' => 1,
            'abaya' => 1, 'abayas' => 1, 'abaya set' => 1,
            'arabian dress' => 1, 'arabian dresses' => 1,
            'dress' => 1, 'dresses' => 1, 'maxi dress' => 1, 'midi dress' => 1,
            'robe' => 1, 'robes' => 1, 'kaftan dress' => 1,

            // === بلوزات وقمصان (ID: 2) ===
            'بلوز' => 2, 'بلوزات' => 2, 'قميص' => 2, 'قمصان' => 2,
            'تيشيرت' => 2, 'تي شيرت' => 2, 'توب' => 2, 'تانك' => 2,
            'كارديجان' => 2, 'سويت شيرت' => 2, 'هودي' => 2, 'بليزر' => 2,
            'ملابس علوية' => 2, 'كامي' => 2,
            'top' => 2, 'tops' => 2, 'blouse' => 2, 'blouses' => 2,
            'shirt' => 2, 'shirts' => 2, 't-shirt' => 2, 'tshirt' => 2,
            'tank' => 2, 'sweater' => 2, 'hoodie' => 2, 'cardigan' => 2,
            'pullover' => 2, 'camisole' => 2, 'camis' => 2,
        ];
    }

    /** Remove marketplace branding suffixes from customer-facing product names. */
    protected function cleanImportedProductName(?string $name): string
    {
        $name = trim((string) $name);
        $name = preg_replace('/\s*\|\s*SHEIN\s*$/iu', '', $name) ?? $name;
        return trim($name) ?: 'منتج من SHEIN';
    }

    /**
     * Score-based category matching: finds best matching category by scoring keywords
     * Longer keyword matches get higher scores (more specific = better)
     */
    protected function scoreCategoryMatch(string $searchText, array $categoryMapping): ?int
    {
        $searchText = mb_strtolower($searchText);
        $scores = [];

        foreach ($categoryMapping as $keyword => $catId) {
            $kw = mb_strtolower(trim($keyword));
            if ($kw === '') continue;

            // Use word boundaries so short keywords like 'ring' do not match
            // inside 'spring', 'earring', etc. The 'u' flag supports Arabic text.
            if (preg_match('/\b' . preg_quote($kw, '/') . '\b/iu', $searchText)) {
                // Score = keyword length (longer = more specific = higher score)
                $score = mb_strlen($kw);
                if (!isset($scores[$catId]) || $scores[$catId] < $score) {
                    $scores[$catId] = $score;
                }
            }
        }

        if (empty($scores)) {
            return null;
        }

        // Return category with highest score
        arsort($scores);
        return array_key_first($scores);
    }

    /**
     * Map SHEIN category/product data to a local store category.
     *
     * Priority:
     * 1. Exact match on Category.shein_category_id.
     * 2. traffic_keywords defined in the Category table.
     * 3. Built-in keyword rules.
     *
     * Uses a static cache to avoid repeated DB queries when called in a loop.
     */
    protected function mapSheinCategoryToLocal(?string $sheinCategory, ?string $productName, ?string $sheinCatId = null): ?int
    {
        if (!$sheinCategory && !$productName && !$sheinCatId) {
            return null;
        }

        // Priority 1: exact match on Category.shein_category_id
        if ($sheinCatId !== null && $sheinCatId !== '') {
            if (self::$sheinCategoryIdMap === null) {
                self::$sheinCategoryIdMap = Category::where('is_active', true)
                    ->whereNotNull('shein_category_id')
                    ->where('shein_category_id', '!=', '')
                    ->pluck('id', 'shein_category_id')
                    ->mapWithKeys(static fn ($id, $key) => [trim((string) $key) => (int) $id])
                    ->toArray();
            }

            $key = trim((string) $sheinCatId);
            if (isset(self::$sheinCategoryIdMap[$key])) {
                return self::$sheinCategoryIdMap[$key];
            }
        }

        // Priority 2: traffic_keywords from the database
        if (self::$categoryKeywordMap === null) {
            self::$categoryKeywordMap = [];
            $trafficCategories = Category::where('is_active', true)
                ->whereNotNull('traffic_keywords')
                ->where('traffic_keywords', '!=', '')
                ->get(['id', 'traffic_keywords']);

            foreach ($trafficCategories as $cat) {
                $keywords = array_filter(array_map('trim', explode(',', $cat->traffic_keywords)));
                foreach ($keywords as $kw) {
                    $kw = mb_strtolower(trim($kw));
                    if ($kw !== '') {
                        self::$categoryKeywordMap[$kw] = (int) $cat->id;
                    }
                }
            }
        }

        $searchText = mb_strtolower(($sheinCategory ?? '') . ' ' . ($productName ?? ''));

        $dbResult = $this->scoreCategoryMatch($searchText, self::$categoryKeywordMap);
        if ($dbResult) return $dbResult;

        // Priority 3: built-in keyword rules
        $builtInRules = $this->getBuiltInCategoryRules();
        return $this->scoreCategoryMatch($searchText, $builtInRules);
    }

    /**
     * Extract product detail data from SHEIN realtime API response.
     * Gets sizes with stock, updated prices, and stock status.
     */
    protected function extractRealtimeDetailData(array $json, array &$detailDataByGoodsId): void
    {
        $info = $json['info'] ?? [];
        $productInfo = $info['productInfo'] ?? [];
        $goodsId = (string) ($productInfo['goods_id'] ?? '');

        if (!$goodsId) {
            // Try extracting from URL context
            return;
        }

        if (!isset($detailDataByGoodsId[$goodsId])) {
            $detailDataByGoodsId[$goodsId] = [];
        }

        $dd = &$detailDataByGoodsId[$goodsId];

        // Price info
        $priceInfo = $info['priceInfo'] ?? [];
        $salePrice = $priceInfo['salePrice']['amount'] ?? null;
        $retailPrice = $priceInfo['retailPrice']['amount'] ?? null;
        if ($salePrice) $dd['sale_price'] = $salePrice;
        if ($retailPrice) $dd['retail_price'] = $retailPrice;

        // Stock and sale status
        $dd['total_stock'] = $productInfo['stock'] ?? null;
        $dd['is_on_sale'] = $productInfo['is_on_sale'] ?? null;

        // Sizes with stock and per-size prices from sku_list
        $saleAttr = $info['saleAttr'] ?? [];
        $mlsa = $saleAttr['multiLevelSaleAttribute'] ?? [];
        $skuList = $mlsa['sku_list'] ?? [];

        $sizesWithStock = [];
        $sizesWithPrices = [];
        foreach ($skuList as $sku) {
            $ssa = $sku['sku_sale_attr'] ?? [];
            $stock = $sku['stock'] ?? 0;
            $priceInfo = $sku['priceInfo'] ?? [];
            $skuSalePrice = $priceInfo['salePrice']['amount'] ?? null;
            $skuRetailPrice = $priceInfo['retailPrice']['amount'] ?? null;

            foreach ($ssa as $attr) {
                $attrName = $attr['attr_name'] ?? '';
                $name = $attr['attr_value_name'] ?? null;
                // Keep size attributes; fall back to any attr if attr_name is missing.
                if ($name && ($attrName === '' || str_contains(strtolower($attrName), 'مقاس') || str_contains(strtolower($attrName), 'size'))) {
                    $sizesWithStock[$name] = (int) $stock;
                    $sizesWithPrices[$name] = [
                        'sale_price' => $skuSalePrice,
                        'retail_price' => $skuRetailPrice,
                    ];
                }
            }
        }
        if (!empty($sizesWithStock)) {
            $dd['sizes_with_stock'] = $sizesWithStock;
            $dd['sizes_with_prices'] = $sizesWithPrices;
        }

        unset($dd);
    }

    /**
     * Extract product detail data from SHEIN HTML product page.
     * Gets real color names with images and size list.
     */
    protected function extractHtmlProductDetail(string $html, string $goodsId, array &$detailDataByGoodsId): void
    {
        if (!isset($detailDataByGoodsId[$goodsId])) {
            $detailDataByGoodsId[$goodsId] = [];
        }

        $dd = &$detailDataByGoodsId[$goodsId];

        $normalizeUrl = function (?string $url): ?string {
            if (!$url) {
                return null;
            }

            if (str_starts_with($url, '//')) {
                return 'https:' . $url;
            }

            return $url;
        };

        $pushImage = function (?string $url) use (&$dd, $normalizeUrl): void {
            $url = $normalizeUrl($url);
            if (!$url) {
                return;
            }

            $dd['all_images'] ??= [];
            $dd['all_images'][] = $url;
        };

        // Internal page JSON blocks often hold the most complete product details.
        foreach (['productInfo', 'priceInfo', 'goods_detail', 'goodsInfo'] as $jsonKey) {
            $jsonValue = $this->extractNestedJsonValue($html, '"' . $jsonKey . '"');
            if (!$jsonValue) {
                continue;
            }

            $jsonValue = preg_replace('/[\x00-\x1F\x7F]/', '', $jsonValue);
            $json = json_decode($jsonValue, true);
            if (!is_array($json)) {
                continue;
            }

            if ($jsonKey === 'productInfo' || $jsonKey === 'goodsInfo' || $jsonKey === 'goods_detail') {
                $name = $json['goods_name'] ?? $json['goodsName'] ?? $json['name'] ?? $json['title'] ?? null;
                if ($name && empty($dd['name'])) {
                    $dd['name'] = $name;
                }

                $description = $json['goods_desc'] ?? $json['goodsDesc'] ?? $json['description'] ?? $json['desc'] ?? null;
                if ($description && empty($dd['description'])) {
                    $dd['description'] = is_string($description) ? trim(strip_tags($description)) : null;
                }

                $stock = $json['stock'] ?? $json['goods_stock'] ?? null;
                if ($stock !== null && !isset($dd['total_stock'])) {
                    $dd['total_stock'] = (int) $stock;
                }

                if (isset($json['is_on_sale']) && !isset($dd['is_on_sale'])) {
                    $dd['is_on_sale'] = (bool) $json['is_on_sale'];
                }

                $mainImage = $json['main_image'] ?? $json['mainImage'] ?? $json['goods_img'] ?? $json['cover'] ?? null;
                if ($mainImage && empty($dd['main_image'])) {
                    $dd['main_image'] = $normalizeUrl($mainImage);
                }
            }

            if ($jsonKey === 'priceInfo') {
                $salePrice = data_get($json, 'salePrice.amount') ?? data_get($json, 'sale_price.amount') ?? data_get($json, 'salePrice');
                $retailPrice = data_get($json, 'retailPrice.amount') ?? data_get($json, 'retail_price.amount') ?? data_get($json, 'retailPrice');

                if ($salePrice !== null) {
                    $dd['sale_price'] = $salePrice;
                }
                if ($retailPrice !== null) {
                    $dd['retail_price'] = $retailPrice;
                }
            }
        }

        // Extract mainSaleAttribute JSON block using nested brace parser
        $msaJson = $this->extractNestedJsonValue($html, '"mainSaleAttribute"');
        if ($msaJson) {
            $msaJson = preg_replace('/[\x00-\x1F\x7F]/', '', $msaJson);
            $msa = json_decode($msaJson, true);

            if ($msa && isset($msa['info'])) {
                $colors = [];
                $colorImages = [];
                $colorGoodsImages = [];

                foreach ($msa['info'] as $color) {
                    $name = $color['attr_value'] ?? null;
                    $colorImg = $color['goods_color_image'] ?? null;
                    $goodsImg = $color['goods_image'] ?? null;
                    $colorAltImg = $color['color_image'] ?? $color['img'] ?? $color['image'] ?? null;

                    if (!$name) {
                        $name = $color['attr_value_name'] ?? ('لون ' . (count($colors) + 1));
                    }

                    $colors[] = $name;
                    if ($colorImg) $colorImages[] = $normalizeUrl($colorImg);
                    if ($colorAltImg) $colorImages[] = $normalizeUrl($colorAltImg);
                    if ($goodsImg) $colorGoodsImages[] = $normalizeUrl($goodsImg);
                }

                if (!empty($colors)) $dd['colors'] = $colors;
                if (!empty($colorImages)) $dd['color_images'] = $colorImages;
                if (!empty($colorGoodsImages)) $dd['color_goods_images'] = $colorGoodsImages;
            }
        }

        // Extract multiLevelSaleAttribute for sizes
        $mlsaJson = $this->extractNestedJsonValue($html, '"multiLevelSaleAttribute"');
        if ($mlsaJson) {
            $mlsaJson = preg_replace('/[\x00-\x1F\x7F]/', '', $mlsaJson);
            $mlsa = json_decode($mlsaJson, true);

            if ($mlsa && isset($mlsa['skc_sale_attr'])) {
                $sizes = [];
                $sizesWithStock = [];
                foreach ($mlsa['skc_sale_attr'] as $attr) {
                    $attrName = $attr['attr_name'] ?? '';
                    if (str_contains(strtolower($attrName), 'مقاس') || str_contains(strtolower($attrName), 'size')) {
                        foreach ($attr['attr_value_list'] ?? [] as $val) {
                            $sizeName = $val['attr_value_name'] ?? null;
                            if ($sizeName) {
                                $sizes[] = $sizeName;
                                $sizesWithStock[$sizeName] = (int) ($val['stock'] ?? $val['inventory'] ?? $val['num'] ?? 0);
                            }
                        }
                    }
                }
                if (!empty($sizesWithStock) && empty($dd['sizes_with_stock'])) {
                    $dd['sizes_with_stock'] = $sizesWithStock;
                } elseif (!empty($sizes) && empty($dd['sizes_with_stock'])) {
                    $dd['sizes_with_stock'] = array_fill_keys($sizes, 0);
                }
            }
        }

        // Extract goods name from title
        if (preg_match('/<title[^>]*>(.*?)<\/title>/i', $html, $m)) {
            $title = html_entity_decode($m[1], ENT_QUOTES, 'UTF-8');
            if (!str_contains($title, 'SHEIN.com')) {
                $dd['name'] = $title;
            }
        }

        // Extract og:image for main_image
        if (preg_match('/og:image["\']?\s*content=["\']([^"\']+)/i', $html, $m)) {
            $dd['main_image'] = $normalizeUrl($m[1]);
        }

        if (preg_match('/<meta[^>]+name=["\']description["\'][^>]+content=["\']([^"\']+)/i', $html, $m)) {
            if (empty($dd['description'])) {
                $dd['description'] = trim(html_entity_decode($m[1], ENT_QUOTES, 'UTF-8'));
            }
        }

        if (!empty($dd['all_images'])) {
            $dd['all_images'] = array_values(array_unique(array_filter(array_map($normalizeUrl, $dd['all_images']))));
        }

        if (!empty($dd['color_images'])) {
            $dd['color_images'] = array_values(array_unique(array_filter(array_map($normalizeUrl, $dd['color_images']))));
        }

        if (!empty($dd['color_goods_images'])) {
            $dd['color_goods_images'] = array_values(array_unique(array_filter(array_map($normalizeUrl, $dd['color_goods_images']))));
        }

        unset($dd);
    }

    /**
     * Extract a JSON object value that follows a quoted key in a string.
     * Handles nested braces and skips quoted strings.
     */
    protected function extractNestedJsonValue(string $html, string $key): ?string
    {
        $pos = strpos($html, $key);
        if ($pos === false) {
            return null;
        }

        // Move to the colon after the key
        $colon = strpos($html, ':', $pos + strlen($key));
        if ($colon === false) {
            return null;
        }

        // Skip whitespace
        $i = $colon + 1;
        $len = strlen($html);
        while ($i < $len && ctype_space($html[$i])) {
            $i++;
        }

        if ($i >= $len || $html[$i] !== '{') {
            return null;
        }

        // Parse nested braces with string awareness
        $start = $i;
        $depth = 0;
        $inString = false;
        $escape = false;

        for (; $i < $len; $i++) {
            $char = $html[$i];

            if ($inString) {
                if ($escape) {
                    $escape = false;
                    continue;
                }
                if ($char === '\\') {
                    $escape = true;
                    continue;
                }
                if ($char === '"') {
                    $inString = false;
                }
                continue;
            }

            if ($char === '"') {
                $inString = true;
                continue;
            }

            if ($char === '{') {
                $depth++;
            } elseif ($char === '}') {
                $depth--;
                if ($depth === 0) {
                    return substr($html, $start, $i - $start + 1);
                }
            }
        }

        return null;
    }
}
