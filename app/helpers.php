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