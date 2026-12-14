<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Package;
use App\Models\Promo;
use App\Models\TourEvent;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        if (! $request->user()) {
            return $this->error('Authentication required.', 401);
        }

        $query = Booking::query()
            ->with(['package.destination', 'user:id,name,username,email'])
            ->latest();

        if (! $request->user()->isAdmin()) {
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
            'tour_event_id' => ['required', 'integer', 'exists:tour_events,id'],
            'traveler_name' => ['required', 'string', 'max:120'],
            'traveler_email' => ['nullable', 'email', 'max:150'],
            'traveler_phone' => ['nullable', 'string', 'max:30'],
            'travel_date' => ['required', 'date', 'after_or_equal:today'],
            'travelers_count' => ['required', 'integer', 'min:1', 'max:50'],
            'promo_code' => ['nullable', 'string', 'max:50'],
            'payment_method' => ['nullable', 'in:sslcommerz,bkash,cash'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'agreed_terms' => ['accepted'],
        ]);

        $paymentMethod = $validated['payment_method'] ?? 'cash';

        $package = Package::query()->where('is_active', true)->find($validated['package_id']);

        if (! $package) {
            return $this->error('Selected package is unavailable.', 404);
        }

        $userId = $validated['user_id'] ?? $request->user()?->id;
        $travelersCount = (int) $validated['travelers_count'];
        $pricePerPerson = (float) $package->price_per_person;

        $result = DB::transaction(function () use ($package, $validated, $userId, $travelersCount, $pricePerPerson, $paymentMethod) {
            $tourEvent = TourEvent::query()
                ->where('is_active', true)
                ->where('package_id', $package->id)
                ->lockForUpdate()
                ->find($validated['tour_event_id']);
            if (! $tourEvent || in_array($tourEvent->status, ['cancelled', 'completed'], true)) {
                return ['error' => 'Booking is only available for an active upcoming Tour Event.', 'status' => 422];
            }

            $bookedSeats = (int) $tourEvent->bookings()->where('status', '!=', 'cancelled')->sum('travelers_count');
            if (($bookedSeats + $travelersCount) > (int) $tourEvent->total_seats) {
                $remaining = max(0, (int) $tourEvent->total_seats - $bookedSeats);
                return ['error' => "Only {$remaining} seat(s) left for this event.", 'status' => 422];
            }
            if ((float) $tourEvent->price_per_person > 0) {
                $pricePerPerson = (float) $tourEvent->price_per_person;
            }

            $subtotal = round($pricePerPerson * $travelersCount, 2);

            $promoCode = null;
            $discountAmount = 0.0;

            if (! empty($validated['promo_code'])) {
                $normalizedCode = strtoupper(trim($validated['promo_code']));
                $promo = Promo::query()->where('code', $normalizedCode)->first();

                if (! $promo || ! $promo->isValidFor($userId, $package->id)) {
                    return ['error' => 'Invalid or ineligible promo code.', 'status' => 422];
                }

                $promoCode = $promo->code;
                $discountAmount = $promo->calculateDiscount($subtotal);
            }

            $finalTotal = Booking::computeFinalTotal($pricePerPerson, $travelersCount, $discountAmount);

            $booking = Booking::create([
                'user_id' => $userId,
                'package_id' => $package->id,
                'tour_event_id' => $tourEvent->id,
                'traveler_name' => $validated['traveler_name'],
                'traveler_email' => $validated['traveler_email'] ?? null,
                'traveler_phone' => $validated['traveler_phone'] ?? null,
                'travel_date' => $validated['travel_date'],
                'travelers_count' => $travelersCount,
                'price_per_person' => $pricePerPerson,
                'promo_code' => $promoCode,
                'discount_amount' => $discountAmount,
                'final_total' => $finalTotal,
                'payment_method' => $paymentMethod,
                'payment_status' => in_array($paymentMethod, ['sslcommerz', 'bkash'], true) ? 'pending_gateway' : 'unpaid',
                'status' => 'pending',
                'notes' => $validated['notes'] ?? null,
            ]);

            return ['booking' => $booking];
        });

        if (isset($result['error'])) {
            return $this->error($result['error'], $result['status']);
        }

        $booking = $result['booking'];

        $booking->load(['package.destination', 'user:id,name,username,email']);

        $payload = $booking->toArray();
        $payload['payment_url'] = match ($paymentMethod) {
            'sslcommerz' => route('sslcommerz.checkout', ['type' => 'booking', 'id' => $booking->id]),
            'bkash' => route('bkash.checkout', ['type' => 'booking', 'id' => $booking->id]),
            default => null,
        };

        return $this->success($payload, 'Booking created successfully.', 201);
    }
}
