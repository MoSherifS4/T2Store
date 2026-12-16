<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach (CatalogData::get()['categories'] as $index => $row) {
            Category::updateOrCreate(['code' => $row['code']], $row + ['sort_order' => $index]);
        }
    }
}
