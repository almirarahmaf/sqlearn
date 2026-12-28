<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'student_sandbox_id',
    'id_buku',
    'judul',
    'penulis',
    'kategori',
    'jumlah',
    'tahun_terbit',
])]
class SandboxBuku extends Model
{
    protected $table = 'sandbox_buku';

    public function studentSandbox(): BelongsTo
    {
        return $this->belongsTo(StudentSandbox::class);
    }
}
