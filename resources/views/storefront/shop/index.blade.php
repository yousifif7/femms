@extends('layouts.storefront')

@section('title', 'Shop — Femms')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-16">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-10">
            <div>
                <p class="section-subheading mb-2">Collection</p>
                <h1 class="section-heading">Shop</h1>
                @if ($search)
                    <p class="mt-2 text-luxury-black/60">Results for “{{ $search }}”</p>
                @else
                    <p class="mt-2 text-luxury-black/60">Browse our full catalog</p>
                @endif
            </div>
            <x-sort-select :sort="$sort" />
        </div>

        @if ($products->isEmpty())
            <div class="text-center py-20">
                <p class="text-lg text-luxury-black/60">No products found.</p>
                @if ($search)
                    <a href="{{ route('shop.index') }}" class="inline-block mt-6 link-accent font-medium">Clear search</a>
                @endif
            </div>
        @else
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
                @foreach ($products as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>

            <div class="mt-12">
                {{ $products->links() }}
            </div>
        @endif
    </div>
@endsection
