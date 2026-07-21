<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <header class="site-header site-header--guest">
            <h1 class="site-header__brand">
                <a href="{{ route('items.index') }}">
                    <img
                        src="{{ asset('images/coachtech-logo.png') }}"
                        alt="COACHTECH"
                        class="site-header__logo"
                    >
                </a>
            </h1>
        </header>

        <main class="guest-main">
            {{ $slot }}
        </main>
    </body>
</html>
