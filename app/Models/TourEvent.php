<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable([
    'package_id',
    'title',
    'slug',
    'starts_at',
    'ends_at',
    'meeting_point',
    'total_seats',
    'price_per_person',
    'description',
    'cover_image_url',
    'status',
    'is_active',
])]
class TourEvent extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'total_seats' => 'integer',
            'price_per_person' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (TourEvent $event): void {
            if (empty($event->slug)) {
                $event->slug = Str::slug($event->title).'-'.Str::lower(Str::random(5));
            }
        });
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
