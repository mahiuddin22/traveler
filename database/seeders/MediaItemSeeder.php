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
            [
                'title' => 'Sajek Morning Clouds',
                'type' => 'image',
                'url' => '/images/tours/sajek-rangamati.jpg',
                'file_name' => 'sajek-clouds.jpg',
                'mime_type' => 'image/jpeg',
                'file_size' => 834682,
                'show_on_frontend' => true,
                'uploaded_by' => $admin?->id,
            ],
            [
                'title' => "Cox's Bazar Sunset Waves",
                'type' => 'image',
                'url' => '/images/tours/coxs-bazar.jpg',
                'file_name' => 'coxs-sunset.jpg',
                'mime_type' => 'image/jpeg',
                'file_size' => 127591,
                'show_on_frontend' => true,
                'uploaded_by' => $admin?->id,
            ],
            [
                'title' => 'Sylhet Ratargul Swamp',
                'type' => 'image',
                'url' => '/images/tours/sylhet.jpg',
                'file_name' => 'sylhet-forest.jpg',
                'mime_type' => 'image/jpeg',
                'file_size' => 218070,
                'show_on_frontend' => true,
                'uploaded_by' => $admin?->id,
            ],
            [
                'title' => 'Rangamati Kaptai Hanging Bridge',
                'type' => 'image',
                'url' => '/images/tours/rangamati-lake.jpg',
                'file_name' => 'rangamati-lake.jpg',
                'mime_type' => 'image/jpeg',
                'file_size' => 412101,
                'show_on_frontend' => true,
                'uploaded_by' => $admin?->id,
            ],
            [
                'title' => 'Bandarban Nilgiri Peaks',
                'type' => 'image',
                'url' => '/images/tours/bandarban.jpg',
                'file_name' => 'bandarban-nilgiri.jpg',
                'mime_type' => 'image/jpeg',
                'file_size' => 245037,
                'show_on_frontend' => true,
                'uploaded_by' => $admin?->id,
            ],
            [
                'title' => "Saint Martin's Coral Island",
                'type' => 'image',
                'url' => '/images/tours/saint-martin.jpg',
                'file_name' => 'saint-martin.jpg',
                'mime_type' => 'image/jpeg',
                'file_size' => 461581,
                'show_on_frontend' => true,
                'uploaded_by' => $admin?->id,
            ],
            [
                'title' => 'Bholaganj Sada Pathor, Sylhet',
                'type' => 'image',
                'url' => '/images/tours/sylhet-sadapathor.jpg',
                'file_name' => 'sylhet-sadapathor.jpg',
                'mime_type' => 'image/jpeg',
                'file_size' => 778230,
                'show_on_frontend' => true,
                'uploaded_by' => $admin?->id,
            ],
            [
                'title' => "Himchari Hills, Cox's Bazar",
                'type' => 'image',
                'url' => '/images/tours/himchari.jpg',
                'file_name' => 'himchari.jpg',
                'mime_type' => 'image/jpeg',
                'file_size' => 122579,
                'show_on_frontend' => true,
                'uploaded_by' => $admin?->id,
            ],
        ];

        foreach ($items as $item) {
            MediaItem::query()->updateOrCreate(['file_name' => $item['file_name']], $item);
        }
    }
}
