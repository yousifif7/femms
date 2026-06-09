<?php

namespace App\Services;

class TaxService
{
    public function calculate(float $subtotal): float
    {
        $rate = (float) config('checkout.tax_rate', 0);

        if ($rate <= 0) {
            return 0.0;
        }

        return round($subtotal * $rate, 2);
    }

    public function ratePercent(): float
    {
        return (float) config('checkout.tax_rate', 0) * 100;
    }
}
