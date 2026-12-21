<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'user_id',
    'challenge_id',
    'submitted_answer',
    'is_correct',
    'xp_earned',
    'time_taken_seconds',
    'feedback',
    'submitted_at',
])]
class StudentChallengeAnswer extends Model
{
    protected function casts(): array
    {
        return [
            'submitted_answer' => 'array',
            'is_correct' => 'boolean',
            'xp_earned' => 'integer',
            'time_taken_seconds' => 'integer',
            'submitted_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function challenge(): BelongsTo
    {
        return $this->belongsTo(Challenge::class);
    }
}