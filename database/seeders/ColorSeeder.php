<?php

namespace Database\Seeders;

use App\Models\Color;
use Illuminate\Database\Seeder;

class ColorSeeder extends Seeder
{
    public function run(): void
    {
        foreach (CatalogData::get()['colors'] as $index => $row) {
            Color::updateOrCreate(['code' => $row['code']], $row + ['sort_order' => $index]);
        }
    }
}
