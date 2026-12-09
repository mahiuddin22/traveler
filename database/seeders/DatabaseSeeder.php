<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Destination;
use App\Models\Package;
use App\Models\Promo;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@traveler.test'],
            [
                'name' => 'Traveler Admin',
                'username' => 'admin',
                'password_hash' => 'password',
                'phone' => '+8801700000001',
                'role' => User::ROLE_ADMIN,
            ]
        );

        $traveler = User::query()->updateOrCreate(
            ['email' => 'arafat@traveler.test'],
            [
                'name' => 'Arafat Rahman',
                'username' => 'arafat',
                'password_hash' => 'password',
                'phone' => '+8801700000002',
                'role' => User::ROLE_USER,
            ]
        );

        $travelerTwo = User::query()->updateOrCreate(
            ['email' => 'nadia@traveler.test'],
            [
                'name' => 'Nadia Karim',
                'username' => 'nadia',
                'password_hash' => 'password',
                'phone' => '+8801700000003',
                'role' => User::ROLE_USER,
            ]
        );

        $destinations = collect([
            [
                'name' => 'Sajek Valley',
                'slug' => 'sajek-valley',
                'country' => 'Bangladesh',
                'division' => 'Rangamati',
                'summary' => 'Above-the-clouds hill retreat with panoramic sunrise views and bamboo cottages.',
                'image_url' => 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=900&q=80',
                'is_featured' => true,
            ],
            [
                'name' => "Cox's Bazar",
                'slug' => 'coxs-bazar',
                'country' => 'Bangladesh',
                'division' => 'Chattogram',
                'summary' => 'The longest natural sandy sea beach in the world with serene Marine Drive sunsets.',
                'image_url' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=900&q=80',
                'is_featured' => true,
            ],
            [
                'name' => 'Sylhet & Ratargul',
                'slug' => 'sylhet-ratargul',
                'country' => 'Bangladesh',
                'division' => 'Sylhet',
                'summary' => 'Lush tea gardens, crystal-clear Jaflong rivers, and freshwater swamp forests.',
                'image_url' => 'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?auto=format&fit=crop&w=900&q=80',
                'is_featured' => true,
            ],
            [
                'name' => 'Bandarban Trails',
                'slug' => 'bandarban-trails',
                'country' => 'Bangladesh',
                'division' => 'Bandarban',
                'summary' => 'Nilgiri peaks, Bogalake treks, and mist-covered tribal highlands.',
                'image_url' => 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=900&q=80',
                'is_featured' => false,
            ],
        ])->map(fn (array $item) => Destination::query()->updateOrCreate(['slug' => $item['slug']], $item));

        $packages = collect([
            [
                'destination_id' => $destinations[0]->id,
                'title' => 'Sajek Cloudscape 3D/2N Escape',
                'slug' => 'sajek-cloudscape-3d2n',
                'duration_days' => 3,
                'price_per_person' => 6500,
                'max_travelers' => 14,
                'short_description' => 'AC transport from Dhaka, Chander Gari ride, eco-resort stay, and guided Konglak trek.',
                'image_url' => 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=900&q=80',
                'is_active' => true,
            ],
            [
                'destination_id' => $destinations[1]->id,
                'title' => "Cox's Bazar & Inani Luxury Retreat",
                'slug' => 'coxs-bazar-inani-retreat',
                'duration_days' => 3,
                'price_per_person' => 8900,
                'max_travelers' => 20,
                'short_description' => 'Ocean-view hotel, Marine Drive sunset tour, Inani coral beach, and breakfast buffet.',
                'image_url' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=900&q=80',
                'is_active' => true,
            ],
            [
                'destination_id' => $destinations[2]->id,
                'title' => 'Sylhet Tea & Swamp Expedition',
                'slug' => 'sylhet-tea-swamp-expedition',
                'duration_days' => 2,
                'price_per_person' => 4800,
                'max_travelers' => 16,
                'short_description' => 'Ratargul boat ride, Sada Pathor, Malnicherra tea estate, and local Sylheti dining.',
                'image_url' => 'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?auto=format&fit=crop&w=900&q=80',
                'is_active' => true,
            ],
            [
                'destination_id' => $destinations[3]->id,
                'title' => 'Bandarban Nilgiri & Bogalake',
                'slug' => 'bandarban-nilgiri-bogalake',
                'duration_days' => 4,
                'price_per_person' => 9500,
                'max_travelers' => 10,
                'short_description' => 'Guided hill trek, Bogalake lakeside homestay, and sunrise over Nilgiri ridge.',
                'image_url' => 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=900&q=80',
                'is_active' => true,
            ],
        ])->map(fn (array $item) => Package::query()->updateOrCreate(['slug' => $item['slug']], $item));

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

        if (Review::query()->count() === 0) {
            Review::create([
                'package_id' => $packages[0]->id,
                'user_id' => $traveler->id,
                'reviewer_name' => $traveler->name,
                'rating' => 5,
                'comment' => 'Waking up above the clouds in Sajek was unforgettable. Seamless coordination!',
            ]);
            Review::create([
                'package_id' => $packages[1]->id,
                'user_id' => $admin->id,
                'reviewer_name' => 'Nadia Karim',
                'rating' => 5,
                'comment' => 'Clean ocean-view rooms and very smooth Marine Drive sunset trip.',
            ]);
        }

        if (Booking::query()->count() === 0) {
            $subtotal = 6500 * 2;
            $discount = 1300;
            Booking::create([
                'user_id' => $traveler->id,
                'package_id' => $packages[0]->id,
                'traveler_name' => $traveler->name,
                'traveler_email' => $traveler->email,
                'traveler_phone' => $traveler->phone,
                'travel_date' => now()->addDays(14)->toDateString(),
                'travelers_count' => 2,
                'price_per_person' => 6500,
                'promo_code' => 'WELCOME10',
                'discount_amount' => $discount,
                'final_total' => max(0, $subtotal - $discount),
                'status' => 'confirmed',
            ]);
        }
    }
}
