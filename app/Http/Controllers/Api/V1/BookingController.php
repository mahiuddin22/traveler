<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Package;
use App\Models\Promo;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        $query = Booking::query()
            ->with(['package.destination', 'user:id,name,username,email'])
            ->latest();

        if ($request->user() && ! $request->user()->isAdmin()) {
            $query->where('user_id', $request->user()->id);
        } elseif ($request->filled('user_id')) {
            $query->where('user_id', $request->integer('user_id'));
        }

        return $this->success($query->paginate(20), 'Bookings fetched successfully.');
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'package_id' => ['required', 'integer', 'exists:packages,id'],
            'traveler_name' => ['required', 'string', 'max:120'],
            'traveler_email' => ['nullable', 'email', 'max:150'],
            'traveler_phone' => ['nullable', 'string', 'max:30'],
            'travel_date' => ['required', 'date', 'after_or_equal:today'],
            'travelers_count' => ['required', 'integer', 'min:1', 'max:50'],
            'promo_code' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $package = Package::query()->where('is_active', true)->find($validated['package_id']);

        if (! $package) {
            return $this->error('Selected package is unavailable.', 404);
        }

        $userId = $validated['user_id'] ?? $request->user()?->id;
        $travelersCount = (int) $validated['travelers_count'];
        $pricePerPerson = (float) $package->price_per_person;
        $subtotal = round($pricePerPerson * $travelersCount, 2);

        $promoCode = null;
        $discountAmount = 0.0;

        if (! empty($validated['promo_code'])) {
            $normalizedCode = strtoupper(trim($validated['promo_code']));
            $promo = Promo::query()->where('code', $normalizedCode)->first();

            if (! $promo || ! $promo->isValidFor($userId, $package->id)) {
                return $this->error('Invalid or ineligible promo code.', 422);
            }

            $promoCode = $promo->code;
            $discountAmount = $promo->calculateDiscount($subtotal);
        }

        $finalTotal = Booking::computeFinalTotal($pricePerPerson, $travelersCount, $discountAmount);

        $booking = Booking::create([
            'user_id' => $userId,
            'package_id' => $package->id,
            'traveler_name' => $validated['traveler_name'],
            'traveler_email' => $validated['traveler_email'] ?? null,
            'traveler_phone' => $validated['traveler_phone'] ?? null,
            'travel_date' => $validated['travel_date'],
            'travelers_count' => $travelersCount,
            'price_per_person' => $pricePerPerson,
            'promo_code' => $promoCode,
            'discount_amount' => $discountAmount,
            'final_total' => $finalTotal,
            'status' => 'pending',
            'notes' => $validated['notes'] ?? null,
        ]);

        $booking->load(['package.destination', 'user:id,name,username,email']);

        return $this->success($booking, 'Booking created successfully.', 201);
    }
}
