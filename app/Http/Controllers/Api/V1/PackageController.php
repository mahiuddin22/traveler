<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        $query = Package::query()
            ->with('destination')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->where('is_active', true);

        if ($request->filled('destination_id')) {
            $query->where('destination_id', $request->integer('destination_id'));
        }

        if ($request->filled('search')) {
            $term = '%' . trim((string) $request->input('search')) . '%';
            $query->where(function ($q) use ($term): void {
                $q->where('title', 'like', $term)
                    ->orWhere('short_description', 'like', $term);
            });
        }

        return $this->success($query->orderBy('price_per_person')->get(), 'Packages fetched successfully.');
    }

    public function show(string $slug): JsonResponse
    {
        $package = Package::query()
            ->where('slug', $slug)
            ->with(['destination', 'reviews.user:id,name,username,avatar_url'])
            ->withAvg('reviews', 'rating')
            ->first();

        if (! $package) {
            return $this->error('Package not found.', 404);
        }

        return $this->success($package, 'Package fetched successfully.');
    }
}
