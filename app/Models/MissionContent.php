<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'mission_id',
    'title',
    'content',
    'video_url',
    'order',
])]
class MissionContent extends Model
{
    public function mission(): BelongsTo
    {
        return $this->belongsTo(Mission::class);
    }
}