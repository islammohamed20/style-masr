<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

/**
 * Maintenance mode with an optional start and end time.
 *
 * The admin types times in the store's time zone (config app.store_timezone, Cairo),
 * while the app clock is UTC: times are stored as UTC ISO strings with "Z".
 * Older values without a zone were typed in store time, so they are read that way.
 */
class MaintenanceWindow
{
    public const OFF = 'off';
    public const SCHEDULED = 'scheduled';
    public const ACTIVE = 'active';

    public static function timezone(): string
    {
        return config('app.store_timezone', 'Africa/Cairo');
    }

    /** "2026-12-23T02:00" typed in store time → "2026-12-23T00:00:00Z", or null when empty. */
    public static function fromInput(?string $value): ?string
    {
        if ($value === null || trim($value) === '') {
            return null;
        }

        return Carbon::parse($value, self::timezone())->utc()->toIso8601ZuluString();
    }

    public static function parse(?string $value): ?Carbon
    {
        if ($value === null || trim($value) === '') {
            return null;
        }

        $hasZone = (bool) preg_match('/(Z|[+-]\d{2}:?\d{2})$/i', trim($value));

        return Carbon::parse($value, $hasZone ? null : self::timezone())->utc();
    }

    public static function from(): ?Carbon
    {
        return self::parse(Setting::get('maintenance_from'));
    }

    public static function until(): ?Carbon
    {
        return self::parse(Setting::get('maintenance_until'));
    }

    /** Off, scheduled (switched on, start time not reached) or active. Ends the window once its end time has passed. */
    public static function state(): string
    {
        if (! Setting::get('maintenance_mode', false)) {
            return self::OFF;
        }

        $until = self::until();
        if ($until && now()->greaterThanOrEqualTo($until)) {
            self::turnOff();

            return self::OFF;
        }

        $from = self::from();

        return $from && now()->lessThan($from) ? self::SCHEDULED : self::ACTIVE;
    }

    public static function turnOff(): void
    {
        Setting::set('maintenance_mode', false, 'boolean', 'maintenance');
        self::forget('maintenance_from');
        self::forget('maintenance_until');
    }

    /** Store or remove a time setting; the setting cache is cleared either way. */
    public static function put(string $key, ?string $isoUtc): void
    {
        $isoUtc === null ? self::forget($key) : Setting::set($key, $isoUtc, 'string', 'maintenance');
    }

    public static function forget(string $key): void
    {
        Setting::where('key', $key)->delete();
        Cache::forget("setting:{$key}");
    }

    /** For the admin page: the time in store time, as shown and as a datetime-local value. */
    public static function display(?Carbon $time): ?array
    {
        if (! $time) {
            return null;
        }

        $local = $time->copy()->setTimezone(self::timezone());

        return [
            'iso' => $time->toIso8601ZuluString(),
            'text' => $local->format('Y-m-d h:i') . ' ' . ($local->format('A') === 'AM' ? 'ص' : 'م'),
            'input' => $local->format('Y-m-d\TH:i'),
        ];
    }
}
