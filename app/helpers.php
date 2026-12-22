<?php

if (!function_exists("localized")) {
    function localized($model, string $field): string
    {
        $locale = app()->getLocale();
        $localizedField = $field . "_" . $locale;
        $fallbackField = $field . "_" . config("app.fallback_locale", "en");

        $value = $model->$localizedField ?? $model->$fallbackField ?? $model->$field ?? "";

        if (empty($value) && $locale === "en") {
            $value = $model->{$field . "_ar"} ?? $model->$field ?? "";
        }
        if (empty($value) && $locale === "ar") {
            $value = $model->{$field . "_en"} ?? $model->$field ?? "";
        }

        return $value;
    }
}

if (!function_exists("money")) {
    /**
     * Format an EGP amount for display in the current locale.
     * English: "EGP 1,250"  —  Arabic: "1,250 ج.م"
     */
    function money($amount): string
    {
        $value = number_format((float) $amount, 0);
        return app()->getLocale() === "ar" ? $value . " ج.م" : "EGP " . $value;
    }
}
