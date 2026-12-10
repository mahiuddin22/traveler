<?php

namespace Database\Seeders;

use App\Models\Package;
use App\Models\PreBooking;
use App\Models\User;
use Illuminate\Database\Seeder;

class PreBookingSeeder extends Seeder
{
    public function run(): void
    {
        $pkg = Package::query()->first();
        $user = User::query()->where('role', 'user')->first();
        if (! $pkg) {
            return;
        }

        PreBooking::firstOrCreate(
            ['package_id' => $pkg->id, 'traveler_email' => $user?->email ?? 'prebook@traveler.test'],
            [
                'user_id' => $user?->id,
                'traveler_name' => $user?->name ?? 'Nadia Karim',
                'traveler_phone' => $user?->phone ?? '+8801711223344',
                'preferred_date' => now()->addDays(25)->toDateString(),
                'travelers_count' => 3,
                'notes' => 'Interested in the next weekend departure batch.',
                'status' => 'pending',
            ]
        );
    }
}
