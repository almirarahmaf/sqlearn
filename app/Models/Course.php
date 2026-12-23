<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id',
    'title',
    'description',
    'thumbnail',
    'status',
])]
class Course extends Model
{
    // Relasi ke user
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke level
    public function levels(): HasMany
    {
        return $this->hasMany(Level::class)->orderBy('order');
    }

    // Relasi ke evaluasi
    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class);
    }
}