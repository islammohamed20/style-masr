<?php

use App\Http\Controllers\Api\ReqableReportController;
use App\Http\Controllers\Api\SheinLiveController;
use App\Http\Controllers\Api\SheinStockController;
use Illuminate\Support\Facades\Route;

Route::middleware('reqable.key')->group(function () {
    Route::post('/reqable-report', [ReqableReportController::class, 'store']);
    Route::get('/reqable-report', [ReqableReportController::class, 'status']);
    Route::get('/reqable-traffic', [ReqableReportController::class, 'index']);
});

// Live details of imported products. Customers can see these addresses, so they don't name the supplier.
Route::get('/live-product/{productId}', [SheinLiveController::class, 'show']);

// Real-time SHEIN stock check — only called when a customer opens a SHEIN-imported product.
// Short cache (3 min) prevents hammering the SHEIN/OTCommerce API on every page view.
Route::get('/live-stock/{slug}', [SheinStockController::class, 'check'])
    ->middleware('throttle:60,1')
    ->name('shein.stock');

Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'timestamp' => now()->toIso8601String(),
    ]);
});

// Debug: Inspect last received Reqable entry structure
Route::middleware('reqable.key')->get('/reqable-debug', function () {
    $entry = \App\Models\ReqableTraffic::latest()->first();
    if (!$entry) {
        return response()->json(['message' => 'No traffic received yet']);
    }
    $raw = $entry->raw_entry;
    return response()->json([
        'url' => $entry->url,
        'method' => $entry->method,
        'status' => $entry->status,
        'received_at' => $entry->created_at->toDateTimeString(),
        'response_keys' => array_keys($raw['response'] ?? []),
        'has_content_object' => isset($raw['response']['content']),
        'has_content_text' => isset($raw['response']['content']['text']),
        'content_text_length' => strlen($raw['response']['content']['text'] ?? ''),
        'response_sample' => array_slice($raw['response'] ?? [], 0, 5, true),
    ]);
});
