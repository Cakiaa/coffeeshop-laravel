<?php

return [
    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],
    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    // --- Social login ---
    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URI'),
    ],
    'apple' => [
        'client_id' => env('APPLE_CLIENT_ID'),
        'client_secret' => env('APPLE_CLIENT_SECRET'),
        'redirect' => env('APPLE_REDIRECT_URI'),
    ],

    // --- Payment gateways ---
    'midtrans' => [
        'server_key' => env('MIDTRANS_SERVER_KEY'),
        'client_key' => env('MIDTRANS_CLIENT_KEY'),
        'is_production' => (bool) env('MIDTRANS_IS_PRODUCTION', false),
    ],
    'doku' => [
        'client_id' => env('DOKU_CLIENT_ID'),
        'secret_key' => env('DOKU_SECRET_KEY'),
        'is_production' => (bool) env('DOKU_IS_PRODUCTION', false),
    ],
    'bank_transfer' => [
        'bank_name' => env('BANK_NAME', 'Bank BCA'),
        'account_number' => env('BANK_ACCOUNT_NUMBER', '1234567890'),
        'account_holder' => env('BANK_ACCOUNT_HOLDER', 'PT Kopi Nusantara'),
    ],
    'qris' => [
        'static_image' => env('QRIS_STATIC_IMAGE'),
    ],
    'payment' => [
        'simulation' => (bool) env('PAYMENT_SIMULATION', true),
    ],
    'auth_demo' => [
        'allow' => (bool) env('ALLOW_DEMO_LOGIN', true),
    ],

    // --- Shipping (RajaOngkir) ---
    'rajaongkir' => [
        'key'    => env('RAJAONGKIR_KEY', ''),
        'origin' => env('RAJAONGKIR_ORIGIN', '501'), // ID kota asal (default: Jakarta Selatan)
        'tier'   => env('RAJAONGKIR_TIER', 'starter'), // starter | basic | pro
    ],
];
