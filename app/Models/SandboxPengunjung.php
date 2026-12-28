<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'student_sandbox_id',
    'id_pengunjung',
    'nama',
    'kelas',
    'keperluan',
    'tanggal_kunjungan',
])]
class SandboxPengunjung extends Model
{
    protected $table = 'sandbox_pengunjung';
    protected function casts(): array
    {
        return [
            'tanggal_kunjungan' => 'date',
        ];
    }

    public function studentSandbox(): BelongsTo
    {
        return $this->belongsTo(StudentSandbox::class);
    }
}
