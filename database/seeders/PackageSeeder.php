<?php

namespace Database\Seeders;

use App\Models\Destination;
use App\Models\Package;
use Illuminate\Database\Seeder;

class PackageSeeder extends Seeder
{
    public function run(): void
    {
        $sajek = Destination::query()->where('slug', 'sajek-valley')->first();
        $coxs = Destination::query()->where('slug', 'coxs-bazar')->first();
        $sylhet = Destination::query()->where('slug', 'sylhet-ratargul')->first();
        $bandarban = Destination::query()->where('slug', 'bandarban-trails')->first();

        $packages = [
            [
                'destination_id' => $sajek?->id,
                'title' => 'Sajek Cloudscape 3D/2N Escape',
                'slug' => 'sajek-cloudscape-3d2n',
                'duration_days' => 3,
                'price_per_person' => 6500,
                'max_travelers' => 14,
                'short_description' => 'AC transport from Dhaka, Chander Gari ride, eco-resort stay, and guided Konglak trek.',
                'full_description' => 'Experience the magic of waking up above a sea of clouds in Sajek Valley. Includes AC coach transfers, Chander Gari rides, eco-resorts at Ruilui Para, and guided sunrise hike to Konglak Peak.',
                'location' => 'Sajek Valley, Rangamati Hill District',
                'itinerary' => [
                    ['day' => 'Day 1', 'title' => 'Dhaka Departure & Hill Ascent', 'detail' => 'Overnight AC bus from Dhaka to Khagrachari and Chander Gari ride to Ruilui Para.'],
                    ['day' => 'Day 2', 'title' => 'Sunrise at Helipad & Konglak Trek', 'detail' => 'Early morning cloud-watching, Konglak Para trek, and evening bonfire.'],
                    ['day' => 'Day 3', 'title' => 'Alutila Cave & Return', 'detail' => 'Explore Alutila Cave & Risang Waterfall, and evening return coach to Dhaka.'],
                ],
                'inclusions' => ['Dhaka-Khagrachari-Dhaka AC Coach', 'Reserved Chander Gari', '2 Nights Eco-Resort Stay', '6 Traditional Meals', 'Dedicated Tour Lead'],
                'exclusions' => ['Personal shopping & tips', 'Entry tickets outside itinerary'],
                'gallery' => [
                    'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=900&q=80',
                    'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=900&q=80',
                ],
                'image_url' => 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=900&q=80',
                'is_active' => true,
            ],
            [
                'destination_id' => $coxs?->id,
                'title' => "Cox's Bazar & Inani Luxury Retreat",
                'slug' => 'coxs-bazar-inani-retreat',
                'duration_days' => 3,
                'price_per_person' => 8900,
                'max_travelers' => 20,
                'short_description' => 'Ocean-view hotel, Marine Drive sunset tour, Inani coral beach, and breakfast buffet.',
                'full_description' => "Unwind along the world's longest unbroken sandy coastline with ocean-facing boutique suites, Marine Drive sunset jeep tours, and curated seafood dining.",
                'location' => "Cox's Bazar & Inani Marine Drive",
                'itinerary' => [
                    ['day' => 'Day 1', 'title' => 'Arrival & Laboni Sunset', 'detail' => 'Check into sea-facing suite and evening stroll along Laboni beach.'],
                    ['day' => 'Day 2', 'title' => 'Marine Drive & Inani Coral Beach', 'detail' => 'Private open-jeep drive via Himchari to Inani Beach & sunset BBQ.'],
                    ['day' => 'Day 3', 'title' => 'Morning Dip & Departure', 'detail' => 'Buffet breakfast, Burmese market visit, and afternoon return.'],
                ],
                'inclusions' => ['AC Executive Transport', '2 Nights 4-Star Sea-View Suite', 'Daily Buffet Breakfast', 'Marine Drive Jeep Excursion'],
                'exclusions' => ['Parasailing & jet-ski fees', 'Personal laundry'],
                'gallery' => [
                    'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=900&q=80',
                    'https://images.unsplash.com/photo-1519046904884-53103b34b206?auto=format&fit=crop&w=900&q=80',
                ],
                'image_url' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=900&q=80',
                'is_active' => true,
            ],
            [
                'destination_id' => $sylhet?->id,
                'title' => 'Sylhet Tea & Swamp Expedition',
                'slug' => 'sylhet-tea-swamp-expedition',
                'duration_days' => 2,
                'price_per_person' => 4800,
                'max_travelers' => 16,
                'short_description' => 'Ratargul boat ride, Sada Pathor, Malnicherra tea estate, and local Sylheti dining.',
                'full_description' => 'Immerse yourself in the emerald heart of Sylhet—Ratargul Swamp Forest, Sada Pathor in Bholaganj, and rolling tea estates.',
                'location' => 'Sylhet, Ratargul & Bholaganj',
                'itinerary' => [
                    ['day' => 'Day 1', 'title' => 'Sada Pathor & Tea Estates', 'detail' => 'Boat trip to Sada Pathor and walk through Malnicherra Tea Garden.'],
                    ['day' => 'Day 2', 'title' => 'Ratargul Swamp & Return', 'detail' => 'Wooden boat expedition inside Ratargul Swamp Forest and evening return.'],
                ],
                'inclusions' => ['AC Transport', '1 Night Boutique Resort', 'All Boat Fees', 'Breakfast & Traditional Lunch'],
                'exclusions' => ['Personal snacks', 'Camera fees if applicable'],
                'gallery' => [
                    'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?auto=format&fit=crop&w=900&q=80',
                ],
                'image_url' => 'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?auto=format&fit=crop&w=900&q=80',
                'is_active' => true,
            ],
            [
                'destination_id' => $bandarban?->id,
                'title' => 'Bandarban Nilgiri & Bogalake',
                'slug' => 'bandarban-nilgiri-bogalake',
                'duration_days' => 4,
                'price_per_person' => 9500,
                'max_travelers' => 10,
                'short_description' => 'Guided hill trek, Bogalake lakeside homestay, and sunrise over Nilgiri ridge.',
                'full_description' => 'Traverse the dramatic ridges of Bandarban from Nilgiri to the tranquil emerald waters of Bogalake.',
                'location' => 'Bandarban, Ruma & Thanchi',
                'itinerary' => [
                    ['day' => 'Day 1', 'title' => 'Bandarban & Nilgiri Ridge', 'detail' => 'Chander Gari to Chimbuk & Nilgiri sunset viewpoint.'],
                    ['day' => 'Day 2', 'title' => 'Journey to Bogalake', 'detail' => 'Ruma Bazaar permits and trek to serene Bogalake.'],
                    ['day' => 'Day 3', 'title' => 'Lakeside Exploration', 'detail' => 'Chingri Waterfall hike and cultural dinner.'],
                    ['day' => 'Day 4', 'title' => 'Descent & Return', 'detail' => 'Meghla & Golden Temple visit, night coach to Dhaka.'],
                ],
                'inclusions' => ['AC Coach & 4x4 Chander Gari', '3 Nights Homestay/Resort', 'All Meals & Guide Fees'],
                'exclusions' => ['Personal trekking gear', 'Snacks & beverages'],
                'gallery' => [
                    'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=900&q=80',
                ],
                'image_url' => 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=900&q=80',
                'is_active' => true,
            ],
        ];

        foreach ($packages as $item) {
            if ($item['destination_id']) {
                Package::query()->updateOrCreate(['slug' => $item['slug']], $item);
            }
        }
    }
}
