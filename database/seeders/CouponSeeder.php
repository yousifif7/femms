<?php

namespace Database\Seeders;

use App\Enums\CouponType;
use App\Models\Coupon;
use Illuminate\Database\Seeder;

class CouponSeeder extends Seeder
{
    public function run(): void
    {
        Coupon::updateOrCreate(
            ['code' => 'WELCOME10'],
            [
                'type' => CouponType::Percentage,
                'value' => 10,
                'min_order_amount' => 50,
                'max_uses' => 100,
                'is_active' => true,
            ]
        );

        Coupon::updateOrCreate(
            ['code' => 'SAVE20'],
            [
                'type' => CouponType::Fixed,
                'value' => 20,
                'min_order_amount' => 100,
                'max_uses' => null,
                'is_active' => true,
            ]
        );
    }
}
