<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seeds the exact review-preview catalog: 9 categories, 4 colors,
     * 27 governorates and 12 demo products. Safe to run more than once.
     */
    public function run(): void
    {
        $this->call([
            CategorySeeder::class,
            ColorSeeder::class,
            GovernorateSeeder::class,
            ProductSeeder::class,
        ]);
    }
}
