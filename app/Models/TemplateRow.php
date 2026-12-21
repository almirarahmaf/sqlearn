<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'template_table_id',
    'row_data',
    'order',
])]
class TemplateRow extends Model
{
    protected function casts(): array
    {
        return [
            'row_data' => 'array',
            'order' => 'integer',
        ];
    }

    public function templateTable(): BelongsTo
    {
        return $this->belongsTo(TemplateTable::class);
    }
}