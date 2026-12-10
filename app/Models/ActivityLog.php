<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Throwable;

#[Fillable(['user_id', 'actor_name', 'action', 'subject_type', 'subject_id', 'details', 'ip_address'])]
class ActivityLog extends Model
{
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function record(
        string $action,
        ?string $details = null,
        ?User $user = null,
        ?string $subjectType = null,
        ?int $subjectId = null,
        ?string $ip = null
    ): void {
        try {
            self::create([
                'user_id' => $user?->id,
                'actor_name' => $user?->name ?? 'Guest / System',
                'action' => $action,
                'subject_type' => $subjectType,
                'subject_id' => $subjectId,
                'details' => $details,
                'ip_address' => $ip,
            ]);
        } catch (Throwable) {
            // Silently ignore if database tables are not yet migrated
        }
    }
}
