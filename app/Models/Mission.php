<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\MissionContent;

class Mission extends Model
{
    protected $fillable = [
        'level_id',
        'type',
        'description',
        'order',
    ];

    public function level(): BelongsTo
    {
        return $this->belongsTo(Level::class);
    }

    public function challenges(): HasMany
    {
        return $this->hasMany(Challenge::class)->orderBy('order');
    }

    public function queries(): HasMany
    {
        return $this->hasMany(MissionQuery::class)->orderBy('order');
    }

    public function contents(): HasMany
    {
        return $this->hasMany(MissionContent::class)->orderBy('order');
    }

    public function studentProgress(): HasMany
    {
        return $this->hasMany(StudentMissionProgress::class);
    }
}