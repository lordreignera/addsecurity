<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="session-heartbeat-url" content="{{ route('session.heartbeat', absolute: false) }}">
        <title>@yield('title', config('app.name', 'AddTech'))</title>
        <link rel="icon" type="image/jpeg" href="{{ asset('images/log.jpeg') }}">
        <x-pwa-meta />
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body @if (auth()->check()) data-session-timeout-ms="{{ max(60, (int) config('session.idle_timeout_minutes', 5) * 60 * 1000) }}" data-session-warning-ms="{{ max(0, (int) config('session.idle_warning_seconds', 60) * 1000) }}" data-session-logout-url="{{ route('logout', absolute: false) }}" data-session-login-url="{{ route('login', absolute: false) }}" @endif @if (auth()->check() || request()->routeIs('website.quote.show')) data-private-page @endif class="overflow-x-hidden bg-slate-50 pb-16 text-slate-950 antialiased sm:pb-0" style="font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;">
        @include('website.partials.navbar')

        <main>
            @yield('content')
        </main>

        @include('website.partials.footer')
        @include('website.partials.whatsapp-chat')
        @stack('scripts')
        <x-session-expiry-notice />
        <x-pwa-install-prompt />
    </body>
</html>
