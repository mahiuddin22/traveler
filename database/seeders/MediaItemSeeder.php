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
            ['title' => 'Sajek Morning Clouds', 'file_name' => 'sajek-rangamati.jpg'],
            ['title' => 'Sajek Helipad & Valley', 'file_name' => 'sajek-helipad.jpg'],
            ['title' => 'Rangamati Kaptai Hanging Bridge', 'file_name' => 'rangamati-lake.jpg'],
            ['title' => "Cox's Bazar Sea Beach", 'file_name' => 'coxs-bazar.jpg'],
            ['title' => "Inani Coral Beach, Cox's Bazar", 'file_name' => 'coxs-inani.jpg'],
            ['title' => "Cox's Bazar Evening Sunset", 'file_name' => 'coxs-sunset.jpg'],
            ['title' => "Himchari Hills, Cox's Bazar", 'file_name' => 'himchari.jpg'],
            ['title' => "Saint Martin's Coral Island", 'file_name' => 'saint-martin.jpg'],
            ['title' => 'Sylhet Ratargul Swamp Forest', 'file_name' => 'sylhet.jpg'],
            ['title' => 'Sylhet Lakkatura Tea Garden', 'file_name' => 'sylhet-tea.jpg'],
            ['title' => 'Bholaganj Sada Pathor, Sylhet', 'file_name' => 'sylhet-sadapathor.jpg'],
            ['title' => 'Bandarban Nilgiri Peaks', 'file_name' => 'bandarban.jpg'],
            ['title' => 'Boga Lake, Bandarban', 'file_name' => 'bandarban-lake.jpg'],
            ['title' => 'Buddha Dhatu Jadi Golden Temple', 'file_name' => 'bandarban-golden.jpg'],
        ];

        foreach ($items as $item) {
            $path = public_path('images/tours/' . $item['file_name']);
            MediaItem::query()->updateOrCreate(
                ['file_name' => $item['file_name']],
                [
                    'title' => $item['title'],
                    'type' => 'image',
                    'url' => '/images/tours/' . $item['file_name'],
                    'mime_type' => 'image/jpeg',
                    'file_size' => is_file($path) ? (int) filesize($path) : 250000,
                    'show_on_frontend' => true,
                    'uploaded_by' => $admin?->id,
                ]
            );
        }
    }
}
