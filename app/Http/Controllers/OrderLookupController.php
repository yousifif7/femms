<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderLookupController extends Controller
{
    public function show(): View
    {
        return view('storefront.orders.track');
    }

    public function lookup(Request $request): View|RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'order_number' => ['required', 'string', 'max:50'],
        ]);

        $order = Order::query()
            ->where('email', $validated['email'])
            ->where('order_number', strtoupper(trim($validated['order_number'])))
            ->with('items')
            ->first();

        if (! $order) {
            return back()
                ->withInput()
                ->withErrors(['lookup' => 'No order found with that email and order number.']);
        }

        return view('storefront.orders.show', [
            'order' => $order,
            'guestLookup' => true,
        ]);
    }
}
