<?php

namespace Database\Seeders;

use App\Models\Package;
use App\Models\TourEvent;
use Illuminate\Database\Seeder;

class TourEventSeeder extends Seeder
{
    public function run(): void
    {
        $packages = Package::query()->get()->keyBy('slug');

        $events = [
            [
                'package_slug' => 'sajek-cloudscape-3d2n',
                'title' => 'Sajek Winter Cloud Expedition — Batch 01',
                'slug' => 'sajek-winter-cloud-expedition-batch-01',
                'starts_at' => now()->addDays(5)->setTime(22, 0),
                'ends_at' => now()->addDays(8)->setTime(7, 0),
                'meeting_point' => 'Arambagh AC Counter, Dhaka',
                'total_seats' => 18,
                'price_per_person' => 6500,
                'cover_image_url' => '/uploads/gallery/rangamati-lake.jpg',
                'description' => '<p>Join our curated group departure to <strong>Sajek Valley &amp; Kaptai Lake</strong> above the clouds. Includes AC coach from Dhaka, Chander Gari hill transfer, Ruilui &amp; Konglak sunrise trek, bamboo chicken BBQ, and eco-resort stay.</p>',
                'status' => 'upcoming',
                'is_active' => true,
            ],
            [
                'package_slug' => 'coxs-bazar-inani-retreat',
                'title' => "Cox's Bazar Sunset & Marine Drive Weekend",
                'slug' => 'coxs-bazar-sunset-marine-drive-weekend',
                'starts_at' => now()->addDays(10)->setTime(21, 30),
                'ends_at' => now()->addDays(13)->setTime(8, 0),
                'meeting_point' => 'Fakirapool Tourist Hub, Dhaka',
                'total_seats' => 24,
                'price_per_person' => 7800,
                'cover_image_url' => '/uploads/gallery/saint-martin.jpg',
                'description' => '<p>Escape to the world’s longest natural sea beach with private Marine Drive excursion, Himchari &amp; Inani Beach sunset session, and beachfront resort stay.</p>',
                'status' => 'upcoming',
                'is_active' => true,
            ],
            [
                'package_slug' => 'sylhet-tea-swamp-expedition',
                'title' => 'Sylhet Ratargul & Sada Pathor Day-Night Group Tour',
                'slug' => 'sylhet-ratargul-sada-pathor-group-tour',
                'starts_at' => now()->addDays(14)->setTime(23, 0),
                'ends_at' => now()->addDays(16)->setTime(21, 0),
                'meeting_point' => 'Sayedabad / Mohakhali Counter, Dhaka',
                'total_seats' => 16,
                'price_per_person' => 5400,
                'cover_image_url' => '/uploads/gallery/sylhet-sadapathor.jpg',
                'description' => '<p>Explore misty tea estates, Ratargul Swamp Forest boat safari, and crystal-clear Bholaganj Sada Pathor waters with our experienced local guide.</p>',
                'status' => 'upcoming',
                'is_active' => true,
            ],
            [
                'package_slug' => 'bandarban-nilgiri-bogalake',
                'title' => 'Bandarban Nilgiri & Golden Temple Highland Trek',
                'slug' => 'bandarban-nilgiri-golden-temple-trek',
                'starts_at' => now()->addDays(18)->setTime(22, 0),
                'ends_at' => now()->addDays(22)->setTime(7, 0),
                'meeting_point' => 'Kalabagan Bus Terminal, Dhaka',
                'total_seats' => 12,
                'price_per_person' => 9500,
                'cover_image_url' => '/uploads/gallery/media_1797149531_rkpg9.jpg',
                'description' => '<p>Journey through the cloud-kissed Nilgiri ridge, Boga Lake crater waters, and the iconic Buddha Dhatu Jadi Golden Temple in Bandarban.</p>',
                'status' => 'upcoming',
                'is_active' => true,
            ],
        ];

        foreach ($events as $item) {
            $pkg = $packages->get($item['package_slug']) ?? $packages->first();
            if (! $pkg) {
                continue;
            }

            TourEvent::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'package_id' => $pkg->id,
                    'title' => $item['title'],
                    'starts_at' => $item['starts_at'],
                    'ends_at' => $item['ends_at'],
                    'meeting_point' => $item['meeting_point'],
                    'total_seats' => $item['total_seats'],
                    'price_per_person' => $item['price_per_person'] ?? $pkg->price_per_person,
                    'description' => $item['description'],
                    'cover_image_url' => $item['cover_image_url'] ?? $pkg->image_url,
                    'status' => $item['status'],
                    'is_active' => $item['is_active'],
                ]
            );
        }
    }
}
