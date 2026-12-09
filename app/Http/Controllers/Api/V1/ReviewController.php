<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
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
        $validated = $request->validate([
            'package_id' => ['required', 'integer', 'exists:packages,id'],
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'reviewer_name' => ['nullable', 'string', 'max:120'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'max:1000'],
        ]);

        $review = Review::create([
            'package_id' => $validated['package_id'],
            'user_id' => $validated['user_id'] ?? $request->user()?->id,
            'reviewer_name' => $validated['reviewer_name'] ?? 'Guest Traveler',
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
        ]);

        $review->load(['package:id,title,slug', 'user:id,name,username,avatar_url']);

        return $this->success($review, 'Review submitted successfully.', 201);
    }
}
