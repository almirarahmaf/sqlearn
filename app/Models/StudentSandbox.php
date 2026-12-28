<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id',
    'database_name',
    'last_reset_at',
])]
class StudentSandbox extends Model
{
    protected function casts(): array
    {
        return [
            'last_reset_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function buku(): HasMany
    {
        return $this->hasMany(SandboxBuku::class);
    }

    public function pengunjung(): HasMany
    {
        return $this->hasMany(SandboxPengunjung::class);
    }
}