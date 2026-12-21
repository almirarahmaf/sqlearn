<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'database_template_id',
    'table_name',
])]
class TemplateTable extends Model
{
    public function databaseTemplate(): BelongsTo
    {
        return $this->belongsTo(DatabaseTemplate::class);
    }

    public function rows(): HasMany
    {
        return $this->hasMany(TemplateRow::class)->orderBy('order');
    }
}