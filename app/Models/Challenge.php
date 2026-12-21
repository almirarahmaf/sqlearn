<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Challenge extends Model
{
    protected $fillable = [
        'mission_id',
        'title',
        'instruction',
        'question',
        'question_type',
        'options',
        'correct_answer',
        'explanation',
        'xp_reward',
        'hint_content',
        'order',
    ];

    protected function casts(): array
    {
        return [
            'options' => 'array',
            'correct_answer' => 'array',
            'xp_reward' => 'integer',
            'order' => 'integer',
        ];
    }

    public function mission(): BelongsTo
    {
        return $this->belongsTo(Mission::class);
    }

    public function studentAnswers(): HasMany
    {
        return $this->hasMany(StudentChallengeAnswer::class);
    }
}