<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'course_id',
    'badge_id',
    'title',
    'description',
    'learning_objective',
    'order',
])]
class Level extends Model
{
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function missions(): HasMany
    {
        return $this->hasMany(Mission::class)->orderBy('order');
    }

    public function studentProgress(): HasMany
    {
        return $this->hasMany(StudentLevelProgress::class);
    }

    public function badge(): BelongsTo
    {
        return $this->belongsTo(Badge::class);
    }
}