<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'student_level_progress_id',
    'challenge_id',
    'type',
    'amount',
    'description',
])]
class StudentXpTransaction extends Model
{
    protected function casts(): array
    {
        return [
            'amount' => 'integer',
        ];
    }

    public function levelProgress(): BelongsTo
    {
        return $this->belongsTo(StudentLevelProgress::class, 'student_level_progress_id');
    }

    public function challenge(): BelongsTo
    {
        return $this->belongsTo(Challenge::class);
    }
}