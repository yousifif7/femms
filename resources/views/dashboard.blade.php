<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Account') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 space-y-2">
                    <p>Welcome to <strong>Femms</strong>, {{ Auth::user()->name }}.</p>
                    <p class="text-sm text-gray-600">Manage your orders and account settings below.</p>
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-6">
                <a href="{{ route('account.orders.index') }}" class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 hover:shadow transition block">
                    <h3 class="font-semibold text-gray-900">Order history</h3>
                    <p class="text-sm text-gray-600 mt-2">View past orders, status, and tracking details.</p>
                </a>
                <a href="{{ route('profile.edit') }}" class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 hover:shadow transition block">
                    <h3 class="font-semibold text-gray-900">Profile settings</h3>
                    <p class="text-sm text-gray-600 mt-2">Update your name, email, and password.</p>
                </a>
            </div>

            @if (Auth::user()->isAdmin())
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <a href="{{ url('/admin') }}" class="text-rose-600 hover:text-rose-700 font-medium text-sm">Go to Admin Panel →</a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
