<?php

namespace App\Models\Concerns;

/**
 * Models that store their name as name_ar / name_en.
 */
trait HasLocalizedName
{
    public function localizedName(?string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();

        return (string) ($locale === 'en' ? $this->name_en : $this->name_ar);
    }
}
