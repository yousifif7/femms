@extends('layouts.storefront')

@section('title', 'Returns Policy — Femms')

@section('content')
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 prose-luxury">
        <h1>Returns &amp; Refunds Policy</h1>
        <p class="lead text-gray-600">Last updated: {{ now()->format('F j, Y') }}</p>

        <h2>30-day returns</h2>
        <p>We accept returns within 30 days of delivery for unworn, unwashed items in original condition with tags attached.</p>

        <h2>How to start a return</h2>
        <ol>
            <li>Email us at {{ config('mail.from.address') }} with your order number and reason for return.</li>
            <li>We will provide return instructions and, if approved, a return shipping address.</li>
            <li>Ship the item back within 7 days of receiving approval.</li>
        </ol>

        <h2>Refunds</h2>
        <p>Once we receive and inspect your return, refunds are issued to the original payment method within 5–10 business days. Original shipping charges are non-refundable unless the return is due to our error.</p>

        <h2>Exchanges</h2>
        <p>We do not offer direct exchanges. Please return the original item and place a new order for the size or style you need.</p>

        <h2>Non-returnable items</h2>
        <p>Sale items marked final sale, gift cards, and items without original tags cannot be returned.</p>
    </div>
@endsection
