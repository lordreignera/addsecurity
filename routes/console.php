<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Minishlink\WebPush\VAPID;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

$generateVapidKeys = function (): int {
    try {
        $keys = VAPID::createVapidKeys();
    } catch (Throwable) {
        $this->error('Could not generate VAPID keys. Check that PHP OpenSSL is enabled and its configuration file is available.');

        $bundledOpenSslFile = dirname(PHP_BINARY).DIRECTORY_SEPARATOR.'extras'.DIRECTORY_SEPARATOR.'ssl'.DIRECTORY_SEPARATOR.'openssl.cnf';

        if (PHP_OS_FAMILY === 'Windows' && is_file($bundledOpenSslFile)) {
            $this->line('For this WAMP PHP installation, run in PowerShell:');
            $this->line('$env:OPENSSL_CONF = "'.$bundledOpenSslFile.'"; php artisan addsecurity:generate-vapid-keys');
            $this->comment('OPENSSL_CONF must be set before PHP starts.');
        }

        return 1;
    }

    $this->line('VAPID_PUBLIC_KEY='.$keys['publicKey']);
    $this->line('VAPID_PRIVATE_KEY='.$keys['privateKey']);
    $this->comment('Store these values securely in the application environment. Do not commit the private key.');
    return 0;
};

Artisan::command('addsecurity:generate-vapid-keys', $generateVapidKeys)
    ->purpose('Generate a VAPID key pair for installed-app push notifications');
