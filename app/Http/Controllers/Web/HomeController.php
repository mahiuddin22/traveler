<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\LimitedOffer;
use App\Models\Notice;
use App\Models\Package;
use App\Models\Review;
use App\Models\TourEvent;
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
                ->take(4)
                ->get();

            $packages = Package::query()
                ->with([
                    'destination',
                    'tourEvents' => fn ($q) => $q->where('is_active', true)
                        ->where('status', '!=', 'cancelled')
                        ->where('starts_at', '>=', now()->startOfDay())
                        ->orderBy('starts_at'),
                ])
                ->withAvg('reviews', 'rating')
                ->withCount('reviews')
                ->where('is_active', true)
                ->orderBy('price_per_person')
                ->take(3)
                ->get();

            $reviews = Review::query()
                ->with(['package:id,title,slug', 'user:id,name,avatar_url'])
                ->where('is_featured', true)
                ->latest()
                ->take(10)
                ->get();

            $limitedOffers = LimitedOffer::query()
                ->with([
                    'package.destination',
                    'package.tourEvents' => fn ($q) => $q->where('is_active', true)
                        ->where('status', '!=', 'cancelled')
                        ->where('starts_at', '>=', now()->startOfDay())
                        ->orderBy('starts_at'),
                ])
                ->where('is_active', true)
                ->where('ends_at', '>', now())
                ->orderBy('ends_at')
                ->get();

            $notices = Notice::query()
                ->where('is_active', true)
                ->where(function ($q): void {
                    $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
                })
                ->latest()
                ->take(4)
                ->get();

            $tourEvents = TourEvent::query()
                ->with(['package.destination'])
                ->withSum(['bookings as booked_travelers' => fn ($q) => $q->where('status', '!=', 'cancelled')], 'travelers_count')
                ->withSum(['bookings as cancelled_travelers' => fn ($q) => $q->where('status', 'cancelled')], 'travelers_count')
                ->where('is_active', true)
                ->where('status', '!=', 'cancelled')
                ->where('starts_at', '>=', now()->startOfDay())
                ->orderBy('starts_at')
                ->take(6)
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
                (object) ['id' => 1, 'reviewer_name' => 'Arafat Rahman', 'reviewer_avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=200&q=80', 'rating' => 5, 'highlight_tag' => 'Sunrise Above Clouds', 'photo_url' => 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=800&q=80', 'comment' => 'Waking up above the clouds in Sajek was unforgettable. Seamless coordination!', 'package' => (object) ['title' => 'Sajek Cloudscape 3D/2N Escape', 'slug' => 'sajek-cloudscape-3d2n']],
                (object) ['id' => 2, 'reviewer_name' => 'Nadia Karim', 'reviewer_avatar' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=200&q=80', 'rating' => 5, 'highlight_tag' => 'Marine Drive Sunset', 'photo_url' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=80', 'comment' => 'Clean ocean-view rooms and very smooth Marine Drive sunset trip.', 'package' => (object) ['title' => "Cox's Bazar & Inani Luxury Retreat", 'slug' => 'coxs-bazar-inani-retreat']],
                (object) ['id' => 3, 'reviewer_name' => 'Farhan Chowdhury', 'reviewer_avatar' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=200&q=80', 'rating' => 5, 'highlight_tag' => 'Ratargul Canopy', 'photo_url' => 'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?auto=format&fit=crop&w=800&q=80', 'comment' => 'Gliding through Ratargul at dawn felt like another world. Authentic Sylheti lunch!', 'package' => (object) ['title' => 'Sylhet Tea & Swamp Expedition', 'slug' => 'sylhet-tea-swamp-expedition']],
            ]);

            $limitedOffers = collect([
                (object) [
                    'id' => 1,
                    'title' => 'Winter Cloudscape Flash Deal',
                    'badge_text' => '20% OFF · Flash Sale',
                    'discount_percent' => 20,
                    'ends_at' => now()->addDays(5),
                    'package' => $packages->first(),
                ],
            ]);

            $notices = collect([
                (object) [
                    'id' => 1,
                    'title' => 'Winter Sajek & Bandarban Departures Open',
                    'message' => 'Early-bird seats for December–January hill expeditions are now open. Use WELCOME10 at checkout.',
                    'type' => 'promo',
                ],
            ]);

            $tourEvents = collect();
        }

        return view('home', compact('destinations', 'packages', 'reviews', 'limitedOffers', 'notices', 'tourEvents', 'dbReady'));
    }
}
