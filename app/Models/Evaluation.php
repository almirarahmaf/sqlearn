<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'course_id',
    'title',
    'description',
    'is_published',
])]
class Evaluation extends Model
{
    // Relasi ke Course
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    // Relasi ke daftar soal
    public function questions(): HasMany
    {
        return $this->hasMany(EvaluationQuestion::class)
                    ->orderBy('position');
    }

    // Relasi ke pengerjaan siswa
    public function attempts(): HasMany
    {
        return $this->hasMany(EvaluationAttempt::class);
    }
}