@extends('layouts.storefront')

@section('title', 'Order confirmed — Femms')

@section('content')
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24 text-center">
        @if (request()->boolean('cancelled') && $order->status->value === 'pending')
            <div class="mb-6 rounded-sm bg-amber-50 border border-amber-100 px-4 py-3 text-sm text-amber-800">
                Payment was cancelled. Your order is saved — use your order number below to track it or contact support to complete payment.
            </div>
        @endif

        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full {{ $order->status->value === 'pending' ? 'bg-amber-100 text-amber-600' : 'bg-luxury-gold/20 text-luxury-gold' }} mb-6">
            @if ($order->status->value === 'pending')
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            @else
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
            @endif
        </div>

        @if ($order->status->value === 'pending')
            <h1 class="font-display text-3xl font-semibold">Payment processing</h1>
            <p class="mt-3 text-luxury-black/60">We received your order and are confirming your payment.</p>
            <p class="mt-2 text-sm text-luxury-black/50">This page will update once payment is confirmed. You will also receive a confirmation email.</p>
        @else
            <h1 class="font-display text-3xl font-semibold">Thank you for your order!</h1>
            <p class="mt-3 text-luxury-black/60">Your order is confirmed and paid.</p>
            <p class="mt-2 text-sm text-luxury-black/50">A confirmation email has been sent to {{ $order->email }}.</p>
        @endif

        <div class="mt-8 max-w-md mx-auto card-luxury p-5 text-left">
            <p class="text-xs font-medium uppercase tracking-[0.15em] text-luxury-gold">Order number</p>
            <div class="mt-2 flex items-center gap-3">
                <code id="order-number" class="flex-1 text-lg font-semibold text-luxury-black">{{ $order->order_number }}</code>
                <button
                    type="button"
                    onclick="navigator.clipboard.writeText(@js($order->order_number)); this.textContent = 'Copied!'; setTimeout(() => this.textContent = 'Copy', 2000)"
                    class="shrink-0 rounded-sm border border-luxury-gold/30 px-3 py-1.5 text-sm font-medium text-luxury-black hover:bg-luxury-gold/10 transition-colors"
                >
                    Copy
                </button>
            </div>
            <p class="mt-3 text-xs text-luxury-black/50">
                Save this number to
                <a href="{{ route('orders.track') }}" class="link-accent font-medium">track your order</a>
                later using your email address.
            </p>
        </div>

        <div class="mt-10 card-luxury p-6 text-left text-sm space-y-4">
            <div class="flex justify-between">
                <span class="text-luxury-black/60">Status</span>
                <span class="font-medium">{{ $order->status->label() }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-luxury-black/60">Email</span>
                <span>{{ $order->email }}</span>
            </div>
            <div class="border-t border-luxury-gold/20 pt-4 space-y-2">
                @foreach ($order->items as $item)
                    <div class="flex justify-between gap-4">
                        <span>{{ $item->product_name }} × {{ $item->quantity }}</span>
                        <span>${{ number_format((float) $item->total, 2) }}</span>
                    </div>
                @endforeach
            </div>
            <div class="border-t border-luxury-gold/20 pt-4 space-y-2">
                <div class="flex justify-between">
                    <span class="text-luxury-black/60">Subtotal</span>
                    <span>${{ number_format((float) $order->subtotal, 2) }}</span>
                </div>
                @if ((float) $order->discount_amount > 0)
                    <div class="flex justify-between">
                        <span class="text-luxury-black/60">Discount @if ($order->coupon_code)({{ $order->coupon_code }})@endif</span>
                        <span class="text-green-700">−${{ number_format((float) $order->discount_amount, 2) }}</span>
                    </div>
                @endif
                <div class="flex justify-between">
                    <span class="text-luxury-black/60">Shipping</span>
                    <span>${{ number_format((float) $order->shipping_amount, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-luxury-black/60">Tax</span>
                    <span>${{ number_format((float) $order->tax_amount, 2) }}</span>
                </div>
                <div class="flex justify-between font-semibold text-base pt-2">
                    <span>Total</span>
                    <span>{{ $order->formattedTotal() }}</span>
                </div>
            </div>

            <div class="border-t border-luxury-gold/20 pt-4">
                <p class="text-luxury-black/60 mb-1">Ship to</p>
                @php($addr = $order->shipping_address)
                <p>{{ $addr['first_name'] }} {{ $addr['last_name'] }}</p>
                <p>{{ $addr['line1'] }}</p>
                @if ($addr['line2'])
                    <p>{{ $addr['line2'] }}</p>
                @endif
                <p>{{ $addr['city'] }}{{ $addr['state'] ? ', '.$addr['state'] : '' }} {{ $addr['postal_code'] }}</p>
                <p>{{ config('checkout.countries.'.$addr['country'], $addr['country']) }}</p>
            </div>
        </div>

        <div class="mt-10 flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('orders.track') }}" class="btn-secondary">Track this order</a>
            <a href="{{ route('shop.index') }}" class="btn-primary">Continue shopping</a>
            @auth
                <a href="{{ route('account.orders.index') }}" class="btn-secondary">View order history</a>
            @endauth
        </div>
    </div>
@endsection
