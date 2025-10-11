<?php
// Simple env loader for InfinityFree (no Composer dotEnv)
$ENV = [
    'APP_ENV' => getenv('APP_ENV') ?: 'production',
    'APP_URL' => getenv('APP_URL') ?: '',
    'DB_HOST' => getenv('DB_HOST') ?: 'localhost',
    'DB_PORT' => getenv('DB_PORT') ?: '3306',
    'DB_NAME' => getenv('DB_NAME') ?: 'car_rental',
    'DB_USER' => getenv('DB_USER') ?: 'root',
    'DB_PASS' => getenv('DB_PASS') ?: '',
    'CURRENCY' => 'PHP',
    'CURRENCY_SYMBOL' => '₱',
    'PAYPAL_CLIENT_ID' => getenv('PAYPAL_CLIENT_ID') ?: '',
    'PAYPAL_SECRET' => getenv('PAYPAL_SECRET') ?: '',
    'STRIPE_SECRET_KEY' => getenv('STRIPE_SECRET_KEY') ?: '',
    'PAYMONGO_SECRET_KEY' => getenv('PAYMONGO_SECRET_KEY') ?: '',
    'GCASH_MERCHANT_ID' => getenv('GCASH_MERCHANT_ID') ?: '',
    'PAYMAYA_PUBLIC_KEY' => getenv('PAYMAYA_PUBLIC_KEY') ?: '',
    'PAYMAYA_SECRET_KEY' => getenv('PAYMAYA_SECRET_KEY') ?: '',
];
