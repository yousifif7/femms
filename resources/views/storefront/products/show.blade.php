@extends('layouts.storefront')

@section('title', ($product->meta_title ?: $product->name).' — Femms')
@php($metaDescription = $product->meta_description ?: $product->short_description)
@php($metaImage = $product->primaryImageUrl())

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-16">
        <nav class="text-sm text-luxury-black/50 mb-8">
            <a href="{{ route('home') }}" class="hover:text-luxury-gold transition-colors">Home</a>
            <span class="mx-2 text-luxury-gold/40">/</span>
            <a href="{{ route('shop.index') }}" class="hover:text-luxury-gold transition-colors">Shop</a>
            @if ($product->category)
                <span class="mx-2 text-luxury-gold/40">/</span>
                <a href="{{ route('categories.show', $product->category) }}" class="hover:text-luxury-gold transition-colors">{{ $product->category->name }}</a>
            @endif
            <span class="mx-2 text-luxury-gold/40">/</span>
            <span class="text-luxury-black">{{ $product->name }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-16">
            <div>
                @if ($product->images->isNotEmpty())
                    <div class="aspect-square bg-luxury-cream border border-luxury-gold/10 rounded-sm overflow-hidden mb-4 shadow-luxury">
                        <img id="main-image" src="{{ $product->primaryImageUrl() }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                    </div>
                    @if ($product->images->count() > 1)
                        <div class="grid grid-cols-4 gap-2">
                            @foreach ($product->images as $image)
                                <button
                                    type="button"
                                    onclick="document.getElementById('main-image').src = '{{ $image->url() }}'"
                                    class="aspect-square rounded-sm overflow-hidden border-2 border-transparent hover:border-luxury-gold focus:border-luxury-gold transition-colors"
                                >
                                    <img src="{{ $image->url() }}" alt="{{ $image->alt_text ?: $product->name }}" class="w-full h-full object-cover">
                                </button>
                            @endforeach
                        </div>
                    @endif
                @else
                    <div class="aspect-square bg-luxury-cream border border-luxury-gold/10 rounded-sm overflow-hidden shadow-luxury">
                        <img src="{{ $product->primaryImageUrl() }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                    </div>
                @endif
            </div>

            <div>
                @if ($product->category)
                    <p class="section-subheading">{{ $product->category->name }}</p>
                @endif
                <h1 class="font-display text-3xl sm:text-4xl font-semibold mt-2">{{ $product->name }}</h1>
                <p class="text-sm text-luxury-black/40 mt-2">SKU: {{ $product->sku }}</p>

                <div class="mt-6 flex items-center gap-3">
                    <span class="text-2xl font-semibold">{{ $product->formattedPrice() }}</span>
                    @if ($product->compare_at_price && (float) $product->compare_at_price > $product->displayPrice())
                        <span class="text-lg text-luxury-black/40 line-through">${{ number_format((float) $product->compare_at_price, 2) }}</span>
                    @endif
                </div>

                @if ($product->hasVariants())
                    <p class="text-sm text-luxury-black/50 mt-1">From {{ $product->formattedPrice() }}</p>
                @endif

                <div class="mt-4">
                    @if ($product->isInStock())
                        <span class="badge-gold">In stock</span>
                    @else
                        <span class="inline-flex items-center px-3 py-1 rounded-sm text-xs font-medium bg-red-50 text-red-700 border border-red-100">Out of stock</span>
                    @endif
                </div>

                @if ($product->short_description)
                    <p class="mt-6 text-luxury-black/70 leading-relaxed">{{ $product->short_description }}</p>
                @endif

                @if ($product->isInStock())
                    <form action="{{ route('cart.add') }}" method="POST" class="mt-8 space-y-4">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                        @if ($product->hasVariants())
                            <div>
                                <label for="product_variant_id" class="block text-sm font-medium text-luxury-black/80 mb-1">Select option</label>
                                <select id="product_variant_id" name="product_variant_id" required class="input-field">
                                    <option value="">Choose…</option>
                                    @foreach ($product->variants as $variant)
                                        <option value="{{ $variant->id }}" @disabled(! $variant->isInStock())>
                                            {{ $variant->name }} — ${{ number_format((float) $variant->price, 2) }}
                                            @unless ($variant->isInStock())
                                                (Out of stock)
                                            @endunless
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div>
                            <label for="quantity" class="block text-sm font-medium text-luxury-black/80 mb-1">Quantity</label>
                            <input type="number" id="quantity" name="quantity" value="1" min="1" max="99" class="w-24 input-field">
                        </div>

                        <button type="submit" class="btn-primary w-full sm:w-auto">Add to cart</button>
                    </form>
                @endif

                @if ($product->description)
                    <div class="mt-10 pt-8 border-t border-luxury-gold/20 prose-luxury">
                        {!! $product->description !!}
                    </div>
                @endif

                @if ($averageRating)
                    <div class="mt-6 flex items-center gap-2 text-sm">
                        <span class="text-luxury-gold font-medium">{{ $averageRating }} / 5</span>
                        <span class="text-luxury-black/50">({{ $reviews->count() }} {{ $reviews->count() === 1 ? 'review' : 'reviews' }})</span>
                    </div>
                @endif
            </div>
        </div>

        <section class="mt-16 sm:mt-24 border-t border-luxury-gold/20 pt-12">
            <h2 class="font-display text-2xl font-semibold mb-8">Customer reviews</h2>

            @if ($reviews->isNotEmpty())
                <div class="space-y-6 mb-10">
                    @foreach ($reviews as $review)
                        <div class="card-luxury p-5 sm:p-6">
                            <div class="flex items-center justify-between gap-4 mb-2">
                                <p class="font-medium">{{ $review->author_name }}</p>
                                <p class="text-luxury-gold text-sm">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</p>
                            </div>
                            <p class="text-sm text-luxury-black/70">{{ $review->body }}</p>
                            <p class="text-xs text-luxury-black/40 mt-2">{{ $review->created_at->format('M j, Y') }}</p>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-luxury-black/50 text-sm mb-8">No reviews yet. Be the first to review this product.</p>
            @endif

            <div class="card-luxury p-6 sm:p-8 max-w-2xl">
                <h3 class="font-display text-lg font-semibold mb-4">Write a review</h3>
                <form action="{{ route('products.reviews.store', $product->slug) }}" method="POST" class="space-y-4">
                    @csrf
                    @guest
                        <div class="grid sm:grid-cols-2 gap-4">
                            <div>
                                <label for="author_name" class="block text-sm font-medium text-luxury-black/80 mb-1">Name</label>
                                <input type="text" id="author_name" name="author_name" value="{{ old('author_name') }}" required class="input-field">
                            </div>
                            <div>
                                <label for="author_email" class="block text-sm font-medium text-luxury-black/80 mb-1">Email</label>
                                <input type="email" id="author_email" name="author_email" value="{{ old('author_email') }}" required class="input-field">
                            </div>
                        </div>
                    @endguest
                    <div>
                        <label for="rating" class="block text-sm font-medium text-luxury-black/80 mb-1">Rating</label>
                        <select id="rating" name="rating" required class="w-32 input-field">
                            @for ($i = 5; $i >= 1; $i--)
                                <option value="{{ $i }}" @selected(old('rating') == $i)>{{ $i }} stars</option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <label for="body" class="block text-sm font-medium text-luxury-black/80 mb-1">Review</label>
                        <textarea id="body" name="body" rows="4" required class="input-field">{{ old('body') }}</textarea>
                    </div>
                    <button type="submit" class="btn-primary btn-sm">Submit review</button>
                </form>
            </div>
        </section>
    </div>
@endsection
