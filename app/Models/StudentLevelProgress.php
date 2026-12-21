<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id',
    'level_id',
    'status',
    'total_xp',
    'hints_used',
    'started_at',
    'completed_at',
])]
class StudentLevelProgress extends Model
{
    protected function casts(): array
    {
        return [
            'total_xp' => 'integer',
            'hints_used' => 'integer',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function level(): BelongsTo
    {
        return $this->belongsTo(Level::class);
    }

    public function xpTransactions(): HasMany
    {
        return $this->hasMany(StudentXpTransaction::class);
    }
}