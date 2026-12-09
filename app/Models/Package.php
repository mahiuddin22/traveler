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
}
