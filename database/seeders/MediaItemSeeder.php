<?php

namespace Database\Seeders;

use App\Models\MediaItem;
use App\Models\User;
use Illuminate\Database\Seeder;

class MediaItemSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('role', User::ROLE_ADMIN)->first();

        $items = [
            ['title' => 'Bandarban Nilgiri Resort', 'file_name' => 'media_1797149531_fnwnt.jpg'],
            ['title' => 'Bandarban Nilgiri View', 'file_name' => 'media_1797149529_jhtfx.jpg'],
            ['title' => 'Nilgiri Hills Ridge', 'file_name' => 'media_1797149531_rkpg9.jpg'],
            ['title' => 'Ratargul Swamp Forest', 'file_name' => 'media_1797149531_0lswc.jpg'],
            ['title' => "Cox's Bazar Longest Sea Beach", 'file_name' => 'media_1797149530_sjaoi.jpg'],
            ['title' => "Cox's Bazar Coastline", 'file_name' => 'media_1797149532_uyvch.jpg'],
            ['title' => 'Bangladesh Scenic Landscape', 'file_name' => 'media_1797149529_gkedu.jpg'],
            ['title' => 'Sunset Hill Panorama', 'file_name' => 'media_1797149532_kgwyr.jpg'],
            ['title' => 'Eco Valley Retreat', 'file_name' => 'media_1797148550_p5zwv.jpg'],
            ['title' => 'Hilltop Horizon', 'file_name' => 'media_1796892900_sokhl.jpg'],
            ['title' => 'Tropical Coast', 'file_name' => 'media_1797149530_v5ngv.jpg'],
            ['title' => 'Sajek Helipad & Clouds', 'file_name' => 'sajek-helipad.jpg'],
            ['title' => "Saint Martin's Coral Island", 'file_name' => 'saint-martin.jpg'],
            ['title' => 'Rangamati Kaptai Lake', 'file_name' => 'rangamati-lake.jpg'],
            ['title' => 'Sylhet Tea Garden', 'file_name' => 'sylhet-tea.jpg'],
            ['title' => 'Bholaganj Sada Pathor', 'file_name' => 'sylhet-sadapathor.jpg'],
            ['title' => 'Traveler Brand Emblem', 'file_name' => 'media_1797159753_vense.png'],
        ];

        foreach ($items as $item) {
            $path = public_path('uploads/gallery/' . $item['file_name']);
            if (! is_file($path)) {
                continue;
            }

            $ext = strtolower(pathinfo($item['file_name'], PATHINFO_EXTENSION));
            $mime = $ext === 'png' ? 'image/png' : 'image/jpeg';

            MediaItem::query()->updateOrCreate(
                ['url' => '/uploads/gallery/' . $item['file_name']],
                [
                    'title' => $item['title'],
                    'type' => 'image',
                    'file_name' => $item['file_name'],
                    'mime_type' => $mime,
                    'file_size' => (int) filesize($path),
                    'show_on_frontend' => true,
                    'uploaded_by' => $admin?->id,
                ]
            );
        }
    }
}
