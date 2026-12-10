<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Booking;
use App\Models\Review;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        $query = Review::query()
            ->with(['package:id,title,slug', 'user:id,name,username,avatar_url'])
            ->latest();

        if ($request->filled('package_id')) {
            $query->where('package_id', $request->integer('package_id'));
        }

        return $this->success($query->get(), 'Reviews fetched successfully.');
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();
        if (! $user) {
            return $this->error('Please sign in to rate and share your tour experience.', 401);
        }

        $validated = $request->validate([
            'package_id' => ['required', 'integer', 'exists:packages,id'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'highlight_tag' => ['nullable', 'string', 'max:80'],
            'comment' => ['required', 'string', 'max:1000'],
            'photo_url' => ['nullable', 'string', 'max:500'],
        ]);

        $packageId = (int) $validated['package_id'];

        $eligibleBooking = Booking::query()
            ->where('user_id', $user->id)
            ->where('package_id', $packageId)
            ->where('status', '!=', 'cancelled')
            ->whereDate('travel_date', '<', now()->toDateString())
            ->exists();

        if (! $eligibleBooking) {
            return $this->error('You can only review a package you booked after its tour date has passed.', 422);
        }

        $alreadyReviewed = Review::query()
            ->where('user_id', $user->id)
            ->where('package_id', $packageId)
            ->exists();

        if ($alreadyReviewed) {
            return $this->error('You have already submitted a review for this package. Reviews can only be submitted once.', 422);
        }

        $review = Review::create([
            'package_id' => $packageId,
            'user_id' => $user->id,
            'reviewer_name' => $user->name,
            'reviewer_avatar' => $user->avatar_url ?? null,
            'rating' => $validated['rating'],
            'highlight_tag' => $validated['highlight_tag'] ?? 'Verified Traveler',
            'comment' => $validated['comment'],
            'photo_url' => $validated['photo_url'] ?? null,
            'is_featured' => true,
        ]);

        ActivityLog::record(
            'review.created',
            "{$review->reviewer_name} rated package #{$review->package_id} ({$review->rating}/5).",
            $user,
            'Review',
            $review->id,
            $request->ip()
        );

        $review->load(['package:id,title,slug', 'user:id,name,username,avatar_url']);

        return $this->success($review, 'Review submitted successfully.', 201);
    }
}
