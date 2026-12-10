<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Package;
use App\Models\User;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        if (Booking::query()->count() > 0) {
            return;
        }

        $arafat = User::query()->where('email', 'arafat@traveler.test')->first();
        $nadia = User::query()->where('email', 'nadia@traveler.test')->first();
        $packages = Package::query()->orderBy('id')->get();

        if ($arafat && $packages->count() >= 3) {
            Booking::create([
                'user_id' => $arafat->id,
                'package_id' => $packages[0]->id,
                'traveler_name' => $arafat->name,
                'traveler_email' => $arafat->email,
                'traveler_phone' => $arafat->phone,
                'travel_date' => now()->addDays(14)->toDateString(),
                'travelers_count' => 2,
                'price_per_person' => 6500,
                'promo_code' => 'WELCOME10',
                'discount_amount' => 1300,
                'final_total' => 11700,
                'payment_status' => 'paid',
                'paid_amount' => 11700,
                'status' => 'confirmed',
            ]);

            Booking::create([
                'user_id' => $arafat->id,
                'package_id' => $packages[1]->id,
                'traveler_name' => $arafat->name,
                'traveler_email' => $arafat->email,
                'traveler_phone' => $arafat->phone,
                'travel_date' => now()->addDays(21)->toDateString(),
                'travelers_count' => 1,
                'price_per_person' => 8900,
                'promo_code' => null,
                'discount_amount' => 0,
                'final_total' => 8900,
                'payment_status' => 'paid',
                'paid_amount' => 8900,
                'refund_percent' => 80,
                'refund_amount' => 7120,
                'status' => 'cancelled',
                'cancelled_at' => now()->subDay(),
            ]);

            Booking::create([
                'user_id' => $arafat->id,
                'package_id' => $packages[2]->id,
                'traveler_name' => $arafat->name,
                'traveler_email' => $arafat->email,
                'traveler_phone' => $arafat->phone,
                'travel_date' => now()->subDays(8)->toDateString(),
                'travelers_count' => 2,
                'price_per_person' => 4800,
                'promo_code' => null,
                'discount_amount' => 0,
                'final_total' => 9600,
                'payment_status' => 'paid',
                'paid_amount' => 9600,
                'status' => 'completed',
            ]);
        }

        if ($nadia && $packages->count() >= 2) {
            Booking::create([
                'user_id' => $nadia->id,
                'package_id' => $packages[0]->id,
                'traveler_name' => $nadia->name,
                'traveler_email' => $nadia->email,
                'traveler_phone' => $nadia->phone,
                'travel_date' => now()->addDays(14)->toDateString(),
                'travelers_count' => 3,
                'price_per_person' => 6500,
                'promo_code' => null,
                'discount_amount' => 0,
                'final_total' => 19500,
                'payment_status' => 'unpaid',
                'paid_amount' => 0,
                'status' => 'pending',
            ]);

            Booking::create([
                'user_id' => $nadia->id,
                'package_id' => $packages[1]->id,
                'traveler_name' => $nadia->name,
                'traveler_email' => $nadia->email,
                'traveler_phone' => $nadia->phone,
                'travel_date' => now()->subDays(12)->toDateString(),
                'travelers_count' => 2,
                'price_per_person' => 8900,
                'promo_code' => 'TRAVEL500',
                'discount_amount' => 500,
                'final_total' => 17300,
                'payment_status' => 'paid',
                'paid_amount' => 17300,
                'status' => 'completed',
            ]);
        }
    }
}
