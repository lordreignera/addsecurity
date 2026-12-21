<?php

namespace Database\Seeders;

use App\Models\User;
use App\Support\DemoAccountAccess;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use RuntimeException;

class InitialAdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = Str::lower(trim((string) config('addsecurity.bootstrap_admin_email')));
        $password = (string) config('addsecurity.bootstrap_admin_password');

        if ($email === '' && $password === '') {
            $hasUsableAdmin = User::role('super-admin')->where('is_active', true)->get()
                ->contains(fn (User $user): bool => DemoAccountAccess::isAllowed($user->email));

            if (! $hasUsableAdmin && ! app()->environment('testing')) {
                throw new RuntimeException('No usable super administrator exists. Set ADDSECURITY_BOOTSTRAP_ADMIN_EMAIL and ADDSECURITY_BOOTSTRAP_ADMIN_PASSWORD before seeding this deployment.');
            }

            return;
        }

        if ($email === '' || $password === '') {
            throw new RuntimeException('Set both ADDSECURITY_BOOTSTRAP_ADMIN_EMAIL and ADDSECURITY_BOOTSTRAP_ADMIN_PASSWORD.');
        }

        if (! filter_var($email, FILTER_VALIDATE_EMAIL) || Str::endsWith($email, '.test')) {
            throw new RuntimeException('The bootstrap administrator needs a real email address outside the reserved .test domain.');
        }

        if (mb_strlen($password) < 16) {
            throw new RuntimeException('The bootstrap administrator password must contain at least 16 characters.');
        }

        $user = User::where('email', $email)->first();

        if ($user && (! $user->hasRole('super-admin') || ! $user->is_active)) {
            throw new RuntimeException('The bootstrap administrator email belongs to an existing account that cannot be promoted automatically.');
        }

        if (! $user) {
            $user = User::create([
                'name' => 'AddTech Super Administrator',
                'email' => $email,
                'password' => $password,
                'email_verified_at' => now(),
                'is_active' => true,
                'must_change_password' => true,
            ]);
            $user->assignRole('super-admin');
        }

        $this->command?->info("Super administrator ready: {$email}");
    }
}
