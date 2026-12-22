<?php

return [
    'bootstrap_admin_email' => env('ADDSECURITY_BOOTSTRAP_ADMIN_EMAIL'),
    'bootstrap_admin_password' => env('ADDSECURITY_BOOTSTRAP_ADMIN_PASSWORD'),
    'seed_demo_accounts' => env('ADDSECURITY_SEED_DEMO_ACCOUNTS', false),
    'allow_demo_accounts_online' => env('ADDSECURITY_ALLOW_DEMO_ACCOUNTS_ONLINE', false),
    'payment_mode' => env('ADDSECURITY_PAYMENT_MODE', 'flutterwave'),
    'allow_demo_payments_online' => env('ADDSECURITY_ALLOW_DEMO_PAYMENTS_ONLINE', false),
    'allow_demo_inventory_reset_online' => env('ADDSECURITY_ALLOW_DEMO_INVENTORY_RESET_ONLINE', false),
    'go_live_reset_enabled' => env('ADDSECURITY_GO_LIVE_RESET_ENABLED', false),
];
