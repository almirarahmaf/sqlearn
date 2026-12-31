<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relasi ke profile
    public function profile(): HasOne
    {
        return $this->hasOne(Profile::class);
    }

    // Relasi ke course pembelajaran
    public function courses(): HasMany
    {
        return $this->hasMany(Course::class);
    }

    // Relasi ke sandbox siswa
    public function studentSandbox(): HasOne
    {
        return $this->hasOne(StudentSandbox::class);
    }

    // Relasi ke progres level siswa
    public function levelProgress(): HasMany
    {
        return $this->hasMany(StudentLevelProgress::class);
    }

    // Relasi ke jawaban tantangan siswa
    public function challengeAnswers(): HasMany
    {
        return $this->hasMany(StudentChallengeAnswer::class);
    }

    // Relasi ke pengerjaan evaluasi siswa
    public function evaluationAttempts(): HasMany
    {
        return $this->hasMany(EvaluationAttempt::class);
    }

    // Relasi ke progres misi setiap siswa
    public function missionProgress(): HasMany
    {
        return $this->hasMany(StudentMissionProgress::class);
    }
}
