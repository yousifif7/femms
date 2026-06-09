<a href="{{ route('products.show', $product->slug) }}" class="group block">
    <div class="aspect-[3/4] bg-luxury-cream border border-luxury-gold/10 rounded-sm overflow-hidden mb-3 shadow-luxury group-hover:shadow-luxury-lg transition-shadow duration-300">
        <img
            src="{{ $product->primaryImageUrl() }}"
            alt="{{ $product->name }}"
            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
            loading="lazy"
        >
    </div>
    <div class="space-y-1">
        @if ($product->category)
            <p class="text-xs text-luxury-gold uppercase tracking-[0.15em]">{{ $product->category->name }}</p>
        @endif
        <h3 class="font-medium text-luxury-black group-hover:text-luxury-gold transition-colors">{{ $product->name }}</h3>
        <div class="flex items-center gap-2">
            <span class="font-semibold text-luxury-black">{{ $product->formattedPrice() }}</span>
            @if ($product->compare_at_price && (float) $product->compare_at_price > $product->displayPrice())
                <span class="text-sm text-luxury-black/40 line-through">${{ number_format((float) $product->compare_at_price, 2) }}</span>
            @endif
        </div>
        @unless ($product->isInStock())
            <p class="text-xs text-red-600">Out of stock</p>
        @endunless
    </div>
</a>
