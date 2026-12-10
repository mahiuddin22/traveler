<?php

namespace Database\Seeders;

use App\Models\Promo;
use Illuminate\Database\Seeder;

class PromoSeeder extends Seeder
{
    public function run(): void
    {
        Promo::query()->updateOrCreate(
            ['code' => 'WELCOME10'],
            [
                'discount_type' => Promo::TYPE_PERCENT,
                'discount_value' => 10,
                'target_user_id' => null,
                'package_id' => null,
                'expires_at' => now()->addMonths(6),
                'is_active' => true,
            ]
        );

        Promo::query()->updateOrCreate(
            ['code' => 'TRAVEL500'],
            [
                'discount_type' => Promo::TYPE_FIXED_BDT,
                'discount_value' => 500,
                'target_user_id' => null,
                'package_id' => null,
                'expires_at' => now()->addMonths(3),
                'is_active' => true,
            ]
        );
    }
}
