<?php

namespace Database\Seeders;

/**
 * Loads database/data/catalog.php once for all seeders.
 */
final class CatalogData
{
    /** @var array<string, mixed>|null */
    private static ?array $data = null;

    /** @return array<string, mixed> */
    public static function get(): array
    {
        return self::$data ??= require database_path('data/catalog.php');
    }
}
