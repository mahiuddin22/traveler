<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'title',
    'description',
    'type',
    'url',
    'file_name',
    'mime_type',
    'file_size',
    'show_on_frontend',
    'uploaded_by',
])]
class MediaItem extends Model
{
    protected function casts(): array
    {
        return [
            'file_size' => 'integer',
            'show_on_frontend' => 'boolean',
        ];
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
