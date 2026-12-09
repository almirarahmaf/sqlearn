<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['user_id', 'avatar_id', 'school_name', 'profile_completed_at'])]
class Profile extends Model
{
    // Relasi dengan User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi dengan Avatar
    public function avatar(): BelongsTo
    {
        return $this->belongsTo(Avatar::class);
    }

    protected function casts(): array
    {
        return [
            'profile_completed_at' => 'datetime',
        ];
    }
}