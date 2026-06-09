@extends('layouts.storefront')

@section('title', ($category->meta_title ?: $category->name).' — Femms')
@php($metaDescription = $category->meta_description ?: $category->description)

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-16">
        <nav class="text-sm text-luxury-black/50 mb-6">
            <a href="{{ route('home') }}" class="hover:text-luxury-gold transition-colors">Home</a>
            <span class="mx-2 text-luxury-gold/40">/</span>
            <span class="text-luxury-black">{{ $category->name }}</span>
        </nav>

        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-10">
            <div>
                <p class="section-subheading mb-2">Collection</p>
                <h1 class="section-heading">{{ $category->name }}</h1>
                @if ($category->description)
                    <p class="mt-3 text-luxury-black/60 max-w-2xl leading-relaxed">{{ $category->description }}</p>
                @endif
            </div>
            <x-sort-select :sort="$sort" />
        </div>

        @if ($category->children->isNotEmpty())
            <div class="flex flex-wrap gap-2 mb-10">
                @foreach ($category->children as $child)
                    <a href="{{ route('categories.show', $child) }}" class="badge-gold hover:bg-luxury-gold/25 transition-colors">
                        {{ $child->name }}
                    </a>
                @endforeach
            </div>
        @endif

        @if ($products->isEmpty())
            <div class="text-center py-20 text-luxury-black/50">
                <p>No products in this category yet.</p>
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
