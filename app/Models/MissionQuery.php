<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MissionQuery extends Model
{
    protected $fillable = [
        'mission_id',
        'title',
        'description',
        'query_content',
        'is_editable',
        'order',
    ];

    protected function casts(): array
    {
        return [
            'is_editable' => 'boolean',
            'order' => 'integer',
        ];
    }

    public function mission(): BelongsTo
    {
        return $this->belongsTo(Mission::class);
    }
}