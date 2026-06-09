<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Coupon;

class CheckoutTotalsService
{
    public function __construct(
        private ShippingService $shippingService,
        private TaxService $taxService,
        private CouponService $couponService,
    ) {}

    public function calculate(Cart $cart, string $country, ?Coupon $coupon = null): array
    {
        $coupon ??= $this->couponService->getApplied();

        $subtotal = $cart->subtotal();
        $discount = $this->couponService->calculateDiscount($coupon, $subtotal);
        $discountedSubtotal = max(0, round($subtotal - $discount, 2));
        $shipping = $this->shippingService->calculate($country, $discountedSubtotal);
        $taxAmount = $this->taxService->calculate($discountedSubtotal);
        $total = round($discountedSubtotal + $shipping['amount'] + $taxAmount, 2);

        return [
            'subtotal' => $subtotal,
            'discount' => $discount,
            'discounted_subtotal' => $discountedSubtotal,
            'shipping' => $shipping,
            'tax_amount' => $taxAmount,
            'tax_rate_percent' => $this->taxService->ratePercent(),
            'total' => $total,
            'coupon' => $coupon,
        ];
    }
}
