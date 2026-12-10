<?php

namespace Database\Seeders;

use App\Models\Package;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        if (Review::query()->count() > 0) {
            return;
        }

        $arafat = User::query()->where('email', 'arafat@traveler.test')->first();
        $nadia = User::query()->where('email', 'nadia@traveler.test')->first();
        $admin = User::query()->where('email', 'admin@traveler.test')->first();
        $packages = Package::query()->orderBy('id')->get();

        if ($packages->count() >= 3) {
            Review::create([
                'package_id' => $packages[0]->id,
                'user_id' => $arafat?->id,
                'reviewer_name' => $arafat?->name ?? 'Arafat Rahman',
                'reviewer_avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=200&q=80',
                'rating' => 5,
                'highlight_tag' => 'Sunrise Above Clouds',
                'comment' => 'Waking up above the clouds in Sajek was unforgettable. Seamless coordination from Dhaka to Ruilui Para!',
                'photo_url' => 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=800&q=80',
                'is_featured' => true,
            ]);
            Review::create([
                'package_id' => $packages[1]->id,
                'user_id' => $nadia?->id,
                'reviewer_name' => $nadia?->name ?? 'Nadia Karim',
                'reviewer_avatar' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=200&q=80',
                'rating' => 5,
                'highlight_tag' => 'Marine Drive Sunset',
                'comment' => 'Clean ocean-view rooms and very smooth Marine Drive sunset trip. The concierge team was super attentive.',
                'photo_url' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=80',
                'is_featured' => true,
            ]);
            Review::create([
                'package_id' => $packages[2]->id,
                'user_id' => $admin?->id,
                'reviewer_name' => 'Farhan Chowdhury',
                'reviewer_avatar' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=200&q=80',
                'rating' => 5,
                'highlight_tag' => 'Ratargul Canopy',
                'comment' => 'Gliding through Ratargul at dawn felt like another world. Authentic Sylheti lunch was a lovely bonus!',
                'photo_url' => 'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?auto=format&fit=crop&w=800&q=80',
                'is_featured' => true,
            ]);
        }
    }
}
