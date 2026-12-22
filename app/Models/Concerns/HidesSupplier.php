<?php

namespace App\Models\Concerns;

use App\Support\SupplierText;

/**
 * Keeps the supplier's name out of the columns listed in $supplierText, both for rows
 * already saved with it and for anything saved from now on (all import paths included).
 */
trait HidesSupplier
{
    public function getAttributeValue($key)
    {
        $value = parent::getAttributeValue($key);

        return is_string($value) && in_array($key, $this->supplierText, true) ? SupplierText::clean($value) : $value;
    }

    public function setAttribute($key, $value)
    {
        return parent::setAttribute($key, is_string($value) && in_array($key, $this->supplierText, true) ? SupplierText::clean($value) : $value);
    }

    public function attributesToArray()
    {
        $attributes = parent::attributesToArray();

        foreach ($this->supplierText as $key) {
            if (is_string($attributes[$key] ?? null)) {
                $attributes[$key] = SupplierText::clean($attributes[$key]);
            }
        }

        return $attributes;
    }
}
