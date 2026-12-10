<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'name',
    'email',
    'phone',
    'destination_interest',
    'travel_date',
    'group_size',
    'budget_range',
    'subject',
    'message',
    'status',
])]
class ContactInquiry extends Model
{
    protected function casts(): array
    {
        return [
            'travel_date' => 'date',
            'group_size' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
