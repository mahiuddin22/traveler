<?php

namespace Database\Seeders;

use App\Models\Destination;
use Illuminate\Database\Seeder;

class DestinationSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'name' => 'Sajek Valley',
                'slug' => 'sajek-valley',
                'country' => 'Bangladesh',
                'division' => 'Rangamati',
                'summary' => 'Above-the-clouds hill retreat with panoramic sunrise views and bamboo cottages.',
                'full_description' => 'Perched 1,800 feet above sea level in the Kasalong range of mountains, Sajek Valley is known as the Queen of Hills. Visitors wake up to drifting white clouds right outside their wooden eco-cottages, explore Konglak Para at sunrise, and experience warm indigenous hospitality.',
                'image_url' => '/uploads/gallery/sajek-helipad.jpg',
                'gallery' => [
                    '/uploads/gallery/sajek-helipad.jpg',
                    '/uploads/gallery/rangamati-lake.jpg',
                    '/uploads/gallery/media_1797148550_p5zwv.jpg',
                ],
                'is_featured' => true,
            ],
            [
                'name' => "Cox's Bazar",
                'slug' => 'coxs-bazar',
                'country' => 'Bangladesh',
                'division' => 'Chattogram',
                'summary' => 'The longest natural sandy sea beach in the world with serene Marine Drive sunsets.',
                'full_description' => "Stretching 120 kilometers along the Bay of Bengal, Cox's Bazar blends golden coastline with dramatic green hills along the Marine Drive. Enjoy tranquil sunsets at Inani coral beach, Himchari waterfalls, and fresh coastal seafood.",
                'image_url' => '/uploads/gallery/media_1797149530_sjaoi.jpg',
                'gallery' => [
                    '/uploads/gallery/media_1797149530_sjaoi.jpg',
                    '/uploads/gallery/media_1797149532_uyvch.jpg',
                    '/uploads/gallery/saint-martin.jpg',
                ],
                'is_featured' => true,
            ],
            [
                'name' => 'Sylhet & Ratargul',
                'slug' => 'sylhet-ratargul',
                'country' => 'Bangladesh',
                'division' => 'Sylhet',
                'summary' => 'Lush tea gardens, crystal-clear Jaflong rivers, and freshwater swamp forests.',
                'full_description' => 'Sylhet offers rolling emerald tea estates, the mystical submerged canopy of Ratargul Swamp Forest, and the crystal-clear stone beds of Sada Pathor in Bholaganj. Ideal for nature photographers and tranquil boat expeditions.',
                'image_url' => '/uploads/gallery/media_1797149531_0lswc.jpg',
                'gallery' => [
                    '/uploads/gallery/media_1797149531_0lswc.jpg',
                    '/uploads/gallery/sylhet-tea.jpg',
                    '/uploads/gallery/sylhet-sadapathor.jpg',
                ],
                'is_featured' => true,
            ],
            [
                'name' => 'Bandarban Trails',
                'slug' => 'bandarban-trails',
                'country' => 'Bangladesh',
                'division' => 'Bandarban',
                'summary' => 'Nilgiri peaks, Bogalake treks, and mist-covered tribal highlands.',
                'full_description' => "Bandarban is Bangladesh's premier highland adventure region. From the cloud-kissed Nilgiri ridge to the serene crater lake of Bogalake and cascading waterfalls, every trail reveals breathtaking mountain panoramas.",
                'image_url' => '/uploads/gallery/media_1797149531_fnwnt.jpg',
                'gallery' => [
                    '/uploads/gallery/media_1797149531_fnwnt.jpg',
                    '/uploads/gallery/media_1797149529_jhtfx.jpg',
                    '/uploads/gallery/media_1797149531_rkpg9.jpg',
                ],
                'is_featured' => false,
            ],
        ];

        foreach ($items as $item) {
            Destination::query()->updateOrCreate(['slug' => $item['slug']], $item);
        }
    }
}
