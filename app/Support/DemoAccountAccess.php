<?php

namespace App\Support;

use Illuminate\Support\Str;

class DemoAccountAccess
{
    public static function shouldSeed(): bool
    {
        return (bool) config('edukit.seed_demo_accounts')
            && (
                app()->environment(['local', 'testing'])
                || (bool) config('edukit.allow_demo_accounts_online')
            );
    }

    public static function isAllowed(string $email): bool
    {
        $email = Str::lower($email);
        $isDemoAddress = Str::endsWith($email, '@addsecurity.test')
            || Str::endsWith($email, '@edukit.test');

        if (! $isDemoAddress) {
            return true;
        }

        return app()->environment(['local', 'testing']) || self::shouldSeed();
    }
}
