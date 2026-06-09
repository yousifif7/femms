<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use App\Services\CouponService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(
        private CartService $cartService,
        private CouponService $couponService,
    ) {}

    public function index()
    {
        $cart = $this->cartService->getCartWithItems();
        $subtotal = $cart->items->isEmpty() ? 0 : $cart->subtotal();
        $appliedCoupon = $this->couponService->getApplied();
        $discount = $this->couponService->calculateDiscount($appliedCoupon, $subtotal);

        return view('storefront.cart.index', [
            'cart' => $cart,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'appliedCoupon' => $appliedCoupon,
        ]);
    }

    public function add(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'product_variant_id' => ['nullable', 'exists:product_variants,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $product = \App\Models\Product::query()
            ->where('id', $validated['product_id'])
            ->where('status', \App\Enums\ProductStatus::Published)
            ->with('variants')
            ->firstOrFail();

        $variant = null;

        if ($product->hasVariants()) {
            abort_unless($validated['product_variant_id'], 422, 'Please select a variant.');

            $variant = \App\Models\ProductVariant::query()
                ->where('id', $validated['product_variant_id'])
                ->where('product_id', $product->id)
                ->firstOrFail();

            abort_unless($variant->isInStock(), 422, 'Selected variant is out of stock.');
        } else {
            abort_unless($product->isInStock(), 422, 'This product is out of stock.');
        }

        $this->cartService->addItem($product, $validated['quantity'], $variant);

        return back()->with('success', 'Added to cart.');
    }

    public function update(\App\Models\CartItem $cartItem, Request $request)
    {
        abort_unless($this->cartService->ownsCartItem($cartItem), 403);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $this->cartService->updateQuantity($cartItem, $validated['quantity']);

        return back()->with('success', 'Cart updated.');
    }

    public function destroy(\App\Models\CartItem $cartItem)
    {
        abort_unless($this->cartService->ownsCartItem($cartItem), 403);

        $this->cartService->removeItem($cartItem);

        return back()->with('success', 'Item removed from cart.');
    }
}
