<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        @php
            $pageTitle = trim($__env->yieldContent('title')) ?: 'Femms — Luxury Fashion';
            $pageDescription = $metaDescription ?? null;
            $pageUrl = url()->current();
            $pageImage = $metaImage ?? asset('images/placeholder-product.svg');
        @endphp
        <title>{{ $pageTitle }}</title>
        @if ($pageDescription)
            <meta name="description" content="{{ $pageDescription }}">
            <meta property="og:description" content="{{ $pageDescription }}">
            <meta name="twitter:description" content="{{ $pageDescription }}">
        @endif
        <meta property="og:title" content="{{ $pageTitle }}">
        <meta property="og:type" content="website">
        <meta property="og:url" content="{{ $pageUrl }}">
        <meta property="og:image" content="{{ $pageImage }}">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{ $pageTitle }}">
        <link rel="canonical" href="{{ $pageUrl }}">
        <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
        <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=cormorant-garamond:400,500,600,700|jost:300,400,500,600&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-luxury-black antialiased bg-luxury-cream">
        <header class="border-b border-luxury-gold/20 sticky top-0 bg-luxury-cream/95 backdrop-blur-sm z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="h-16 sm:h-20 flex items-center justify-between gap-4">
                    <a href="{{ route('home') }}" class="shrink-0 group flex items-center gap-3">
                        <img src="{{ asset('images/logo-wordmark.svg') }}" alt="F E M M S" class="h-6 sm:h-7 hidden sm:block">
                        <span class="sm:hidden font-display text-xl font-semibold tracking-[0.3em] text-luxury-gold">FEMMS</span>
                    </a>

                    <form action="{{ route('shop.index') }}" method="GET" class="hidden md:flex flex-1 max-w-md mx-4">
                        <input
                            type="search"
                            name="q"
                            value="{{ request('q') }}"
                            placeholder="Search by name or SKU…"
                            class="w-full rounded-l-sm border-luxury-gold/30 bg-white shadow-sm focus:border-luxury-gold focus:ring-luxury-gold text-sm"
                        >
                        <button type="submit" class="bg-luxury-black text-luxury-cream px-4 rounded-r-sm text-sm hover:bg-luxury-gold hover:text-luxury-black transition-colors">
                            Search
                        </button>
                    </form>

                    <nav class="flex items-center gap-3 sm:gap-5 text-sm shrink-0">
                        <a href="{{ route('shop.index') }}" class="text-luxury-black/70 hover:text-luxury-gold transition-colors hidden sm:inline tracking-wide">Shop</a>
                        <a href="{{ route('orders.track') }}" class="text-luxury-black/70 hover:text-luxury-gold transition-colors hidden lg:inline tracking-wide">Track order</a>
                        <span class="text-luxury-gold/40 hidden sm:inline">|</span>
                        <a href="{{ route('cart.index') }}" class="text-luxury-black/70 hover:text-luxury-gold transition-colors tracking-wide">
                            Cart <span class="text-luxury-gold font-medium">({{ $cartCount ?? 0 }})</span>
                        </a>
                        @auth
                            <a href="{{ route('dashboard') }}" class="text-luxury-black/70 hover:text-luxury-gold transition-colors hidden sm:inline">Account</a>
                            @if (Auth::user()->isAdmin())
                                <a href="{{ url('/admin') }}" class="text-luxury-black/70 hover:text-luxury-gold transition-colors hidden sm:inline">Admin</a>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="text-luxury-black/70 hover:text-luxury-gold transition-colors hidden sm:inline">Log in</a>
                            <a href="{{ route('register') }}" class="btn-primary btn-sm hidden sm:inline-flex">Register</a>
                        @endauth
                    </nav>
                </div>

                <form action="{{ route('shop.index') }}" method="GET" class="md:hidden pb-3">
                    <input
                        type="search"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Search products…"
                        class="input-field"
                    >
                </form>
            </div>
        </header>

        @if (session('success'))
            <div class="bg-luxury-gold/10 border-b border-luxury-gold/30">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 text-sm text-luxury-black">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-50 border-b border-red-100">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 text-sm text-red-800">
                    {{ $errors->first() }}
                </div>
            </div>
        @endif

        <main>
            @yield('content')
        </main>

        <footer class="bg-luxury-black text-luxury-cream mt-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">
                    <div class="sm:col-span-2 lg:col-span-1">
                        <img src="{{ asset('images/logo-wordmark.svg') }}" alt="F E M M S" class="h-7 mb-4 brightness-0 invert opacity-90">
                        <p class="text-sm text-luxury-cream/60 leading-relaxed max-w-xs">
                            Curated luxury fashion for the modern wardrobe. Timeless pieces, exceptional quality, delivered worldwide.
                        </p>
                    </div>
                    <div>
                        <h3 class="section-subheading text-luxury-gold mb-4">Shop</h3>
                        <nav class="flex flex-col gap-2 text-sm text-luxury-cream/70">
                            <a href="{{ route('shop.index') }}" class="hover:text-luxury-gold transition-colors">All products</a>
                            <a href="{{ route('cart.index') }}" class="hover:text-luxury-gold transition-colors">Shopping cart</a>
                            <a href="{{ route('orders.track') }}" class="hover:text-luxury-gold transition-colors">Track order</a>
                        </nav>
                    </div>
                    <div>
                        <h3 class="section-subheading text-luxury-gold mb-4">Policies</h3>
                        <nav class="flex flex-col gap-2 text-sm text-luxury-cream/70">
                            <a href="{{ route('policies.shipping') }}" class="hover:text-luxury-gold transition-colors">Shipping</a>
                            <a href="{{ route('policies.returns') }}" class="hover:text-luxury-gold transition-colors">Returns</a>
                            <a href="{{ route('policies.privacy') }}" class="hover:text-luxury-gold transition-colors">Privacy</a>
                        </nav>
                    </div>
                    <div>
                        <h3 class="section-subheading text-luxury-gold mb-4">Account</h3>
                        <nav class="flex flex-col gap-2 text-sm text-luxury-cream/70">
                            @auth
                                <a href="{{ route('dashboard') }}" class="hover:text-luxury-gold transition-colors">My account</a>
                            @else
                                <a href="{{ route('login') }}" class="hover:text-luxury-gold transition-colors">Log in</a>
                                <a href="{{ route('register') }}" class="hover:text-luxury-gold transition-colors">Create account</a>
                            @endauth
                        </nav>
                    </div>
                </div>
                <div class="border-t border-luxury-cream/10 mt-12 pt-8 flex flex-col sm:flex-row justify-between gap-4 text-sm text-luxury-cream/50">
                    <p>&copy; {{ date('Y') }} F E M M S. All prices in USD.</p>
                    <p class="tracking-wide">Luxury Fashion · Crafted with care</p>
                </div>
            </div>
        </footer>
        @stack('scripts')
    </body>
</html>
