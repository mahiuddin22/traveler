<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\ContactInquiry;
use App\Models\Notice;
use App\Models\Promo;
use App\Models\Review;
use App\Models\Wishlist;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    use ApiResponse;

    public function __invoke(Request $request): JsonResponse
    {
        $user = $request->user();

        $bookings = Booking::query()
            ->with(['package:id,destination_id,title,slug', 'package.destination:id,name', 'tourEvent:id,title,slug'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $promos = Promo::query()
            ->with('package:id,title,slug')
            ->where('is_active', true)
            ->where(function ($query): void {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->where(function ($query) use ($user): void {
                $query->where('target_user_id', $user->id)
                    ->orWhereNull('target_user_id');
            })
            ->orderByRaw('CASE WHEN target_user_id IS NOT NULL THEN 0 ELSE 1 END')
            ->latest()
            ->get();

        $activeBookings = $bookings->whereIn('status', ['pending', 'confirmed'])->count();
        $completedBookings = $bookings->where('status', 'completed')->count();

        $wishlist = Wishlist::query()
            ->with('package.destination')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $notices = Notice::query()
            ->where('is_active', true)
            ->where(function ($q): void {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->latest()
            ->take(5)
            ->get();

        $myReviews = Review::query()
            ->with('package:id,title,slug')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $reviewedPackageIds = $myReviews->pluck('package_id')->all();
        $reviewablePackages = $bookings
            ->filter(fn ($b) => $b->status !== 'cancelled' && $b->travel_date && $b->travel_date->lt(now()->startOfDay()) && ! in_array($b->package_id, $reviewedPackageIds, true))
            ->map(fn ($b) => $b->package)
            ->filter()
            ->unique('id')
            ->values();

        $inquiries = ContactInquiry::query()
            ->where('user_id', $user->id)
            ->orWhere('email', $user->email)
            ->latest()
            ->get();

        return $this->success([
            'overview' => [
                'total_trips' => $bookings->count(),
                'active_bookings' => $activeBookings,
                'completed_bookings' => $completedBookings,
                'available_promos_count' => $promos->count(),
                'wishlist_count' => $wishlist->count(),
                'reviews_count' => $myReviews->count(),
            ],
            'promos' => $promos,
            'bookings' => $bookings,
            'wishlist' => $wishlist,
            'notices' => $notices,
            'my_reviews' => $myReviews,
            'reviewable_packages' => $reviewablePackages,
            'inquiries' => $inquiries,
        ], 'Dashboard data fetched successfully.');
    }
}
