<?php

namespace Database\Seeders;

use App\Models\ShippingRate;
use App\Models\ShippingZone;
use Illuminate\Database\Seeder;

class ShippingSeeder extends Seeder
{
    public function run(): void
    {
        $domestic = ShippingZone::updateOrCreate(
            ['name' => 'United States'],
            [
                'countries' => ['US'],
                'is_active' => true,
                'sort_order' => 1,
            ]
        );

        ShippingRate::updateOrCreate(
            ['shipping_zone_id' => $domestic->id, 'name' => 'Standard Shipping'],
            [
                'price' => 5.99,
                'free_over_amount' => 75.00,
                'estimated_days_min' => 3,
                'estimated_days_max' => 5,
                'is_active' => true,
            ]
        );

        $canada = ShippingZone::updateOrCreate(
            ['name' => 'Canada'],
            [
                'countries' => ['CA'],
                'is_active' => true,
                'sort_order' => 2,
            ]
        );

        ShippingRate::updateOrCreate(
            ['shipping_zone_id' => $canada->id, 'name' => 'Standard Shipping'],
            [
                'price' => 12.99,
                'free_over_amount' => 100.00,
                'estimated_days_min' => 5,
                'estimated_days_max' => 10,
                'is_active' => true,
            ]
        );

        $europeanUnion = ShippingZone::updateOrCreate(
            ['name' => 'European Union'],
            [
                'countries' => ['GB', 'DE', 'FR', 'IT', 'ES', 'NL'],
                'is_active' => true,
                'sort_order' => 3,
            ]
        );

        ShippingRate::updateOrCreate(
            ['shipping_zone_id' => $europeanUnion->id, 'name' => 'EU Standard Shipping'],
            [
                'price' => 14.99,
                'free_over_amount' => 120.00,
                'estimated_days_min' => 5,
                'estimated_days_max' => 12,
                'is_active' => true,
            ]
        );

        $international = ShippingZone::updateOrCreate(
            ['name' => 'International'],
            [
                'countries' => ['*'],
                'is_active' => true,
                'sort_order' => 99,
            ]
        );

        ShippingRate::updateOrCreate(
            ['shipping_zone_id' => $international->id, 'name' => 'International Shipping'],
            [
                'price' => 24.99,
                'free_over_amount' => null,
                'estimated_days_min' => 7,
                'estimated_days_max' => 21,
                'is_active' => true,
            ]
        );
    }
}
