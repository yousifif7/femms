@extends('layouts.storefront')

@section('title', 'Order '.$order->order_number.' — Femms')

@section('content')
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
        <div class="mb-8">
            @if (empty($guestLookup))
                <a href="{{ route('account.orders.index') }}" class="text-sm link-accent">← Back to orders</a>
            @else
                <a href="{{ route('orders.track') }}" class="text-sm link-accent">← Track another order</a>
            @endif
            <h1 class="font-display text-2xl font-semibold mt-3">{{ $order->order_number }}</h1>
            <p class="text-sm text-luxury-black/50 mt-1">Placed on {{ $order->created_at->format('F j, Y') }}</p>
        </div>

        <div class="card-luxury p-6 text-sm space-y-4 mb-8">
            <div class="flex justify-between">
                <span class="text-luxury-black/60">Status</span>
                <span class="font-medium">{{ $order->status->label() }}</span>
            </div>
            @if ($order->coupon_code)
                <div class="flex justify-between">
                    <span class="text-luxury-black/60">Coupon</span>
                    <span>{{ $order->coupon_code }} (−${{ number_format((float) $order->discount_amount, 2) }})</span>
                </div>
            @endif
            @if ($order->tracking_number)
                <div class="flex justify-between">
                    <span class="text-luxury-black/60">Tracking</span>
                    <span class="font-medium">{{ $order->tracking_number }}</span>
                </div>
            @endif
            @if ($order->paid_at)
                <div class="flex justify-between">
                    <span class="text-luxury-black/60">Paid</span>
                    <span>{{ $order->paid_at->format('M j, Y g:i A') }}</span>
                </div>
            @endif
            @if ($order->shipped_at)
                <div class="flex justify-between">
                    <span class="text-luxury-black/60">Shipped</span>
                    <span>{{ $order->shipped_at->format('M j, Y g:i A') }}</span>
                </div>
            @endif
        </div>

        <div class="card-luxury overflow-hidden mb-8">
            <div class="bg-luxury-cream px-5 py-3 text-sm font-medium border-b border-luxury-gold/20">Items</div>
            <div class="divide-y divide-luxury-gold/10">
                @foreach ($order->items as $item)
                    <div class="px-5 py-4 flex justify-between gap-4 text-sm">
                        <div>
                            <p class="font-medium">{{ $item->product_name }}</p>
                            @if ($item->variant_name)
                                <p class="text-luxury-black/50">{{ $item->variant_name }}</p>
                            @endif
                            <p class="text-luxury-black/50 mt-1">Qty {{ $item->quantity }} · ${{ number_format((float) $item->unit_price, 2) }} each</p>
                        </div>
                        <span class="font-medium">${{ number_format((float) $item->total, 2) }}</span>
                    </div>
                @endforeach
            </div>
            <div class="px-5 py-4 bg-luxury-cream border-t border-luxury-gold/20 space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-luxury-black/60">Subtotal</span>
                    <span>${{ number_format((float) $order->subtotal, 2) }}</span>
                </div>
                @if ((float) $order->discount_amount > 0)
                    <div class="flex justify-between">
                        <span class="text-luxury-black/60">Discount</span>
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
                <div class="flex justify-between font-semibold pt-2">
                    <span>Total</span>
                    <span>{{ $order->formattedTotal() }}</span>
                </div>
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-6 text-sm">
            <div>
                <h2 class="font-display font-medium mb-2">Shipping address</h2>
                @php($addr = $order->shipping_address)
                <p class="text-luxury-black/70">{{ $addr['first_name'] }} {{ $addr['last_name'] }}</p>
                <p class="text-luxury-black/70">{{ $addr['line1'] }}</p>
                @if ($addr['line2'])
                    <p class="text-luxury-black/70">{{ $addr['line2'] }}</p>
                @endif
                <p class="text-luxury-black/70">{{ $addr['city'] }}{{ $addr['state'] ? ', '.$addr['state'] : '' }} {{ $addr['postal_code'] }}</p>
                <p class="text-luxury-black/70">{{ config('checkout.countries.'.$addr['country'], $addr['country']) }}</p>
            </div>
            <div>
                <h2 class="font-display font-medium mb-2">Billing address</h2>
                @php($addr = $order->billing_address)
                <p class="text-luxury-black/70">{{ $addr['first_name'] }} {{ $addr['last_name'] }}</p>
                <p class="text-luxury-black/70">{{ $addr['line1'] }}</p>
                @if ($addr['line2'])
                    <p class="text-luxury-black/70">{{ $addr['line2'] }}</p>
                @endif
                <p class="text-luxury-black/70">{{ $addr['city'] }}{{ $addr['state'] ? ', '.$addr['state'] : '' }} {{ $addr['postal_code'] }}</p>
                <p class="text-luxury-black/70">{{ config('checkout.countries.'.$addr['country'], $addr['country']) }}</p>
            </div>
        </div>
    </div>
@endsection
