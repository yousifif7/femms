<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Coupon;

class CouponService
{
    private const SESSION_KEY = 'applied_coupon_code';

    public function findByCode(string $code): ?Coupon
    {
        return Coupon::query()
            ->where('code', strtoupper(trim($code)))
            ->first();
    }

    public function getApplied(): ?Coupon
    {
        $code = session(self::SESSION_KEY);

        if (! $code) {
            return null;
        }

        return $this->findByCode($code);
    }

    public function apply(string $code, float $subtotal): Coupon
    {
        $coupon = $this->findByCode($code);

        if (! $coupon) {
            throw new \InvalidArgumentException('This coupon code is not valid.');
        }

        if ($reason = $coupon->invalidReasonFor($subtotal)) {
            throw new \InvalidArgumentException($reason);
        }

        session([self::SESSION_KEY => $coupon->code]);

        return $coupon;
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    public function calculateDiscount(?Coupon $coupon, float $subtotal): float
    {
        if (! $coupon || ! $coupon->isValidFor($subtotal)) {
            return 0.0;
        }

        return $coupon->calculateDiscount($subtotal);
    }

    public function incrementUsage(Coupon $coupon): void
    {
        $coupon->increment('used_count');
    }
}
