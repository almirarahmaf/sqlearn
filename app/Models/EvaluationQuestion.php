<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'evaluation_id',
    'question',
    'option_a',
    'option_b',
    'option_c',
    'option_d',
    'option_e',
    'correct_answer',
    'position',
])]
class EvaluationQuestion extends Model
{
    // Relasi ke Evaluation
    public function evaluation(): BelongsTo
    {
        return $this->belongsTo(Evaluation::class);
    }
}