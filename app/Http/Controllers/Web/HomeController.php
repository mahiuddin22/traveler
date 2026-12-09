<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\Package;
use App\Models\Review;
use Illuminate\View\View;
use Throwable;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $dbReady = true;

        try {
            $destinations = Destination::query()
                ->withCount('packages')
                ->orderByDesc('is_featured')
                ->orderBy('name')
                ->get();

            $packages = Package::query()
                ->with('destination')
                ->withAvg('reviews', 'rating')
                ->withCount('reviews')
                ->where('is_active', true)
                ->orderBy('price_per_person')
                ->get();

            $reviews = Review::query()
                ->with(['package:id,title', 'user:id,name'])
                ->latest()
                ->take(4)
                ->get();
        } catch (Throwable) {
            $dbReady = false;
            $destinations = collect([
                (object) ['id' => 1, 'name' => 'Sajek Valley', 'slug' => 'sajek-valley', 'division' => 'Rangamati', 'summary' => 'Above-the-clouds hill retreat with panoramic sunrise views.', 'image_url' => 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=900&q=80', 'packages_count' => 1],
                (object) ['id' => 2, 'name' => "Cox's Bazar", 'slug' => 'coxs-bazar', 'division' => 'Chattogram', 'summary' => 'The longest natural sandy sea beach with serene Marine Drive sunsets.', 'image_url' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=900&q=80', 'packages_count' => 1],
                (object) ['id' => 3, 'name' => 'Sylhet & Ratargul', 'slug' => 'sylhet-ratargul', 'division' => 'Sylhet', 'summary' => 'Lush tea gardens, crystal-clear Jaflong rivers, and swamp forests.', 'image_url' => 'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?auto=format&fit=crop&w=900&q=80', 'packages_count' => 1],
            ]);

            $packages = collect([
                (object) [
                    'id' => 1,
                    'title' => 'Sajek Cloudscape 3D/2N Escape',
                    'slug' => 'sajek-cloudscape-3d2n',
                    'duration_days' => 3,
                    'price_per_person' => 6500,
                    'max_travelers' => 14,
                    'short_description' => 'AC transport from Dhaka, Chander Gari ride, eco-resort stay, and guided Konglak trek.',
                    'image_url' => 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=900&q=80',
                    'destination' => (object) ['name' => 'Sajek Valley'],
                    'reviews_avg_rating' => 4.9,
                    'reviews_count' => 18,
                ],
                (object) [
                    'id' => 2,
                    'title' => "Cox's Bazar & Inani Luxury Retreat",
                    'slug' => 'coxs-bazar-inani-retreat',
                    'duration_days' => 3,
                    'price_per_person' => 8900,
                    'max_travelers' => 20,
                    'short_description' => 'Ocean-view hotel, Marine Drive sunset tour, Inani coral beach, and breakfast buffet.',
                    'image_url' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=900&q=80',
                    'destination' => (object) ['name' => "Cox's Bazar"],
                    'reviews_avg_rating' => 4.8,
                    'reviews_count' => 24,
                ],
                (object) [
                    'id' => 3,
                    'title' => 'Sylhet Tea & Swamp Expedition',
                    'slug' => 'sylhet-tea-swamp-expedition',
                    'duration_days' => 2,
                    'price_per_person' => 4800,
                    'max_travelers' => 16,
                    'short_description' => 'Ratargul boat ride, Sada Pathor, Malnicherra tea estate, and local Sylheti dining.',
                    'image_url' => 'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?auto=format&fit=crop&w=900&q=80',
                    'destination' => (object) ['name' => 'Sylhet & Ratargul'],
                    'reviews_avg_rating' => 4.7,
                    'reviews_count' => 12,
                ],
            ]);

            $reviews = collect([
                (object) ['reviewer_name' => 'Arafat Rahman', 'rating' => 5, 'comment' => 'Waking up above the clouds in Sajek was unforgettable. Seamless coordination!', 'package' => (object) ['title' => 'Sajek Cloudscape 3D/2N Escape']],
                (object) ['reviewer_name' => 'Nadia Karim', 'rating' => 5, 'comment' => 'Clean ocean-view rooms and very smooth Marine Drive sunset trip.', 'package' => (object) ['title' => "Cox's Bazar & Inani Luxury Retreat"]],
            ]);
        }

        return view('home', compact('destinations', 'packages', 'reviews', 'dbReady'));
    }
}
