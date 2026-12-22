<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PaymentCallbackController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\WhatsappTemplateController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\FlashSaleController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\ShippingController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\AttributeController;
use App\Http\Controllers\Admin\SheinSyncController;
use App\Http\Controllers\Admin\SheinApiBrowserController;
use App\Http\Controllers\Admin\WhatsAppMonitorController;
use Illuminate\Support\Facades\Route;

// Frontend Routes
Route::get("/", [HomeController::class, "index"])->name("home");

// Generate the PWA manifest from the favicon selected in admin settings.
// This keeps the installed app icon in sync with the site's configured brand.
Route::get('/pwa-manifest.json', function () {
    // Installed app (home screen) uses the gold emblem; the browser tab keeps the plain icon.
    return response()->json([
        'id' => '/',
        'name' => 'Style Masr - أزياء عصرية',
        'short_name' => 'Style Masr',
        'description' => 'متجر الأزياء الأول في مصر - أحدث صيحات الموضة والأزياء العصرية',
        'start_url' => '/',
        'scope' => '/',
        'display' => 'standalone',
        'orientation' => 'portrait-primary',
        'background_color' => '#111111',
        'theme_color' => '#111111',
        'lang' => 'ar',
        'dir' => 'rtl',
        'icons' => [
            ['src' => asset('images/app-icon-192.png') . '?v=3', 'sizes' => '192x192', 'type' => 'image/png', 'purpose' => 'any'],
            ['src' => asset('images/app-icon-384.png') . '?v=3', 'sizes' => '384x384', 'type' => 'image/png', 'purpose' => 'any'],
            ['src' => asset('images/app-icon-512.png') . '?v=3', 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'any'],
            ['src' => asset('images/app-icon-maskable-192.png') . '?v=3', 'sizes' => '192x192', 'type' => 'image/png', 'purpose' => 'maskable'],
            ['src' => asset('images/app-icon-maskable-512.png') . '?v=3', 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'maskable'],
        ],
    ])->header('Cache-Control', 'no-cache, no-store, must-revalidate');
})->name('pwa.manifest');

// Products
Route::get("/products", [ProductController::class, "index"])->name("products.index");
Route::get("/product/{slug}", [ProductController::class, "show"])->name("products.show");

// Cart
Route::get("/cart", [CartController::class, "index"])->name("cart.index");
Route::post("/cart/add", [CartController::class, "add"])->middleware('throttle:60,1')->name("cart.add");
Route::patch("/cart/{cartItem}", [CartController::class, "update"])->middleware('throttle:60,1')->name("cart.update");
Route::delete("/cart/{cartItem}", [CartController::class, "remove"])->middleware('throttle:60,1')->name("cart.remove");
Route::delete("/cart", [CartController::class, "clear"])->middleware('throttle:60,1')->name("cart.clear");
Route::post("/cart/coupon", [CartController::class, "applyCoupon"])->middleware('throttle:20,1')->name("cart.coupon.apply");
Route::delete("/cart/coupon", [CartController::class, "removeCoupon"])->middleware('throttle:20,1')->name("cart.coupon.remove");

// The old supplier pages named the supplier: old links lead to the store's own pages
Route::get('/shein/product/{itemId}', function (string $itemId) {
    $product = app(\App\Services\StorefrontService::class)->visibleProducts()->where('sku', 'SHEIN-' . $itemId)->first();

    return $product ? redirect()->route('products.show', $product->slug) : redirect()->route('products.index');
});
Route::redirect('/shein', '/products', 301);

// Reviews (authenticated)
Route::middleware("auth")->group(function () {
    Route::post("/reviews", [ReviewController::class, "store"])->name("reviews.store");
    Route::delete("/reviews/{product}", [ReviewController::class, "destroy"])->name("reviews.destroy");
});

// Static Pages
Route::get("/page/{slug}", [PageController::class, "show"])->name("page.show");

// Sitemap
Route::get("/sitemap.xml", [SitemapController::class, "index"])->name("sitemap");

// Payment callbacks/webhooks
Route::match(['GET', 'POST'], '/payment/callback/{method}', [PaymentCallbackController::class, 'callback'])
    ->middleware('throttle:120,1')
    ->name('payment.callback');
Route::post('/payment/webhook/{method}', [PaymentCallbackController::class, 'callback'])
    ->middleware('throttle:120,1')
    ->name('payment.webhook');

// Checkout is open to guests: they confirm their email with a code instead of a password
Route::get("/checkout", [CheckoutController::class, "index"])->name("checkout.index");
Route::post("/checkout", [CheckoutController::class, "store"])->middleware('throttle:20,1')->name("checkout.store");
Route::middleware("guest")->group(function () {
    Route::get("/checkout/sign-in", [CheckoutController::class, "signIn"])->name("checkout.sign-in");
    Route::get("/checkout/verify", [CheckoutController::class, "showVerify"])->name("checkout.verify");
    // One request at a time per session, so a double tap can't place two orders
    Route::post("/checkout/verify", [CheckoutController::class, "verify"])->middleware('throttle:20,1')->block(30, 30)->name("checkout.verify.submit");
    Route::post("/checkout/verify/resend", [CheckoutController::class, "resend"])->middleware('throttle:10,1')->name("checkout.verify.resend");
});

// Authenticated User Routes
Route::middleware("auth")->group(function () {
    // Checkout
    Route::get("/checkout/success/{order}", [CheckoutController::class, "success"])->name("checkout.success");

    // Orders
    Route::get("/orders", [\App\Http\Controllers\OrderController::class, "index"])->name("orders.index");
    Route::get("/orders/{order}", [\App\Http\Controllers\OrderController::class, "show"])->name("orders.show");

    // Wishlist
    Route::get("/wishlist", [WishlistController::class, "index"])->name("wishlist.index");
    Route::post("/wishlist/toggle", [WishlistController::class, "toggle"])->name("wishlist.toggle");
    Route::delete("/wishlist/{wishlist}", [WishlistController::class, "destroy"])->name("wishlist.destroy");

    // Profile
    Route::get("/profile", [ProfileController::class, "edit"])->name("profile.edit");
    Route::patch("/profile", [ProfileController::class, "update"])->name("profile.update");
    Route::delete("/profile", [ProfileController::class, "destroy"])->name("profile.destroy");
});

// Redirect any /admin/* requests to /control-style/*
Route::prefix("admin")->group(function () {
    Route::get("/", function () {
        return redirect('/control-style');
    });
    Route::get("/{any}", function () {
        return redirect('/control-style');
    })->where("any", ".*");
});


// Language Switcher
Route::get("/language/{locale}", [App\Http\Controllers\LanguageController::class, "switch"])->name("language.switch");

require __DIR__."/auth.php";

// New Admin Panel Routes (/control-style)
Route::prefix("control-style")->name("control-style.")->group(function () {
    Route::get("/login", [\App\Http\Controllers\Admin\AdminLoginController::class, "showLoginForm"])->name("login");
    Route::post("/login", [\App\Http\Controllers\Admin\AdminLoginController::class, "login"])->name("login.post");
    Route::post("/logout", [\App\Http\Controllers\Admin\AdminLoginController::class, "logout"])->name("logout")->middleware("auth");
    // 2FA Verification (no auth required - happens before login)
    Route::get("/2fa/verify", [\App\Http\Controllers\Admin\TwoFactorController::class, "showVerify"])->name("2fa.verify");
    Route::post("/2fa/verify", [\App\Http\Controllers\Admin\TwoFactorController::class, "verify"])->name("2fa.verify.post");
    Route::post("/passkey/options", [\App\Http\Controllers\Admin\AdminLoginController::class, "passkeyOptions"])->name("passkey.options");
    Route::post("/passkey/authenticate", [\App\Http\Controllers\Admin\AdminLoginController::class, "passkeyAuthenticate"])->name("passkey.authenticate");

    Route::middleware(["auth", "admin"])->group(function () {
        Route::get("/", [\App\Http\Controllers\Admin\DashboardController::class, "index"])->name("dashboard");

        Route::resource("products", AdminProductController::class);
        Route::post("products/bulk-delete", [AdminProductController::class, "bulkDelete"])->name("products.bulk-delete");
        Route::resource("products.variants", \App\Http\Controllers\Admin\ProductVariantController::class)->except(["index", "show"]);

        Route::resource("categories", CategoryController::class);
        Route::post("/categories/{category}/fetch-shein", [CategoryController::class, "fetchSheinProducts"])->name("categories.fetch-shein");
        Route::patch("/categories/{category}/toggle-active", [CategoryController::class, "toggleActive"])->name("categories.toggle-active");
        Route::resource("brands", BrandController::class);
        Route::resource("orders", OrderController::class);
        Route::resource("coupons", CouponController::class);
        Route::resource("flash_sales", FlashSaleController::class);
        Route::resource("banners", BannerController::class);
        Route::resource("shipping", ShippingController::class)->except(["show"]);
        Route::post("shipping/update-prices", [ShippingController::class, "updatePrices"])->name("shipping.update-prices");
        Route::resource("attributes", AttributeController::class);
        Route::resource("email-templates", \App\Http\Controllers\Admin\EmailTemplateController::class);
        Route::controller(\App\Http\Controllers\Admin\EmailController::class)->prefix("emails")->name("emails.")->group(function () {
            Route::get("/", "index")->name("index");
            Route::get("/compose", "compose")->name("compose");
            Route::post("/send", "send")->middleware('throttle:10,60')->name("send");
            Route::get("/{emailLog}", "show")->name("show");
            Route::post("/{emailLog}/resend", "resend")->middleware('throttle:10,60')->name("resend");
        });

        Route::resource("customers", CustomerController::class)->only(["index", "show"]);
        Route::resource("users", UserController::class);
        Route::resource("payments", PaymentController::class)->only(["index", "show"]);
        Route::get("/settings", [SettingsController::class, "index"])->name("settings.index");
        Route::put("/settings", [SettingsController::class, "update"])->name("settings.update");

        // Maintenance Tools
        Route::get("/maintenance", [\App\Http\Controllers\Admin\MaintenanceController::class, "index"])->name("maintenance.index");
        Route::get("/maintenance/system-info", [\App\Http\Controllers\Admin\MaintenanceController::class, "systemInfo"])->name("maintenance.system-info");
        Route::get("/maintenance/ssh-logs", [\App\Http\Controllers\Admin\MaintenanceController::class, "sshLogs"])->name("maintenance.ssh-logs");
        Route::post("/maintenance/backup/create", [\App\Http\Controllers\Admin\MaintenanceController::class, "createBackup"])->name("maintenance.backup.create");
        Route::post("/maintenance/backup/delete", [\App\Http\Controllers\Admin\MaintenanceController::class, "deleteBackup"])->name("maintenance.backup.delete");
        Route::get("/maintenance/backup/download/{filename}", [\App\Http\Controllers\Admin\MaintenanceController::class, "downloadBackup"])->name("maintenance.backup.download");
        Route::post("/maintenance/backup/restore", [\App\Http\Controllers\Admin\MaintenanceController::class, "restoreBackup"])->name("maintenance.backup.restore");
        Route::post("/maintenance/backup/clean", [\App\Http\Controllers\Admin\MaintenanceController::class, "cleanOldBackups"])->name("maintenance.backup.clean");
        Route::post("/maintenance/optimize-database", [\App\Http\Controllers\Admin\MaintenanceController::class, "optimizeDatabase"])->name("maintenance.optimize-database");
        Route::post("/maintenance/clear-cache", [\App\Http\Controllers\Admin\MaintenanceController::class, "clearCache"])->name("maintenance.clear-cache");
        Route::post("/maintenance/clear-logs", [\App\Http\Controllers\Admin\MaintenanceController::class, "clearLogs"])->name("maintenance.clear-logs");
        Route::post("/maintenance/clean-sessions", [\App\Http\Controllers\Admin\MaintenanceController::class, "cleanSessions"])->name("maintenance.clean-sessions");
        Route::post("/maintenance/clean-temp", [\App\Http\Controllers\Admin\MaintenanceController::class, "cleanTempFiles"])->name("maintenance.clean-temp");

        // Cron Jobs Management
        Route::post("/maintenance/cron-jobs", [\App\Http\Controllers\Admin\MaintenanceController::class, "storeCronJob"])->name("maintenance.cron-jobs.store");
        Route::put("/maintenance/cron-jobs/{id}", [\App\Http\Controllers\Admin\MaintenanceController::class, "updateCronJob"])->name("maintenance.cron-jobs.update");
        Route::delete("/maintenance/cron-jobs/{id}", [\App\Http\Controllers\Admin\MaintenanceController::class, "deleteCronJob"])->name("maintenance.cron-jobs.delete");
        Route::post("/maintenance/cron-jobs/{id}/toggle", [\App\Http\Controllers\Admin\MaintenanceController::class, "toggleCronJob"])->name("maintenance.cron-jobs.toggle");
        Route::post("/maintenance/cron-jobs/{id}/run", [\App\Http\Controllers\Admin\MaintenanceController::class, "runCronJob"])->name("maintenance.cron-jobs.run");
        Route::post("/maintenance/cron-jobs/sync", [\App\Http\Controllers\Admin\MaintenanceController::class, "syncCrontab"])->name("maintenance.cron-jobs.sync");

        // WhatsApp Monitoring
        Route::controller(WhatsAppMonitorController::class)->prefix("whatsapp")->name("whatsapp.")->group(function () {
            Route::get("/", "index")->name("index");
            Route::get("/refresh-status", "refreshStatus")->name("refresh-status");
            Route::get("/qr-code", "getQrCode")->name("qr-code");
            Route::get("/messages", "messages")->name("messages");
        });
        Route::resource("whatsapp/templates", WhatsappTemplateController::class)->names("whatsapp.templates")->except(["show"]);
        Route::post("whatsapp/templates/{template}/test", [WhatsappTemplateController::class, "test"])->name("whatsapp.templates.test");

        // Shein Sync
        Route::get("/shein", [SheinSyncController::class, "index"])->name("shein.index");
        Route::get("/shein/brightdata-sync", [SheinSyncController::class, "brightdataSync"])->name("shein.brightdata-sync");
        Route::post("/shein/brightdata-sync/start", [SheinSyncController::class, "startBrightdataSync"])->name("shein.brightdata-sync.start");
        Route::post("/shein/brightdata-sync/stop", [SheinSyncController::class, "stopBrightdataSync"])->name("shein.brightdata-sync.stop");
        Route::get("/shein/brightdata-sync/status", [SheinSyncController::class, "brightdataSyncStatus"])->name("shein.brightdata-sync.status");
        Route::post("/shein/brightdata-sync/{product}/single", [SheinSyncController::class, "brightdataSyncSingle"])->name("shein.brightdata-sync.single");
        Route::get("/shein/categories", [SheinSyncController::class, "showCategories"])->name("shein.categories");
        Route::post("/shein/sync-otcommerce", [SheinSyncController::class, "syncOtCommerceUsage"])->name("shein.sync-otcommerce");
        Route::get("/shein/logs-stream", [SheinSyncController::class, "logsStream"])->name("shein.logs-stream");
        Route::get("/shein/traffic-products", [SheinSyncController::class, "trafficProducts"])->name("shein.traffic-products");
        Route::post("/shein/traffic-products/import", [SheinSyncController::class, "importTrafficProduct"])->name("shein.traffic-import");
        Route::post("/shein/traffic-products/bulk-import", [SheinSyncController::class, "bulkImportTrafficProducts"])->name("shein.traffic-bulk-import");
        Route::post("/shein/traffic-products/resync-variants", [SheinSyncController::class, "resyncTrafficVariants"])->name("shein.traffic-resync-variants");
        Route::get("/shein/traffic-products/category-counts", [SheinSyncController::class, "trafficCategoryCounts"])->name("shein.traffic-category-counts");
        Route::delete("/shein/traffic-products/clear", [SheinSyncController::class, "clearTrafficProducts"])->name("shein.traffic-clear");
        Route::get("/shein/browse", [SheinApiBrowserController::class, "index"])->name("shein.browse");
        Route::get("/shein/settings", [SheinSyncController::class, "settings"])->name("shein.settings");
        Route::post("/shein/settings", [SheinSyncController::class, "updateSettings"])->name("shein.settings.update");
        Route::post("/shein/update-exchange-rate", [SheinSyncController::class, "updateExchangeRate"])->name("shein.update-exchange-rate");
        Route::post("/shein/api-search", [SheinApiBrowserController::class, "search"])->name("shein.api-search");
        Route::post("/shein/api-category-products", [SheinApiBrowserController::class, "categoryProducts"])->name("shein.api-category-products");
        Route::post("/shein/api-fetch-product", [SheinApiBrowserController::class, "fetchProduct"])->name("shein.api-fetch-product");
        Route::post("/shein/api-import", [SheinApiBrowserController::class, "importToShein"])->name("shein.api-import");
        Route::post("/shein/api-direct-import", [SheinApiBrowserController::class, "directImport"])->name("shein.api-direct-import");
        Route::post("/shein/bulk-select", [SheinSyncController::class, "bulkSelect"])->name("shein.bulk-select");
        Route::post("/shein/bulk-skip", [SheinSyncController::class, "bulkSkip"])->name("shein.bulk-skip");
        Route::post("/shein/bulk-delete", [SheinSyncController::class, "bulkDelete"])->name("shein.bulk-delete");
        Route::post("/shein/clear", [SheinSyncController::class, "clearAll"])->name("shein.clear");
        Route::get("/shein/category/{category}/products", [SheinSyncController::class, "categoryProducts"])->name("shein.category.products");
        Route::post("/shein/category/{category}/sync", [SheinSyncController::class, "syncCategory"])->name("shein.category.sync");
        Route::delete("/shein/category/{category}/clear", [SheinSyncController::class, "clearCategoryProducts"])->name("shein.category.clear");
        Route::get("/shein/{sheinProduct}", [SheinSyncController::class, "show"])->name("shein.show");
        Route::patch("/shein/{sheinProduct}/status", [SheinSyncController::class, "updateStatus"])->name("shein.update-status");
        Route::post("/shein/{sheinProduct}/check-stock", [SheinSyncController::class, "checkStock"])->name("shein.check-stock");
        Route::get("/shein/{sheinProduct}/import", [SheinSyncController::class, "import"])->name("shein.import");
        Route::post("/shein/{sheinProduct}/import", [SheinSyncController::class, "importStore"])->name("shein.import-store");
        Route::delete("/shein/{sheinProduct}", [SheinSyncController::class, "destroy"])->name("shein.destroy");
        Route::post("/shein/{sheinProduct}/quick-import", [SheinApiBrowserController::class, "quickImport"])->name("shein.quick-import");

        // Notifications
        Route::prefix("notifications")->name("notifications.")->group(function () {
            Route::get("/", [\App\Http\Controllers\Admin\AdminNotificationController::class, "index"])->name("index");
            Route::get("/recent", [\App\Http\Controllers\Admin\AdminNotificationController::class, "getRecent"])->name("recent");
            Route::get("/unread-count", [\App\Http\Controllers\Admin\AdminNotificationController::class, "getUnreadCount"])->name("unread-count");
            Route::post("/{id}/mark-read", [\App\Http\Controllers\Admin\AdminNotificationController::class, "markAsRead"])->name("mark-read");
            Route::post("/mark-all-read", [\App\Http\Controllers\Admin\AdminNotificationController::class, "markAllAsRead"])->name("mark-all-read");
            Route::delete("/clear-read", [\App\Http\Controllers\Admin\AdminNotificationController::class, "clearRead"])->name("clear-read");
            Route::delete("/{id}", [\App\Http\Controllers\Admin\AdminNotificationController::class, "destroy"])->name("destroy");
        });

        // 2FA Management
        Route::get("/2fa", [\App\Http\Controllers\Admin\TwoFactorController::class, "index"])->name("2fa.index");
        Route::post("/2fa/enable", [\App\Http\Controllers\Admin\TwoFactorController::class, "enable"])->name("2fa.enable");
        Route::post("/2fa/disable", [\App\Http\Controllers\Admin\TwoFactorController::class, "disable"])->name("2fa.disable");

        // Passkey Management
        Route::prefix("passkeys")->name("passkeys.")->group(function () {
            Route::get("/", [\App\Http\Controllers\Admin\PasskeyController::class, "index"])->name("index");
            Route::get("/challenge", [\App\Http\Controllers\Admin\PasskeyController::class, "challenge"])->name("challenge");
            Route::post("/options", [\App\Http\Controllers\Admin\PasskeyController::class, "options"])->name("options");
            Route::post("/verify", [\App\Http\Controllers\Admin\PasskeyController::class, "verify"])->name("verify");
            Route::post("/register-options", [\App\Http\Controllers\Admin\PasskeyController::class, "createOptions"])->name("register-options");
            Route::post("/", [\App\Http\Controllers\Admin\PasskeyController::class, "store"])->name("store");
            Route::delete("/{passkey}", [\App\Http\Controllers\Admin\PasskeyController::class, "destroy"])->name("destroy");
        });

        // Maintenance Mode API
        Route::prefix("maintenance")->name("maintenance.")->group(function () {
            Route::get("/settings", [\App\Http\Controllers\Admin\MaintenanceController::class, "getMaintenanceSettings"])->name("settings");
            Route::post("/settings", [\App\Http\Controllers\Admin\MaintenanceController::class, "updateMaintenanceSettings"])->name("update");
            Route::post("/enable", [\App\Http\Controllers\Admin\MaintenanceController::class, "enableMaintenance"])->name("enable");
            Route::post("/disable", [\App\Http\Controllers\Admin\MaintenanceController::class, "disableMaintenance"])->name("disable");
        });
    });
});

// API route for counts
Route::get("/api/counts", function () {
    $wishlistCount = auth()->check() ? auth()->user()->wishlists()->count() : 0;
    $cart = app(\App\Services\CartService::class)->findCart();
    $cartCount = $cart ? $cart->items()->sum("quantity") : 0;
    return response()->json(["wishlist_count" => $wishlistCount, "cart_count" => $cartCount]);
})->middleware('throttle:100,1')->name('api.counts');
