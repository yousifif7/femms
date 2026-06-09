@extends('layouts.storefront')

@section('title', 'Cart — Femms')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-16">
        <p class="section-subheading mb-2">Your bag</p>
        <h1 class="section-heading mb-10">Shopping cart</h1>

        @if ($cart->items->isEmpty())
            <div class="text-center py-20">
                <p class="text-luxury-black/60 text-lg">Your cart is empty.</p>
                <a href="{{ route('shop.index') }}" class="inline-block mt-8 btn-primary">Continue shopping</a>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
                <div class="lg:col-span-2 space-y-4">
                    @foreach ($cart->items as $item)
                        <div class="card-luxury flex gap-4 p-4 sm:p-5">
                            <a href="{{ route('products.show', $item->product->slug) }}" class="shrink-0 w-20 sm:w-24 h-28 sm:h-32 bg-luxury-cream rounded-sm overflow-hidden border border-luxury-gold/10">
                                <img src="{{ $item->product->primaryImageUrl() }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                            </a>
                            <div class="flex-1 min-w-0">
                                <a href="{{ route('products.show', $item->product->slug) }}" class="font-medium hover:text-luxury-gold transition-colors">
                                    {{ $item->product->name }}
                                </a>
                                @if ($item->variant)
                                    <p class="text-sm text-luxury-black/50 mt-0.5">{{ $item->variant->name }}</p>
                                @endif
                                <p class="text-sm text-luxury-black/40 mt-0.5">SKU: {{ $item->product->sku }}</p>
                                <p class="mt-2 font-medium">${{ number_format((float) $item->unit_price, 2) }}</p>

                                <div class="mt-4 flex flex-wrap items-center gap-4">
                                    <form action="{{ route('cart.update', $item) }}" method="POST" class="flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <label for="qty-{{ $item->id }}" class="text-sm text-luxury-black/60">Qty</label>
                                        <input type="number" id="qty-{{ $item->id }}" name="quantity" value="{{ $item->quantity }}" min="1" max="99" class="w-20 input-field">
                                        <button type="submit" class="text-sm link-accent font-medium">Update</button>
                                    </form>

                                    <form action="{{ route('cart.destroy', $item) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-sm text-luxury-black/50 hover:text-red-600 transition-colors">Remove</button>
                                    </form>
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                                <p class="font-semibold">${{ number_format($item->lineTotal(), 2) }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div>
                    <h2 class="font-display text-lg font-semibold mb-4">Order summary</h2>

                    <div class="mb-4">
                        @if ($appliedCoupon ?? null)
                            <div class="flex items-center justify-between gap-3 rounded-sm bg-luxury-gold/10 border border-luxury-gold/30 px-4 py-3 text-sm mb-3">
                                <span class="text-luxury-black">Coupon <strong>{{ $appliedCoupon->code }}</strong></span>
                                <form action="{{ route('cart.coupon.destroy') }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="link-accent font-medium">Remove</button>
                                </form>
                            </div>
                        @else
                            <form action="{{ route('cart.coupon.apply') }}" method="POST" class="flex gap-2">
                                @csrf
                                <input type="text" name="code" placeholder="Coupon code" class="flex-1 input-field uppercase">
                                <button type="submit" class="btn-secondary btn-sm shrink-0">Apply</button>
                            </form>
                            <p class="mt-2 text-xs text-luxury-black/50">Example: <strong>WELCOME10</strong> gives 10% off orders of $50+.</p>
                            @error('coupon')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        @endif
                    </div>

                    <x-order-summary :subtotal="$subtotal" :discount="$discount ?? 0" :tax-amount="0" :total="max(0, $subtotal - ($discount ?? 0))" />
                    <a href="{{ route('checkout.index') }}" class="mt-6 block w-full text-center btn-primary">
                        Proceed to checkout
                    </a>
                    <a href="{{ route('shop.index') }}" class="mt-3 block text-center text-sm text-luxury-black/60 hover:text-luxury-gold transition-colors">
                        Continue shopping
                    </a>
                </div>
            </div>
        @endif
    </div>
@endsection
