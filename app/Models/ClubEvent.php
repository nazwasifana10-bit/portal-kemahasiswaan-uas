<?php

namespace App\Models;

use Database\Factories\ClubEventFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'club_id',
    'title',
    'slug',
    'description',
    'location',
    'starts_at',
    'ends_at',
    'is_published',
])]
class ClubEvent extends Model
{
    /** @use HasFactory<ClubEventFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'is_published' => 'boolean',
        ];
    }

    public function club(): BelongsTo
    {
        return $this->belongsTo(Club::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
