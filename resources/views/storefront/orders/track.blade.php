@extends('layouts.storefront')

@section('title', 'Track your order — Femms')

@section('content')
    <div class="max-w-lg mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24">
        <div class="text-center mb-10">
            <p class="section-subheading mb-2">Order tracking</p>
            <h1 class="font-display text-3xl font-semibold">Track your order</h1>
            <p class="text-sm text-luxury-black/60 mt-3">Enter the email and order number from your confirmation email.</p>
        </div>

        <form action="{{ route('orders.track.lookup') }}" method="POST" class="card-luxury p-6 sm:p-8 space-y-5">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-luxury-black/80 mb-1">Email address</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required class="input-field">
            </div>

            <div>
                <label for="order_number" class="block text-sm font-medium text-luxury-black/80 mb-1">Order number</label>
                <input type="text" id="order_number" name="order_number" value="{{ old('order_number') }}" required placeholder="FMS-260607-ABC123" class="input-field uppercase">
            </div>

            @error('lookup')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror

            <button type="submit" class="btn-primary w-full">Find order</button>
        </form>
    </div>
@endsection
