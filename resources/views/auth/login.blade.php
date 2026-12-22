<x-guest-layout>
    <x-authentication-card title="Welcome back" subtitle="Sign in to continue to your AddTech account.">
        <x-slot name="logo"><x-authentication-card-logo /></x-slot>

        <x-validation-errors class="mb-5" />

        <div class="mb-5 rounded-lg border border-red-100 bg-red-50 px-4 py-3 text-xs leading-5 text-slate-700">
            <p class="font-extrabold text-slate-900">Staff use this same sign-in page.</p>
            <p>After sign-in, admins and super admins go to the admin dashboard. Other staff are taken to the workspace for their role.</p>
        </div>

        @session('status')
            <div class="mb-5 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-800">{{ $value }}</div>
        @endsession

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <div>
                <x-label for="email" value="Email address" />
                <div class="relative mt-1.5">
                    <x-ui.icon name="mail" size="size-[18px]" class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400" />
                    <x-input id="email" class="block w-full pl-10" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="you@example.com" />
                </div>
            </div>

            <div x-data="{ showPassword: false }">
                <div class="flex items-center justify-between gap-4">
                    <x-label for="password" value="Password" />
                    @if (Route::has('password.request'))
                        <a class="text-xs font-bold text-red-700 hover:text-[#111111]" href="{{ route('password.request') }}">Forgot password?</a>
                    @endif
                </div>
                <div class="relative mt-1.5">
                    <x-ui.icon name="lock" size="size-[18px]" class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400" />
                    <input id="password" class="h-11 w-full rounded-md border-slate-300 bg-white pl-10 pr-11 text-sm text-slate-900 focus:border-red-600 focus:ring-red-600" :type="showPassword ? 'text' : 'password'" name="password" required autocomplete="current-password">
                    <button type="button" class="absolute right-1.5 top-1/2 grid size-8 -translate-y-1/2 place-items-center text-slate-400 hover:text-slate-700" @click="showPassword = !showPassword" :aria-label="showPassword ? 'Hide password' : 'Show password'">
                        <span x-show="!showPassword"><x-ui.icon name="eye" size="size-[18px]" /></span>
                        <span x-cloak x-show="showPassword"><x-ui.icon name="eye-off" size="size-[18px]" /></span>
                    </button>
                </div>
            </div>

            <label for="remember_me" class="flex w-fit items-center gap-2 text-sm font-medium text-slate-600">
                <x-checkbox id="remember_me" name="remember" class="text-red-700 focus:ring-red-600" />
                <span>Keep me signed in</span>
            </label>

            <x-button class="w-full">Sign in</x-button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-600">Ordering security products? <a href="{{ route('customer.register') }}" class="font-bold text-red-700 hover:text-[#111111]">Create a customer account</a></p>
        <p class="mt-3 text-center text-xs text-slate-500">Join our delivery and supply network through <a href="{{ route('website.join') }}" class="font-bold text-red-700 hover:text-[#111111]">partner applications</a>.</p>
    </x-authentication-card>
</x-guest-layout>
