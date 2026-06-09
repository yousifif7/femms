@extends('layouts.storefront')

@section('title', 'My orders — Femms')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex items-center justify-between gap-4 mb-8">
            <h1 class="text-2xl font-semibold">My orders</h1>
            <a href="{{ route('dashboard') }}" class="text-sm text-gray-600 hover:text-gray-900">← Account</a>
        </div>

        @if ($orders->isEmpty())
            <div class="bg-gray-50 rounded-lg p-8 text-center text-gray-600">
                <p>You have not placed any orders yet.</p>
                <a href="{{ route('shop.index') }}" class="inline-block mt-4 text-rose-600 hover:text-rose-700 font-medium">Browse the shop</a>
            </div>
        @else
            <div class="space-y-4">
                @foreach ($orders as $order)
                    <a href="{{ route('account.orders.show', $order) }}" class="block bg-white border border-gray-200 rounded-lg p-5 hover:border-gray-300 transition">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                            <div>
                                <p class="font-medium text-gray-900">{{ $order->order_number }}</p>
                                <p class="text-sm text-gray-500 mt-1">{{ $order->created_at->format('M j, Y') }} · {{ $order->items_count }} {{ $order->items_count === 1 ? 'item' : 'items' }}</p>
                            </div>
                            <div class="flex items-center gap-4 text-sm">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium
                                    @if ($order->status->value === 'paid') bg-green-100 text-green-800
                                    @elseif ($order->status->value === 'pending') bg-amber-100 text-amber-800
                                    @elseif ($order->status->value === 'shipped') bg-blue-100 text-blue-800
                                    @else bg-gray-100 text-gray-800
                                    @endif">
                                    {{ $order->status->label() }}
                                </span>
                                <span class="font-semibold">{{ $order->formattedTotal() }}</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
@endsection
