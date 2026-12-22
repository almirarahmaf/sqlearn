<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['name', 'description', 'image_path'])]
class Badge extends Model
{
    public function level(): HasOne
    {
        return $this->hasOne(Level::class);
    }
}
