<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Promo;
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
            ->with(['package:id,destination_id,title,slug', 'package.destination:id,name'])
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

        return $this->success([
            'overview' => [
                'total_trips' => $bookings->count(),
                'active_bookings' => $activeBookings,
                'available_promos_count' => $promos->count(),
            ],
            'promos' => $promos,
            'bookings' => $bookings,
        ], 'Dashboard data fetched successfully.');
    }
}
