<?php

namespace App\Services;

use App\Models\ShippingRate;
use App\Models\ShippingZone;

class ShippingService
{
    public function calculate(string $countryCode, float $subtotal): array
    {
        $zone = $this->resolveZone($countryCode);

        if (! $zone) {
            return [
                'amount' => 0.0,
                'rate_name' => 'Unavailable',
                'zone_name' => null,
                'estimated_days' => null,
            ];
        }

        $rate = $zone->rates->first();

        if (! $rate) {
            return [
                'amount' => 0.0,
                'rate_name' => 'Unavailable',
                'zone_name' => $zone->name,
                'estimated_days' => null,
            ];
        }

        $amount = $this->resolveAmount($rate, $subtotal);

        return [
            'amount' => $amount,
            'rate_name' => $rate->name,
            'zone_name' => $zone->name,
            'estimated_days' => $this->formatEstimatedDays($rate),
        ];
    }

    private function resolveZone(string $countryCode): ?ShippingZone
    {
        $zones = ShippingZone::query()
            ->with(['rates' => fn ($query) => $query->where('is_active', true)->orderBy('price')])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $specific = $zones->first(fn (ShippingZone $zone) => in_array($countryCode, $zone->countries ?? [], true));

        if ($specific) {
            return $specific;
        }

        return $zones->first(fn (ShippingZone $zone) => in_array('*', $zone->countries ?? [], true));
    }

    private function resolveAmount(ShippingRate $rate, float $subtotal): float
    {
        if ($rate->free_over_amount !== null && $subtotal >= (float) $rate->free_over_amount) {
            return 0.0;
        }

        return (float) $rate->price;
    }

    private function formatEstimatedDays(ShippingRate $rate): ?string
    {
        if ($rate->estimated_days_min && $rate->estimated_days_max) {
            return "{$rate->estimated_days_min}–{$rate->estimated_days_max} days";
        }

        if ($rate->estimated_days_min) {
            return "{$rate->estimated_days_min}+ days";
        }

        return null;
    }
}
