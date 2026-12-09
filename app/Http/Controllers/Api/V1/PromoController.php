<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Package;
use App\Models\Promo;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PromoController extends Controller
{
    use ApiResponse;

    public function validateCode(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50'],
            'package_id' => ['required', 'integer', 'exists:packages,id'],
            'travelers_count' => ['nullable', 'integer', 'min:1', 'max:50'],
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
        ]);

        $code = strtoupper(trim($validated['code']));
        $package = Package::query()->findOrFail($validated['package_id']);
        $travelersCount = (int) ($validated['travelers_count'] ?? 1);
        $pricePerPerson = (float) $package->price_per_person;
        $subtotal = round($pricePerPerson * $travelersCount, 2);

        $promo = Promo::query()->where('code', $code)->first();

        if (! $promo) {
            return $this->error('Promo code not found.', 404, [
                'valid' => false,
                'discount_amount' => 0.0,
                'final_total' => $subtotal,
            ]);
        }

        $userId = $request->user()?->id ?? ($validated['user_id'] ?? null);

        if (! $promo->isValidFor($userId, $package->id)) {
            return $this->error('Promo code is expired, inactive, or not eligible for this booking.', 422, [
                'valid' => false,
                'discount_amount' => 0.0,
                'final_total' => $subtotal,
            ]);
        }

        $discountAmount = $promo->calculateDiscount($subtotal);
        $finalTotal = Booking::computeFinalTotal($pricePerPerson, $travelersCount, $discountAmount);

        return $this->success([
            'valid' => true,
            'promo_code' => $promo->code,
            'discount_type' => $promo->discount_type,
            'discount_value' => (float) $promo->discount_value,
            'subtotal' => $subtotal,
            'discount_amount' => $discountAmount,
            'final_total' => $finalTotal,
        ], 'Promo code applied successfully.');
    }
}
