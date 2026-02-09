<?php

if (! function_exists('localized_field')) {
    /**
     * Get the localized field name based on current locale
     *
     * @param string $field Base field name (e.g., 'name')
     * @return string Localized field name (e.g., 'name_ar' or 'name_en')
     */
    function localized_field(string $field): string
    {
        $locale = app()->getLocale();
        return "{$field}_{$locale}";
    }
}

if (! function_exists('get_localized')) {
    /**
     * Get localized value from model
     *
     * @param object $model
     * @param string $field
     * @return mixed
     */
    function get_localized($model, string $field)
    {
        $localizedField = localized_field($field);
        return $model->{$localizedField} ?? $model->{$field};
    }
}
