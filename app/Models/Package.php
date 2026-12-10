<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'destination_id',
    'title',
    'slug',
    'duration_days',
    'price_per_person',
    'max_travelers',
    'short_description',
    'full_description',
    'location',
    'itinerary',
    'inclusions',
    'exclusions',
    'gallery',
    'image_url',
    'is_active',
])]
class Package extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'duration_days' => 'integer',
            'price_per_person' => 'decimal:2',
            'max_travelers' => 'integer',
            'itinerary' => 'array',
            'inclusions' => 'array',
            'exclusions' => 'array',
            'gallery' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function promos(): HasMany
    {
        return $this->hasMany(Promo::class);
    }

    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    public function limitedOffers(): HasMany
    {
        return $this->hasMany(LimitedOffer::class);
    }

    public function tourEvents(): HasMany
    {
        return $this->hasMany(TourEvent::class);
    }
}
