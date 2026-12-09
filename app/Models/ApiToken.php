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

    public static function issueFor(User $user, string $name = 'api', ?int $ttlDays = 30): string
    {
        $plainTextToken = Str::random(64);

        self::create([
            'user_id' => $user->id,
            'name' => $name,
            'token_hash' => hash('sha256', $plainTextToken),
            'expires_at' => $ttlDays ? now()->addDays($ttlDays) : null,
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

        if ($token->expires_at !== null && $token->expires_at->isPast()) {
            return null;
        }

        return $token;
    }
}
