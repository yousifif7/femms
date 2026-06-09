@extends('layouts.storefront')

@section('title', 'Privacy Policy — Femms')

@section('content')
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 prose-luxury">
        <h1>Privacy Policy</h1>
        <p class="lead text-gray-600">Last updated: {{ now()->format('F j, Y') }}</p>

        <h2>Information we collect</h2>
        <p>When you shop with Femms, we collect information you provide directly, including your name, email address, shipping and billing addresses, and payment details (processed securely by Stripe — we do not store full card numbers).</p>

        <h2>How we use your information</h2>
        <ul>
            <li>Process and fulfill your orders</li>
            <li>Send order confirmations, shipping updates, and account-related emails</li>
            <li>Respond to customer service requests</li>
            <li>Improve our store and product offerings</li>
        </ul>

        <h2>Sharing your information</h2>
        <p>We share data only with service providers necessary to operate our store (payment processing, shipping carriers, email delivery). We do not sell your personal information.</p>

        <h2>Cookies &amp; sessions</h2>
        <p>We use cookies and session storage to maintain your cart, keep you logged in, and remember checkout preferences.</p>

        <h2>Your rights</h2>
        <p>You may request access to, correction of, or deletion of your personal data by contacting {{ config('mail.from.address') }}.</p>

        <h2>Contact</h2>
        <p>For privacy questions, email {{ config('mail.from.address') }}.</p>
    </div>
@endsection
