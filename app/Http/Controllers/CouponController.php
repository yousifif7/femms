<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use App\Services\CouponService;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function __construct(
        private CartService $cartService,
        private CouponService $couponService,
    ) {}

    public function apply(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50'],
        ]);

        $cart = $this->cartService->getCartWithItems();

        if ($cart->items->isEmpty()) {
            return back()->withErrors(['coupon' => 'Add items to your cart before applying a coupon.']);
        }

        try {
            $coupon = $this->couponService->apply($validated['code'], $cart->subtotal());
        } catch (\InvalidArgumentException $e) {
            return back()->withErrors(['coupon' => $e->getMessage()]);
        }

        return back()->with('success', 'Coupon '.$coupon->code.' applied.');
    }

    public function destroy()
    {
        $this->couponService->clear();

        return back()->with('success', 'Coupon removed.');
    }
}
