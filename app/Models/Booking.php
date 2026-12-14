<?php

namespace App\Models;

use App\Mail\BookingConfirmedMail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

#[Fillable([
    'booking_code',
    'user_id',
    'package_id',
    'tour_event_id',
    'traveler_name',
    'traveler_email',
    'traveler_phone',
    'travel_date',
    'travelers_count',
    'price_per_person',
    'promo_code',
    'discount_amount',
    'final_total',
    'payment_method',
    'payment_status',
    'paid_amount',
    'refund_percent',
    'refund_amount',
    'cancelled_at',
    'status',
    'notes',
])]
class Booking extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'travel_date' => 'date',
            'travelers_count' => 'integer',
            'price_per_person' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'final_total' => 'decimal:2',
            'paid_amount' => 'decimal:2',
            'refund_percent' => 'decimal:2',
            'refund_amount' => 'decimal:2',
            'cancelled_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Booking $booking): void {
            if (empty($booking->booking_code)) {
                $booking->booking_code = 'TRV-' . strtoupper(Str::random(6));
            }
        });

        static::saving(function (Booking $booking): void {
            if ($booking->promo_code !== null) {
                $booking->promo_code = strtoupper(trim($booking->promo_code));
            }

            $booking->discount_amount = max(0, (float) ($booking->discount_amount ?? 0));
            $booking->final_total = self::computeFinalTotal(
                (float) $booking->price_per_person,
                (int) $booking->travelers_count,
                (float) $booking->discount_amount,
            );
        });

        static::created(function (Booking $booking): void {
            if ($booking->status === 'confirmed') {
                $booking->sendConfirmationEmail();
            }
        });

        static::updated(function (Booking $booking): void {
            if ($booking->wasChanged('status') && $booking->status === 'confirmed') {
                $booking->sendConfirmationEmail();
            }
        });
    }

    public function sendConfirmationEmail(): void
    {
        $this->loadMissing(['package', 'tourEvent', 'user']);
        $recipient = $this->traveler_email ?: $this->user?->email;

        if (! $recipient || ! filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
            return;
        }

        try {
            Mail::to($recipient)->send(new BookingConfirmedMail($this));
        } catch (\Throwable $e) {
            report($e);
        }
    }

    public static function computeFinalTotal(
        float $pricePerPerson,
        int $travelersCount,
        float $discountAmount = 0.0,
    ): float {
        $subtotal = $pricePerPerson * max(1, $travelersCount);

        return round(max(0.0, $subtotal - max(0.0, $discountAmount)), 2);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function tourEvent(): BelongsTo
    {
        return $this->belongsTo(TourEvent::class);
    }
}
