<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable([
    'user_id',
    'name',
    'token_hash',
    'last_used_at',
    'expires_at',
])]
#[Hidden(['token_hash'])]
class ApiToken extends Model
{
    public const IDLE_TIMEOUT_MINUTES = 30;

    protected function casts(): array
    {
        return [
            'last_used_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function idleTimeoutMinutes(): int
    {
        return max(1, (int) config('session.idle_timeout_minutes', self::IDLE_TIMEOUT_MINUTES));
    }

    public static function issueFor(User $user, string $name = 'api', ?int $ttlMinutes = null): string
    {
        $plainTextToken = Str::random(64);
        $minutes = $ttlMinutes ?? self::idleTimeoutMinutes();
        $now = now();

        self::create([
            'user_id' => $user->id,
            'name' => $name,
            'token_hash' => hash('sha256', $plainTextToken),
            'last_used_at' => $now,
            'expires_at' => $minutes > 0 ? $now->copy()->addMinutes($minutes) : null,
        ]);

        return $plainTextToken;
    }

    public static function findValidToken(string $plainTextToken): ?self
    {
        $hash = hash('sha256', $plainTextToken);

        $token = self::query()
            ->with('user')
            ->where('token_hash', $hash)
            ->first();

        if (! $token) {
            return null;
        }

        $idleCutoff = now()->subMinutes(self::idleTimeoutMinutes());
        $isExpired = $token->expires_at !== null && $token->expires_at->isPast();
        $isIdleExpired = $token->last_used_at !== null && $token->last_used_at->lt($idleCutoff);

        if ($isExpired || $isIdleExpired) {
            $token->delete();

            return null;
        }

        return $token;
    }

    public function touchActivity(): void
    {
        $now = now();

        $this->forceFill([
            'last_used_at' => $now,
            'expires_at' => $now->copy()->addMinutes(self::idleTimeoutMinutes()),
        ])->saveQuietly();
    }

    public static function revokePlainTextToken(?string $plainTextToken): void
    {
        if (! is_string($plainTextToken) || $plainTextToken === '') {
            return;
        }

        self::query()->where('token_hash', hash('sha256', $plainTextToken))->delete();
    }
}
