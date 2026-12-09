<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'code',
    'discount_type',
    'discount_value',
    'target_user_id',
    'package_id',
    'expires_at',
    'is_active',
])]
class Promo extends Model
{
    use HasFactory;

    public const TYPE_PERCENT = 'percent';
    public const TYPE_FIXED_BDT = 'fixed_bdt';

    protected function casts(): array
    {
        return [
            'discount_value' => 'decimal:2',
            'expires_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    protected function code(): Attribute
    {
        return Attribute::make(
            set: fn (string $value) => strtoupper(trim($value)),
        );
    }

    public function targetUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'target_user_id');
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function isValidFor(?int $userId = null, ?int $packageId = null): bool
    {
        if (! $this->is_active) {
            return false;
        }

        if ($this->expires_at !== null && $this->expires_at->isPast()) {
            return false;
        }

        if ($this->target_user_id !== null && $this->target_user_id !== $userId) {
            return false;
        }

        if ($this->package_id !== null && $this->package_id !== $packageId) {
            return false;
        }

        return true;
    }

    public function calculateDiscount(float $subtotal): float
    {
        if ($subtotal <= 0) {
            return 0.0;
        }

        $value = (float) $this->discount_value;

        if ($this->discount_type === self::TYPE_PERCENT) {
            $percent = max(0.0, min(100.0, $value));
            return round($subtotal * ($percent / 100), 2);
        }

        if ($this->discount_type === self::TYPE_FIXED_BDT) {
            return round(min($subtotal, max(0.0, $value)), 2);
        }

        return 0.0;
    }
}
