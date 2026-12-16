<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Color;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $data = CatalogData::get();
        $categories = Category::pluck('id', 'code');
        $colors = Color::pluck('id', 'code');

        DB::transaction(function () use ($data, $categories, $colors) {
            foreach ($data['products'] as $index => $row) {
                Product::updateOrCreate(['slug' => $row['slug']], [
                    'name_ar' => $row['name_ar'],
                    'name_en' => $row['name_en'],
                    'category_id' => $categories[$row['category']],
                    'color_id' => $colors[$row['color']],
                    'price' => $row['price'],
                    // Spec rule: by 0-based index, index % 3 === 2 is preorder.
                    'availability' => $index % 3 === 2 ? Product::PREORDER : Product::READY,
                    'sizes' => $data['sizes'],
                    'sort_order' => $index,
                ]);
            }
        });
    }
}
