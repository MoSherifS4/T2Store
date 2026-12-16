<?php

namespace Database\Seeders;

use App\Models\Governorate;
use Illuminate\Database\Seeder;

class GovernorateSeeder extends Seeder
{
    public function run(): void
    {
        foreach (CatalogData::get()['governorates'] as $index => $row) {
            Governorate::updateOrCreate(['code' => $row['code']], $row + ['sort_order' => $index]);
        }
    }
}
