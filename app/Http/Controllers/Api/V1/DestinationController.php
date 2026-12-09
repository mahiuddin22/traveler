<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

class DestinationController extends Controller
{
    use ApiResponse;

    public function index(): JsonResponse
    {
        $destinations = Destination::query()
            ->withCount('packages')
            ->orderByDesc('is_featured')
            ->orderBy('name')
            ->get();

        return $this->success($destinations, 'Destinations fetched successfully.');
    }

    public function show(string $slug): JsonResponse
    {
        $destination = Destination::query()
            ->where('slug', $slug)
            ->with(['packages' => fn ($query) => $query->where('is_active', true)])
            ->first();

        if (! $destination) {
            return $this->error('Destination not found.', 404);
        }

        return $this->success($destination, 'Destination fetched successfully.');
    }
}
