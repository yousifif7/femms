@extends('layouts.storefront')

@section('title', 'Femms — Luxury Fashion & Lifestyle')

@section('content')
    {{-- Hero --}}
    <section class="relative bg-luxury-gradient text-luxury-cream overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-0 right-0 w-96 h-96 bg-luxury-gold rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
            <div class="absolute bottom-0 left-0 w-72 h-72 bg-luxury-gold rounded-full blur-3xl translate-y-1/2 -translate-x-1/2"></div>
        </div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 sm:py-32 lg:py-40 text-center">
            <p class="section-subheading text-luxury-gold mb-6">Luxury Fashion</p>
            <h1 class="font-display text-4xl sm:text-5xl lg:text-7xl font-semibold tracking-tight leading-tight">
                Timeless elegance,<br class="hidden sm:block"> thoughtfully curated
            </h1>
            <p class="mt-6 text-base sm:text-lg text-luxury-cream/70 max-w-2xl mx-auto leading-relaxed">
                Discover refined pieces crafted for the modern wardrobe. Premium materials, exceptional tailoring, and worldwide delivery — all in USD.
            </p>
            <div class="mt-10 flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="{{ route('shop.index') }}" class="btn-primary w-full sm:w-auto">
                    Explore collection
                </a>
                <a href="#categories" class="btn-secondary border-luxury-cream/30 text-luxury-cream hover:bg-luxury-cream hover:text-luxury-black w-full sm:w-auto">
                    Shop by category
                </a>
            </div>
        </div>
    </section>

    {{-- Trust badges --}}
    <section class="border-b border-luxury-gold/20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-8">
                <div class="text-center">
                    <div class="w-10 h-10 mx-auto mb-3 flex items-center justify-center rounded-full bg-luxury-gold/10">
                        <svg class="w-5 h-5 text-luxury-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <p class="text-sm font-medium">Premium quality</p>
                    <p class="text-xs text-luxury-black/50 mt-1">Carefully selected materials</p>
                </div>
                <div class="text-center">
                    <div class="w-10 h-10 mx-auto mb-3 flex items-center justify-center rounded-full bg-luxury-gold/10">
                        <svg class="w-5 h-5 text-luxury-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064"/></svg>
                    </div>
                    <p class="text-sm font-medium">Worldwide shipping</p>
                    <p class="text-xs text-luxury-black/50 mt-1">Delivered to your door</p>
                </div>
                <div class="text-center">
                    <div class="w-10 h-10 mx-auto mb-3 flex items-center justify-center rounded-full bg-luxury-gold/10">
                        <svg class="w-5 h-5 text-luxury-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    </div>
                    <p class="text-sm font-medium">Easy returns</p>
                    <p class="text-xs text-luxury-black/50 mt-1">Hassle-free within 30 days</p>
                </div>
                <div class="text-center">
                    <div class="w-10 h-10 mx-auto mb-3 flex items-center justify-center rounded-full bg-luxury-gold/10">
                        <svg class="w-5 h-5 text-luxury-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    </div>
                    <p class="text-sm font-medium">Secure checkout</p>
                    <p class="text-xs text-luxury-black/50 mt-1">Protected by Stripe</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Brand story --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-20 items-center">
            <div>
                <p class="section-subheading mb-4">Our story</p>
                <h2 class="section-heading mb-6">Where sophistication meets everyday style</h2>
                <div class="divider-gold !mx-0 mb-8"></div>
                <p class="text-luxury-black/70 leading-relaxed mb-4">
                    At Femms, we believe luxury should feel effortless. Every piece in our collection is chosen for its quality, versatility, and enduring appeal — garments that transition seamlessly from morning to evening.
                </p>
                <p class="text-luxury-black/70 leading-relaxed">
                    From tailored essentials to statement accessories, we partner with skilled artisans who share our commitment to craftsmanship. Each order is prepared with care and shipped worldwide in sustainable packaging.
                </p>
            </div>
            <div class="relative">
                <div class="aspect-[4/5] bg-luxury-black rounded-sm overflow-hidden shadow-luxury-lg">
                    <div class="absolute inset-0 flex flex-col items-center justify-center p-8 text-center">
                        <p class="font-display text-5xl sm:text-6xl text-luxury-gold tracking-[0.15em]">F E M M S</p>
                        <p class="mt-4 text-luxury-cream/60 text-sm uppercase tracking-[0.3em]">Est. 2026</p>
                        <div class="mt-8 w-24 h-px bg-luxury-gold"></div>
                        <p class="mt-6 text-luxury-cream/50 text-sm max-w-xs leading-relaxed">Curated luxury for the discerning wardrobe</p>
                    </div>
                </div>
                <div class="absolute -bottom-4 -right-4 w-32 h-32 border border-luxury-gold/30 rounded-sm -z-10 hidden sm:block"></div>
            </div>
        </div>
    </section>

    @if ($categories->isNotEmpty())
        <section id="categories" class="bg-white border-y border-luxury-gold/20 py-16 sm:py-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <p class="section-subheading mb-4">Collections</p>
                    <h2 class="section-heading">Shop by category</h2>
                    <div class="divider-gold mt-6"></div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($categories as $category)
                        <a href="{{ route('categories.show', $category) }}" class="card-luxury group block p-8">
                            <h3 class="font-display text-xl font-semibold group-hover:text-luxury-gold transition-colors">{{ $category->name }}</h3>
                            @if ($category->description)
                                <p class="mt-3 text-sm text-luxury-black/60 leading-relaxed">{{ $category->description }}</p>
                            @endif
                            @if ($category->children->isNotEmpty())
                                <p class="mt-4 text-xs text-luxury-gold/70 uppercase tracking-wider">
                                    {{ $category->children->pluck('name')->join(' · ') }}
                                </p>
                            @endif
                            <span class="inline-block mt-6 text-sm link-accent font-medium">Browse collection →</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($featuredProducts->isNotEmpty())
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-12">
                <div>
                    <p class="section-subheading mb-4">New arrivals</p>
                    <h2 class="section-heading">Featured pieces</h2>
                </div>
                <a href="{{ route('shop.index') }}" class="link-accent text-sm font-medium tracking-wide">View all collection →</a>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
                @foreach ($featuredProducts as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        </section>
    @endif

    {{-- Values --}}
    <section class="bg-luxury-black text-luxury-cream py-16 sm:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <p class="section-subheading text-luxury-gold mb-4">Why Femms</p>
                <h2 class="font-display text-3xl sm:text-4xl font-semibold">The Femms difference</h2>
                <div class="divider-gold mt-6"></div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 sm:gap-12">
                <div class="text-center px-4">
                    <p class="font-display text-5xl text-luxury-gold mb-4">01</p>
                    <h3 class="text-lg font-medium mb-3">Curated selection</h3>
                    <p class="text-sm text-luxury-cream/60 leading-relaxed">Every item is handpicked for quality, fit, and timeless design — no fast fashion, only lasting pieces.</p>
                </div>
                <div class="text-center px-4">
                    <p class="font-display text-5xl text-luxury-gold mb-4">02</p>
                    <h3 class="text-lg font-medium mb-3">Transparent pricing</h3>
                    <p class="text-sm text-luxury-cream/60 leading-relaxed">All prices displayed in USD with no hidden fees. What you see is what you pay at checkout.</p>
                </div>
                <div class="text-center px-4">
                    <p class="font-display text-5xl text-luxury-gold mb-4">03</p>
                    <h3 class="text-lg font-medium mb-3">Dedicated support</h3>
                    <p class="text-sm text-luxury-cream/60 leading-relaxed">Track your order anytime and reach us for shipping, returns, or sizing questions.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24 text-center">
        <p class="section-subheading mb-4">Begin your journey</p>
        <h2 class="font-display text-3xl sm:text-4xl font-semibold mb-6">Elevate your wardrobe today</h2>
        <p class="text-luxury-black/60 max-w-lg mx-auto mb-8 leading-relaxed">
            Browse our full collection of luxury fashion pieces. Free shipping on qualifying orders worldwide.
        </p>
        <a href="{{ route('shop.index') }}" class="btn-primary">Shop the collection</a>
    </section>
@endsection
