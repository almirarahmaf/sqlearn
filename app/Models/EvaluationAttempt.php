<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'evaluation_id',
    'user_id',
    'score',
    'started_at',
    'submitted_at',
])]
class EvaluationAttempt extends Model
{
    // Relasi ke Evaluation
    public function evaluation(): BelongsTo
    {
        return $this->belongsTo(Evaluation::class);
    }

    // Relasi ke User (siswa)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke jawaban siswa
    public function answers(): HasMany
    {
        return $this->hasMany(EvaluationAnswer::class);
    }
}