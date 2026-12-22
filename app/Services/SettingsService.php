<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

class SettingsService extends BaseService
{
    public static function get(string $key, mixed $default = null): mixed
    {
        $setting = Setting::where("key", $key)->first();
        return $setting ? $setting->value : $default;
    }

    public static function set(string $key, mixed $value, string $type = "string", string $group = "general"): Setting
    {
        return Setting::updateOrCreate(
            ["key" => $key],
            ["value" => $value, "type" => $type, "group" => $group]
        );
    }

    public static function getGroup(string $group): array
    {
        return Setting::where("group", $group)->pluck("value", "key")->toArray();
    }

    public function updateSettings(array $settings): void
    {
        foreach ($settings as $key => $value) {
            if ($value === null || $value === '') {
                // Delete the setting if value is null or empty string (for clearing files/fields)
                Setting::where("key", $key)->delete();
            } else {
                Setting::updateOrCreate(
                    ["key" => $key],
                    ["value" => $value]
                );
            }

            Cache::forget("setting:{$key}");
        }
    }
}