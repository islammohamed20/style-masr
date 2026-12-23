# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

Style Masr is a bilingual (Arabic/English) fashion store for the Egyptian market: Laravel 11, Blade, Alpine.js, Tailwind 3, Vite, MariaDB. Much of its catalogue is imported from SHEIN.

## This checkout is production

- `/var/www/style-masr` is served directly at https://style-masr.com. PHP and Blade edits are live as soon as the file is saved.
- `/var/www/style-masr-redesign` is a staging copy with its own `.env` (file cache/session, sync queue, mail to the log). It still uses the **live database**, so anything it writes is real data. Preview it with `php artisan serve --host=127.0.0.1 --port=8099`.
- Production `vendor/` is installed with `--no-dev`: Pint and PHPUnit exist only in the staging copy. Don't copy staging's `vendor/` over; run `composer install --no-dev` here.
- Git history lags far behind the working tree (100+ modified files, 2 commits). `git diff` is not a view of your own changes, and `git checkout`/`stash`/`reset` would discard live code. `*.bak*` files are leftovers and are not loaded.

## Commands

```bash
npm run build                       # needed after new Tailwind classes; public/build is git-ignored
php artisan view:clear
vendor/bin/pint path/to/File.php    # staging copy only
php artisan shein:fetch-category {categoryId?}
php artisan shein:purge-invalid
php artisan backup:database --type=database   # or files | full
```

- Don't run `npm run dev` here: it creates `public/hot`, which points the live site's assets at the dev server.
- Don't run `php artisan config:cache`: `VerifyReqableApiKey` reads `REQABLE_API_KEY` with `env()`, which returns null once config is cached.
- `migrate:fresh`, `migrate:refresh`, `migrate:reset` and `db:wipe` are blocked in `AppServiceProvider` unless `APP_ALLOW_DB_RESET=true`.

### Tests: read before running

**Running the Feature suite as configured wipes the live database.** The sqlite lines in `phpunit.xml` are commented out, so tests use the database in `.env`; most Feature tests use `RefreshDatabase`, and the `migrate:fresh` guard above is skipped when `APP_ENV=testing`. `pdo_sqlite` is not installed on this server. Run them from the staging copy against a throwaway MariaDB on another port (`mariadb-install-db` + `mariadbd --no-defaults --datadir=<tmp> --port=33999 --bind-address=127.0.0.1`), with a database name that doesn't exist on the live server:

```bash
DB_HOST=127.0.0.1 DB_PORT=33999 DB_DATABASE=<test_db> DB_USERNAME=<user> DB_PASSWORD=<pw> vendor/bin/phpunit --filter test_guest tests/Feature/GuestCartMergeTest.php
```

Use `127.0.0.1`, not `localhost`: `localhost` goes through the default socket to the live database.

Beyond the Breeze defaults there are `GuestCartMergeTest`, `GuestCheckoutTest`, `PaymentMethodsTest` and `SupplierHiddenTest`. `test_users_can_authenticate_using_the_login_screen` and `test_new_users_can_register` fail because they predate the OTP step.

## Architecture

### Routing and access

- The admin panel is `/control-style` (route names `control-style.*`, middleware `auth` + `admin`, i.e. `users.is_admin`). `/admin/*` only redirects there; README and the other guides still say `/admin`.
- `bootstrap/app.php` holds middleware aliases, CSRF exemptions and trusted proxies. Every web request passes `SetLocale`, `ForceHttps` and `CheckMaintenance`. Maintenance mode is a DB setting, not `artisan down`, with an optional start and end time (`App\Support\MaintenanceWindow`). Admins type those times in Cairo time (`app.store_timezone`), while the app clock (`APP_TIMEZONE`) stays UTC, so they are stored as UTC ISO strings ending in `Z`. The maintenance page is served with status 503.
- `SheinExtensionController` and the `/api/shein/extension/*` endpoints described in the README are not routed.

### SHEIN import

Everything ends up as a `Product` with SKU `SHEIN-<id>`. That prefix is how the rest of the code recognises SHEIN products (stock sync, product page), so don't change it. There are three import paths, and they don't share code:

1. **Via `shein_products`**: admin search and category sync (`SheinApiBrowserController`, `SheinProductSyncService`) store rows with status `pending → selected → imported | skipped`, which an admin then imports (`SheinSyncController::importStore`, or `quickImport`/`directImport`).
2. **`shein:fetch-category`** (also the "fetch" action on a category) publishes products directly.
3. **Reqable traffic**: an HTTP proxy posts captured SHEIN responses to `/api/reqable-report` (`reqable_traffic` table). `SheinSyncController` parses and publishes them from `/control-style/shein/traffic-products`.

Paths 2 and 3 upsert by SKU: re-running them overwrites the name and price and deletes the product's existing images, and may replace its variants. They also hard-code "Product from SHEIN" as the English description.

Paths 1 and 2 get data from `OtCommerceService` (OTCommerce API, via RapidAPI or direct depending on the base URL) and check items with `SheinProductVerifier`.

Live stock: `SheinStockController` (on product page views, cached 3 minutes) and the `SyncSheinStockBatch` job (admin bulk sync) both get HTML from `SheinHtmlFetcher`, which uses BrightData (paid per request) or an external scraper command (`SHEIN_FETCHER`).

`SheinSyncSetting` holds the SAR→EGP rate and markup. The supplier's identity must stay hidden from customers.

Customers must never see the supplier. `HidesSupplier` (trait on `Product`, `CartItem`, `OrderItem`) cleans the text columns on read and write through `SupplierText`; show `public_sku`, not `sku`; `products:hide-supplier` renames old product URLs and picture files (old URLs redirect). All import paths, Reqable included, save new pictures as `sm_`/`sm-` and `Product::setSlugAttribute` strips the supplier from slugs. The live endpoints are `/api/live-product` and `/api/live-stock`.

The old `/shein` pages are retired: the routes redirect to the store, and `SheinBrowseController` and `views/shein` are no longer reachable. Old `cart_items` may still have `is_shein = true` and `product_id = null`, so cart, checkout and order code must handle a missing `product`.

### Orders

`CartService` → `CheckoutService::processCheckout` (creates the order, decrements stock, deletes the cart) → `PaymentService` (`cod`, or the Paymob/Fawry gateways behind `PaymentGatewayInterface`) → `PaymentCallbackController`. Carts belong to a `user_id` or a guest `session_id`; always look up the current one with `CartService::findCart()`.

**Payment methods**: `PaymentService::availableMethods()` is the only source for what customers see and what checkout accepts. A method needs its admin switch (`payment_*_enabled`) and a gateway whose `unavailableReason()` is null. Paymob needs all four `PAYMOB_*` keys, `PAYMOB_LIVE=true` (otherwise only admins see it) and a successful sign-in to its API (cached). Fawry is unfinished and always hidden. Callbacks are trusted only after the signature check *and* asking Paymob for the transaction. Paymob has not been tried with a real account yet.

**Guest checkout** needs no password. `CheckoutController::store` keeps the details in the session (`pending_checkout`) and emails a code; `verify` then finds or creates the account for that email, signs the customer in and orders the *guest* cart, so an older cart saved in the account never slips into the order. `GuestCheckoutService` holds the limits and account rules: admins and inactive users are refused, and a password set on an address nobody ever confirmed is revoked. `users.has_password = false` marks accounts that never chose a password; they are invited to from their second order (`partials/set-password`).

For customers who sign in instead, the `MergeGuestCart` middleware moves the guest cart into the account on the first signed-in request, not on the `Login` event, because the email form signs the user in and out again before the OTP step.

WhatsApp messages go through `WhatsAppService::sendByEvent` with DB templates, and `WhatsappRiskService` can block sending.

### Background work

- `QUEUE_CONNECTION=database`, but no worker for this app is set up on the server, so queued jobs wait until one runs (`php artisan queue:work`). OTP mail uses `afterResponse()` and doesn't need one.
- Nothing runs on a schedule: `routes/console.php` defines none, and the cron jobs added at `/control-style/maintenance` are only `cron_jobs` rows. They run when an admin clicks Run; `app:sync-crontab` imports from the system crontab and never writes to it.

### Data conventions

- Translatable columns are `*_ar` / `*_en`; read them with `localized($model, 'name')`.
- Product price: `price` is the regular price and `sale_price` the discounted one; use `final_price`. `compare_price` appears in some code but is not a column.
- `ProductVariant.attributes` is JSON of attribute value ids whose keys are not reliable attribute ids. Derive the attribute from the value id, as `ProductController::show` does.
- `order_items.variant_details` holds attribute value ids (or plain text): print `$item->variant_label`.
- `Setting::get()` caches for an hour. `Setting::set()` and `SettingsService::updateSettings()` clear that cache; `SettingsService::set()` does not.
- Images may be storage paths or absolute URLs: check for `http` before wrapping in `asset('storage/...')`.

### Storefront UI

- `layouts/frontend.blade.php` includes `partials/lux-chrome` (header, search, mobile menu) and `partials/lux-footer`, and defines the shared JS (`addToCartAjax`, `toggleWishlistAjax`, `showToast`, badge refresh by element id). `partials/product-card` is the one card used on home, listing and related products. Its colour swatches and size boxes come from `App\Support\ProductCardOptions`, which reads already-loaded variants (no per-card queries), maps colour names saved without a code (and colours filed under Size) to a colour, and reads `EUR40`/`CN41-42` as shoe sizes.
- The look is "السوق" (market): header with search, grey page (`ivory`; opt in with `@section('body_bg', 'bg-ivory')`), white 8px cards, one red (`sale`). Fonts: Almarai for Arabic, Figtree for Latin, Montserrat 900 for the image placeholder on product cards only. The logo is `partials/site-logo`: the store's name as lettering only. The owner had the gold emblem removed from the storefront and the browser tab icon; don't bring it back there. The installed app (PWA manifest and `apple-touch-icon`) does use it, on black: `public/images/app-icon-*.png`, made from the emblem uploaded in the settings. An image uploaded in the settings replaces the lettering. Tokens are in `tailwind.config.js` and component classes in `resources/css/app.css` (`panel`, `market-grid`, `btn-*`). In this config `rounded-sm` is 8px and `rounded-lg` 16px. The admin layout loads the same CSS file and still uses the gold `primary-*` scale; don't use `primary-*` in the storefront.
- **Light and dark mode**: `html.dark`, set before first paint by a script in the layout (the customer's choice in `localStorage.sm_mode`, else light: the owner wants light on a first visit whatever the device setting; `toggleTheme()` switches). `ink`, `paper`, `bar`, `ivory`, `line`, `muted` and `sand` are CSS variables (`--c-*` in `app.css`) that flip by themselves. Text on `bg-ink` must be `text-paper`, not `text-white`; `bg-white`, greys and tinted boxes are re-coloured by the `html.dark` rules in `app.css`. Avoid fixed hex colours in storefront views. Use `bg-paper`, not `bg-white`, on anything with a hover colour: the `html.dark .bg-white` rule is `!important`, so it beats `hover:bg-*`, and `@apply bg-white` inside a component class copies that rule into the component too. `errors/404.blade.php` is stand-alone (no layout) because unmatched URLs reach it without the web middleware. The store says "السلة"/"cart", not "bag".
- `StorefrontService::categories()` (cached 10 minutes as `storefront_categories`) feeds the header, menu and home; it hides categories without products and borrows a product photo when a category has no picture of its own. The home product rows (deals, best sellers, new in, budget; up to 12 each) and the category strip are full-width sideways-scrolling rows (`hScroll()` in `home.blade.php`, arrows in `partials/hscroll-arrows`); a row hides itself when it has fewer than two products. The product page has no buy-now button (the owner removed it); guests see a sign-in prompt instead of the review form, and `/login?return=/path` brings them back (same-site paths only).
- The home feed tabs and "load more" fetch the listing page and take `#products-grid` and `#load-more-btn` from it, so keep those ids. Random order is seeded (`seed` in the URL) so that pages don't repeat products.
- New strings go in the `ui` group of both `lang/ar/messages.php` and `lang/en/messages.php`. Format prices with `money()`. Use logical utilities (`ms-`, `pe-`, `start-`) so both RTL and LTR work; never hard-code `dir="rtl"`.
- `SetLocale` picks the language: session choice, then visitor country (`CF-IPCountry` or `storage/app/geoip/dbip-country-lite.mmdb`, which is not in git), then browser language.
- The served service worker is `public/sw.js`; the `sw.js` in the project root is a different, unused copy.
