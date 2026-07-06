<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'email', 'password', 'role_id', 'class_id', 'nis', 'nuptk'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the role associated with the user.
     *
     * @return BelongsTo<Role, $this>
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    /**
     * Get the class associated with the student (user).
     *
     * @return BelongsTo<Kelas, $this>
     */
    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'class_id');
    }

    /**
     * Get the subjects (mata pelajaran) the user is enrolled in or teaching.
     *
     * @return BelongsToMany<MataPelajaran, $this>
     */
    public function mataPelajarans(): BelongsToMany
    {
        return $this->belongsToMany(MataPelajaran::class, 'mata_pelajaran_user', 'user_id', 'subject_id')
                    ->withPivot('is_approved')
                    ->withTimestamps();
    }

    public function taughtMataPelajarans(): HasMany
    {
        return $this->hasMany(MataPelajaran::class, 'user_id');
    }

    /**
     * Get the submissions (pengumpulan) made by the student.
     *
     * @return HasMany<Pengumpulan, $this>
     */
    public function pengumpulan(): HasMany
    {
        return $this->hasMany(Pengumpulan::class, 'user_id');
    }

    /**
     * Get the materials created by the user (as a guru).
     *
     * @return HasMany<Materi, $this>
     */
    public function materiAjar(): HasMany
    {
        return $this->hasMany(Materi::class, 'user_id');
    }

    /**
     * Get the tasks created by the user (as a guru).
     *
     * @return HasMany<Tugas, $this>
     */
    public function tugasAjar(): HasMany
    {
        return $this->hasMany(Tugas::class, 'user_id');
    }

    /**
     * Helper to check if user is Admin.
     */
    public function isAdmin(): bool
    {
        return $this->role && $this->role->role_name === 'Admin';
    }

    /**
     * Helper to check if user is Guru.
     */
    public function isGuru(): bool
    {
        return $this->role && $this->role->role_name === 'Guru';
    }

    /**
     * Helper to check if user is Siswa.
     */
    public function isSiswa(): bool
    {
        return $this->role && $this->role->role_name === 'Siswa';
    }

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
}
