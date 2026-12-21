<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'name',
    'description',
])]
class DatabaseTemplate extends Model
{
    public function tables(): HasMany
    {
        return $this->hasMany(TemplateTable::class);
    }
}