@extends('layouts.storefront')

@section('title', 'Checkout — Femms')

@section('content')
    @if (! empty($paymentCancelled))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
            <div class="rounded-sm bg-amber-50 border border-amber-100 px-4 py-3 text-sm text-amber-800">
                Payment was cancelled. Your cart is unchanged — complete checkout when you are ready.
            </div>
        </div>
    @endif

    <div
        class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-16"
        x-data="{
            shippingAmount: {{ $shipping['amount'] }},
            shippingLabel: @js($shipping['rate_name']),
            shippingDays: @js($shipping['estimated_days']),
            discountAmount: {{ $discount ?? 0 }},
            taxAmount: {{ $taxAmount }},
            total: {{ $total }},
            quoteUrl: @js(route('checkout.shipping-quote')),
            formatMoney(amount) {
                return '$' + Number(amount).toFixed(2);
            },
            shippingDisplay() {
                return this.shippingAmount > 0 ? this.formatMoney(this.shippingAmount) : 'Free';
            },
            shippingMeta() {
                return this.shippingDays ? this.shippingLabel + ' · ' + this.shippingDays : '';
            },
            async updateShipping(country) {
                const response = await fetch(this.quoteUrl + '?country=' + encodeURIComponent(country), {
                    headers: { 'Accept': 'application/json' },
                });
                if (!response.ok) return;
                const data = await response.json();
                this.shippingAmount = data.shipping_amount;
                this.shippingLabel = data.shipping_label;
                this.shippingDays = data.estimated_days;
                this.discountAmount = data.discount_amount ?? this.discountAmount;
                this.taxAmount = data.tax_amount;
                this.total = data.total;
            },
        }"
    >
        <p class="section-subheading mb-2">Secure checkout</p>
        <h1 class="section-heading mb-10">Checkout</h1>

        <form id="coupon-apply-form" action="{{ route('cart.coupon.apply') }}" method="POST" class="hidden">
            @csrf
        </form>
        <form id="coupon-remove-form" action="{{ route('cart.coupon.destroy') }}" method="POST" class="hidden">
            @csrf
            @method('DELETE')
        </form>

        <form action="{{ route('checkout.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            @csrf

            <div class="lg:col-span-2 space-y-8">
                <section class="card-luxury p-6 sm:p-8">
                    <h2 class="font-display text-lg font-semibold mb-4">Contact</h2>
                    <div>
                        <label for="email" class="block text-sm font-medium text-luxury-black/80 mb-1">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $defaultEmail) }}" required class="input-field">
                        @error('email')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </section>

                <section class="card-luxury p-6 sm:p-8">
                    <h2 class="font-display text-lg font-semibold mb-4">Shipping address</h2>
                    <x-address-fields
                        prefix="shipping"
                        :countries="$countries"
                        :values="['country' => old('shipping_country', $selectedCountry)]"
                    />
                </section>

                <section class="card-luxury p-6 sm:p-8" x-data="{ sameAsShipping: @js(old('billing_same_as_shipping', true)) }">
                    <h2 class="font-display text-lg font-semibold mb-4">Billing address</h2>
                    <label class="flex items-center gap-2 text-sm text-luxury-black/80 mb-4">
                        <input
                            type="checkbox"
                            name="billing_same_as_shipping"
                            value="1"
                            x-model="sameAsShipping"
                            class="rounded-sm border-luxury-gold/30 text-luxury-gold focus:ring-luxury-gold"
                            @checked(old('billing_same_as_shipping', true))
                        >
                        Same as shipping address
                    </label>
                    <template x-if="!sameAsShipping">
                        <div>
                            <x-address-fields prefix="billing" :countries="$countries" />
                        </div>
                    </template>
                </section>

                <section class="card-luxury p-6 sm:p-8">
                    <label for="notes" class="block text-sm font-medium text-luxury-black/80 mb-1">Order notes (optional)</label>
                    <textarea id="notes" name="notes" rows="3" class="input-field">{{ old('notes') }}</textarea>
                </section>
            </div>

            <div>
                <h2 class="font-display text-lg font-semibold mb-4">Your order</h2>

                <div class="mb-6">
                    @if ($appliedCoupon)
                        <div class="flex items-center justify-between gap-3 rounded-sm bg-luxury-gold/10 border border-luxury-gold/30 px-4 py-3 text-sm">
                            <span class="text-luxury-black">Coupon <strong>{{ $appliedCoupon->code }}</strong> applied</span>
                            <button type="submit" form="coupon-remove-form" class="link-accent font-medium">Remove</button>
                        </div>
                    @else
                        <div class="flex gap-2">
                            <input type="text" name="code" form="coupon-apply-form" value="{{ old('code') }}" placeholder="Coupon code" class="flex-1 input-field uppercase">
                            <button type="submit" form="coupon-apply-form" class="btn-secondary btn-sm shrink-0">Apply</button>
                        </div>
                        <p class="mt-2 text-xs text-luxury-black/50">Example: <strong>WELCOME10</strong> gives 10% off orders of $50+.</p>
                        @error('coupon')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    @endif
                </div>

                <div class="space-y-3 mb-6">
                    @foreach ($cart->items as $item)
                        <div class="flex justify-between gap-4 text-sm">
                            <span class="text-luxury-black/70">
                                {{ $item->product->name }}
                                @if ($item->variant)
                                    <span class="text-luxury-black/50">· {{ $item->variant->name }}</span>
                                @endif
                                × {{ $item->quantity }}
                            </span>
                            <span class="font-medium shrink-0">${{ number_format($item->lineTotal(), 2) }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="bg-white border border-luxury-gold/20 rounded-sm p-6 space-y-3 text-sm shadow-luxury">
                    <div class="flex justify-between">
                        <span class="text-luxury-black/60">Subtotal</span>
                        <span class="font-medium">${{ number_format($subtotal, 2) }}</span>
                    </div>
                    <div class="flex justify-between" x-show="discountAmount > 0">
                        <span class="text-luxury-black/60">Discount</span>
                        <span class="font-medium text-green-700" x-text="'-$' + Number(discountAmount).toFixed(2)"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-luxury-black/60">Shipping</span>
                        <span class="font-medium" x-text="shippingDisplay()"></span>
                    </div>
                    <p class="text-xs text-luxury-black/50" x-show="shippingDays" x-text="shippingMeta()"></p>
                    <div class="flex justify-between">
                        <span class="text-luxury-black/60">
                            Tax
                            @if ($taxRatePercent > 0)
                                ({{ number_format($taxRatePercent, 1) }}%)
                            @endif
                        </span>
                        <span class="font-medium" x-text="formatMoney(taxAmount)"></span>
                    </div>
                    <div class="border-t border-luxury-gold/20 pt-3 flex justify-between text-base">
                        <span class="font-semibold">Total</span>
                        <span class="font-semibold" x-text="formatMoney(total)"></span>
                    </div>
                </div>

                <button type="submit" class="mt-6 w-full btn-primary">
                    Continue to payment
                </button>
                <p class="mt-3 text-xs text-luxury-black/50 text-center">You will be redirected to Stripe to pay securely by card.</p>
                <a href="{{ route('cart.index') }}" class="mt-3 block text-center text-sm text-luxury-black/60 hover:text-luxury-gold transition-colors">Back to cart</a>
            </div>
        </form>
    </div>
@endsection
