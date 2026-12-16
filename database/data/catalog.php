<?php

/*
|--------------------------------------------------------------------------
| T2 review-preview catalog
|--------------------------------------------------------------------------
| Single source for the seeders. Every piece is an illustrated demo with a
| sample price — not real merchandise. Order matters: it is the default
| "sort by" order and drives the availability rule (index % 3 === 2 => preorder).
*/

return [
    'categories' => [
        ['code' => 'all',       'name_ar' => 'كل القطع',  'name_en' => 'All pieces'],
        ['code' => 'jackets',   'name_ar' => 'جاكيتات',   'name_en' => 'Jackets'],
        ['code' => 'pants',     'name_ar' => 'بناطيل',    'name_en' => 'Pants'],
        ['code' => 'skirts',    'name_ar' => 'جيبات',     'name_en' => 'Skirts'],
        ['code' => 'cardigans', 'name_ar' => 'كارديجان',  'name_en' => 'Cardigans'],
        ['code' => 'pullovers', 'name_ar' => 'بلوفرات',   'name_en' => 'Pullovers'],
        ['code' => 'dresses',   'name_ar' => 'فساتين',    'name_en' => 'Dresses'],
        ['code' => 'tops',      'name_ar' => 'توبات',     'name_en' => 'Tops'],
        ['code' => 'blouses',   'name_ar' => 'بلوزات',    'name_en' => 'Blouses'],
    ],

    // hex = garment fill used by the illustrations and the swatches.
    'colors' => [
        ['code' => 'ivory',    'name_ar' => 'عاجي',  'name_en' => 'Ivory',    'hex' => '#E4E0D0'],
        ['code' => 'olive',    'name_ar' => 'زيتوني', 'name_en' => 'Olive',    'hex' => '#7B8A64'],
        ['code' => 'charcoal', 'name_ar' => 'فحمي',  'name_en' => 'Charcoal', 'hex' => '#4A4943'],
        ['code' => 'sand',     'name_ar' => 'رملي',  'name_en' => 'Sand',     'hex' => '#B9A998'],
    ],

    'sizes' => ['S', 'M', 'L', 'XL'],

    'products' => [
        ['slug' => 'relaxed-jacket',    'name_ar' => 'جاكيت بقصّة مريحة', 'name_en' => 'Relaxed jacket',        'category' => 'jackets',   'price' => 890, 'color' => 'sand'],
        ['slug' => 'wide-leg-pants',    'name_ar' => 'بنطلون واسع الساق', 'name_en' => 'Wide-leg trousers',     'category' => 'pants',     'price' => 650, 'color' => 'ivory'],
        ['slug' => 'everyday-cardigan', 'name_ar' => 'كارديجان يومي',     'name_en' => 'Everyday cardigan',     'category' => 'cardigans', 'price' => 720, 'color' => 'olive'],
        ['slug' => 'flowing-skirt',     'name_ar' => 'جيبة انسيابية',     'name_en' => 'Flowing skirt',         'category' => 'skirts',    'price' => 590, 'color' => 'charcoal'],
        ['slug' => 'soft-pullover',     'name_ar' => 'بلوفر ناعم',        'name_en' => 'Soft-knit pullover',    'category' => 'pullovers', 'price' => 680, 'color' => 'ivory'],
        ['slug' => 'essential-dress',   'name_ar' => 'فستان بسيط',        'name_en' => 'Essential dress',       'category' => 'dresses',   'price' => 950, 'color' => 'sand'],
        ['slug' => 'classic-blouse',    'name_ar' => 'بلوزة كلاسيكية',    'name_en' => 'Classic blouse',        'category' => 'blouses',   'price' => 620, 'color' => 'ivory'],
        ['slug' => 'everyday-top',      'name_ar' => 'توب يومي',          'name_en' => 'Everyday top',          'category' => 'tops',      'price' => 420, 'color' => 'olive'],
        ['slug' => 'light-jacket',      'name_ar' => 'جاكيت خفيف',        'name_en' => 'Lightweight jacket',    'category' => 'jackets',   'price' => 820, 'color' => 'charcoal'],
        ['slug' => 'straight-pants',    'name_ar' => 'بنطلون مستقيم',     'name_en' => 'Straight-leg trousers', 'category' => 'pants',     'price' => 610, 'color' => 'sand'],
        ['slug' => 'long-cardigan',     'name_ar' => 'كارديجان طويل',     'name_en' => 'Longline cardigan',     'category' => 'cardigans', 'price' => 790, 'color' => 'ivory'],
        ['slug' => 'pleated-skirt',     'name_ar' => 'جيبة بكسرات',       'name_en' => 'Pleated skirt',         'category' => 'skirts',    'price' => 640, 'color' => 'olive'],
    ],

    // Exact dropdown order.
    'governorates' => [
        ['code' => 'cairo',          'name_ar' => 'القاهرة',       'name_en' => 'Cairo'],
        ['code' => 'giza',           'name_ar' => 'الجيزة',        'name_en' => 'Giza'],
        ['code' => 'alexandria',     'name_ar' => 'الإسكندرية',    'name_en' => 'Alexandria'],
        ['code' => 'dakahlia',       'name_ar' => 'الدقهلية',      'name_en' => 'Dakahlia'],
        ['code' => 'red-sea',        'name_ar' => 'البحر الأحمر',  'name_en' => 'Red Sea'],
        ['code' => 'beheira',        'name_ar' => 'البحيرة',       'name_en' => 'Beheira'],
        ['code' => 'fayoum',         'name_ar' => 'الفيوم',        'name_en' => 'Fayoum'],
        ['code' => 'gharbia',        'name_ar' => 'الغربية',       'name_en' => 'Gharbia'],
        ['code' => 'ismailia',       'name_ar' => 'الإسماعيلية',   'name_en' => 'Ismailia'],
        ['code' => 'monufia',        'name_ar' => 'المنوفية',      'name_en' => 'Monufia'],
        ['code' => 'minya',          'name_ar' => 'المنيا',        'name_en' => 'Minya'],
        ['code' => 'qalyubia',       'name_ar' => 'القليوبية',     'name_en' => 'Qalyubia'],
        ['code' => 'new-valley',     'name_ar' => 'الوادي الجديد', 'name_en' => 'New Valley'],
        ['code' => 'suez',           'name_ar' => 'السويس',        'name_en' => 'Suez'],
        ['code' => 'aswan',          'name_ar' => 'أسوان',         'name_en' => 'Aswan'],
        ['code' => 'assiut',         'name_ar' => 'أسيوط',         'name_en' => 'Assiut'],
        ['code' => 'beni-suef',      'name_ar' => 'بني سويف',      'name_en' => 'Beni Suef'],
        ['code' => 'port-said',      'name_ar' => 'بورسعيد',       'name_en' => 'Port Said'],
        ['code' => 'damietta',       'name_ar' => 'دمياط',         'name_en' => 'Damietta'],
        ['code' => 'sharqia',        'name_ar' => 'الشرقية',       'name_en' => 'Sharqia'],
        ['code' => 'south-sinai',    'name_ar' => 'جنوب سيناء',    'name_en' => 'South Sinai'],
        ['code' => 'kafr-el-sheikh', 'name_ar' => 'كفر الشيخ',     'name_en' => 'Kafr El Sheikh'],
        ['code' => 'matrouh',        'name_ar' => 'مطروح',         'name_en' => 'Matrouh'],
        ['code' => 'luxor',          'name_ar' => 'الأقصر',        'name_en' => 'Luxor'],
        ['code' => 'qena',           'name_ar' => 'قنا',           'name_en' => 'Qena'],
        ['code' => 'north-sinai',    'name_ar' => 'شمال سيناء',    'name_en' => 'North Sinai'],
        ['code' => 'sohag',          'name_ar' => 'سوهاج',         'name_en' => 'Sohag'],
    ],
];
