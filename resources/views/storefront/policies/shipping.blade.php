@extends('layouts.storefront')

@section('title', 'Shipping Policy — Femms')

@section('content')
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 prose-luxury">
        <h1>Shipping Policy</h1>
        <p class="lead text-gray-600">Last updated: {{ now()->format('F j, Y') }}</p>

        <h2>Processing time</h2>
        <p>Orders are processed within 1–2 business days after payment is confirmed. You will receive a shipping confirmation email with tracking information when your order ships.</p>

        <h2>Shipping rates</h2>
        <p>Shipping costs are calculated at checkout based on your delivery country and order subtotal. Rates vary by zone:</p>
        <ul>
            <li><strong>United States</strong> — standard rates apply; free shipping on orders over $75</li>
            <li><strong>Canada</strong> — standard rates apply; free shipping on orders over $100</li>
            <li><strong>European Union</strong> — standard rates apply; free shipping on orders over $120</li>
            <li><strong>International</strong> — flat international rate for all other destinations</li>
        </ul>

        <h2>Delivery estimates</h2>
        <p>Estimated delivery windows are shown at checkout and depend on your shipping zone. Delivery times are estimates only and are not guaranteed.</p>

        <h2>Customs &amp; duties</h2>
        <p>International orders may be subject to import duties and taxes levied by the destination country. These charges are the responsibility of the recipient and are not included in our product or shipping prices.</p>

        <h2>Questions</h2>
        <p>If you have questions about shipping, contact us at {{ config('mail.from.address') }} or use our <a href="{{ route('orders.track') }}">order tracking</a> page.</p>
    </div>
@endsection
