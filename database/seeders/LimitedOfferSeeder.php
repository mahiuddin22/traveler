<?php

namespace Database\Seeders;

use App\Models\LimitedOffer;
use App\Models\Package;
use Illuminate\Database\Seeder;

class LimitedOfferSeeder extends Seeder
{
    public function run(): void
    {
        if (LimitedOffer::query()->count() > 0) {
            return;
        }

        $pkg = Package::query()->orderBy('id')->first();
        if ($pkg) {
            LimitedOffer::create([
                'package_id' => $pkg->id,
                'title' => 'Winter Cloudscape Flash Deal',
                'badge_text' => '20% OFF · Flash Sale',
                'discount_percent' => 20,
                'starts_at' => now()->subDay(),
                'ends_at' => now()->addDays(5),
                'is_active' => true,
            ]);
        }
    }
}
