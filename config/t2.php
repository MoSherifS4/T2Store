<?php

return [
    // Languages the storefront can switch between. The first one is the default.
    'locales' => [
        'ar' => ['dir' => 'rtl', 'intl' => 'ar_EG', 'label' => 'عربي'],
        'en' => ['dir' => 'ltr', 'intl' => 'en_EG', 'label' => 'EN'],
    ],
    'default_locale' => 'ar',

    'currency' => 'EGP',

    'instagram' => [
        'url' => env('T2_INSTAGRAM_URL', 'https://www.instagram.com/t2_store.tito/'),
        'handle' => env('T2_INSTAGRAM_HANDLE', '@t2_store.tito'),
    ],

    'consumer_protection_url' => 'https://cpa.gov.eg/ar-eg/بيانات-اعلامية/ArtMID/654/ArticleID/6790',

    // Business rules (section 6 of the spec). Change here, not in code.
    'shipping' => [
        'cairo_code' => 'cairo',
        'cairo_fee' => 100,
        'other_fee' => 150,
    ],
    'discount' => [
        'code' => 'T2DEMO',
        'rate' => 0.10,
    ],
    'payment' => [
        'deposit' => 150,
        'methods' => ['full', 'deposit'],
        'default' => 'full',
    ],

    'products_per_page' => 12,
    'products_max_per_page' => 48,
];
