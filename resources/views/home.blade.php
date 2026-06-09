<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Femms — Fashion & Lifestyle</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <header class="border-b border-gray-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                <a href="{{ route('home') }}" class="text-xl font-semibold tracking-tight">Femms</a>
                <nav class="flex items-center gap-4 text-sm">
                    @auth
                        <a href="{{ route('dashboard') }}" class="text-gray-600 hover:text-gray-900">My Account</a>
                        @if (Auth::user()->isAdmin())
                            <a href="{{ url('/admin') }}" class="text-gray-600 hover:text-gray-900">Admin</a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="text-gray-600 hover:text-gray-900">Log in</a>
                        <a href="{{ route('register') }}" class="bg-gray-900 text-white px-4 py-2 rounded-md hover:bg-gray-800">Register</a>
                    @endauth
                </nav>
            </div>
        </header>

        <main>
            <section class="bg-gray-50">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 text-center">
                    <h1 class="text-4xl sm:text-5xl font-semibold tracking-tight text-gray-900">
                        Welcome to Femms
                    </h1>
                    <p class="mt-4 text-lg text-gray-600 max-w-2xl mx-auto">
                        Curated fashion for everyday life. Shop quality pieces shipped worldwide — all prices in USD.
                    </p>
                    <p class="mt-8 text-sm text-gray-500">
                        Storefront coming in Phase 2. Foundation is ready.
                    </p>
                </div>
            </section>
        </main>
    </body>
</html>
