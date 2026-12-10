<?php

namespace Database\Seeders;

use App\Models\MediaItem;
use App\Models\User;
use Illuminate\Database\Seeder;

class MediaItemSeeder extends Seeder
{
    public function run(): void
    {
        if (MediaItem::query()->count() > 0) {
            return;
        }

        $admin = User::query()->where('role', User::ROLE_ADMIN)->first();

        MediaItem::create([
            'title' => 'Sajek Morning Clouds',
            'type' => 'image',
            'url' => 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1200&q=85',
            'file_name' => 'sajek-clouds.jpg',
            'mime_type' => 'image/jpeg',
            'file_size' => 245000,
            'show_on_frontend' => true,
            'uploaded_by' => $admin?->id,
        ]);
        MediaItem::create([
            'title' => "Cox's Bazar Sunset Waves",
            'type' => 'image',
            'url' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1200&q=85',
            'file_name' => 'coxs-sunset.jpg',
            'mime_type' => 'image/jpeg',
            'file_size' => 210000,
            'show_on_frontend' => true,
            'uploaded_by' => $admin?->id,
        ]);
        MediaItem::create([
            'title' => 'Sylhet Emerald Forest',
            'type' => 'image',
            'url' => 'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?auto=format&fit=crop&w=1200&q=85',
            'file_name' => 'sylhet-forest.jpg',
            'mime_type' => 'image/jpeg',
            'file_size' => 198000,
            'show_on_frontend' => true,
            'uploaded_by' => $admin?->id,
        ]);
    }
}
