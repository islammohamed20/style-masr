<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /** Arab League member states (ISO 3166-1 alpha-2) — these visitors get Arabic by default. */
    private const ARABIC_COUNTRIES = [
        'EG', 'SA', 'AE', 'KW', 'QA', 'BH', 'OM', 'JO', 'LB', 'SY', 'IQ', 'PS', 'YE',
        'LY', 'TN', 'DZ', 'MA', 'SD', 'MR', 'SO', 'DJ', 'KM',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        // 1) An explicit choice (language switcher) always wins.
        $locale = Session::get('locale');

        // 2) First visit: pick a language from the visitor's country, then their browser.
        if (!in_array($locale, ['ar', 'en'], true)) {
            $locale = $this->detect($request);
            Session::put('locale', $locale);
            Session::put('locale_auto', true);
        }

        App::setLocale($locale);

        return $next($request);
    }

    private function detect(Request $request): string
    {
        $country = $this->country($request);
        if ($country !== null) {
            return in_array($country, self::ARABIC_COUNTRIES, true) ? 'ar' : 'en';
        }

        // No country available: fall back to the browser's preferred language.
        $preferred = strtolower((string) $request->getPreferredLanguage(['ar', 'en']));
        if (str_starts_with($preferred, 'ar') || str_starts_with($preferred, 'en')) {
            return substr($preferred, 0, 2);
        }

        return config('app.locale', 'ar') === 'en' ? 'en' : 'ar';
    }

    private function country(Request $request): ?string
    {
        // Cloudflare (or another proxy) may already tell us the country.
        $header = strtoupper((string) $request->header('CF-IPCountry', ''));
        if (preg_match('/^[A-Z]{2}$/', $header) && $header !== 'XX' && $header !== 'T1') {
            return $header;
        }

        // Local DB-IP Lite country database (CC BY 4.0, https://db-ip.com).
        $db = storage_path('app/geoip/dbip-country-lite.mmdb');
        if (!class_exists(\MaxMind\Db\Reader::class) || !is_file($db)) {
            return null;
        }

        try {
            $reader = new \MaxMind\Db\Reader($db);
            $record = $reader->get((string) $request->ip());
            $reader->close();
            $code = $record['country']['iso_code'] ?? null;

            return is_string($code) ? strtoupper($code) : null;
        } catch (\Throwable $e) {
            return null;
        }
    }
}
