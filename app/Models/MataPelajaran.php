<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['subject_name', 'deskripsi', 'user_id', 'class_id'])]
class MataPelajaran extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'mata_pelajarans';

    /**
     * Get the class (Kelas) this mata pelajaran is assigned to.
     */
    public function kelas(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'class_id');
    }

    /**
     * Get the teacher (Guru) that handles this mata pelajaran.
     */
    public function teacher(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the users associated with the mata pelajaran (students/teachers enrolled).
     *
     * @return BelongsToMany<User, $this>
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'mata_pelajaran_user', 'subject_id', 'user_id')
                    ->withPivot('is_approved')
                    ->withTimestamps();
    }

    /**
     * Get the materials (materi) for this mata pelajaran.
     *
     * @return HasMany<Materi, $this>
     */
    public function materi(): HasMany
    {
        return $this->hasMany(Materi::class, 'subject_id');
    }

    /**
     * Get the assignments (tugas) for this mata pelajaran.
     *
     * @return HasMany<Tugas, $this>
     */
    public function tugas(): HasMany
    {
        return $this->hasMany(Tugas::class, 'subject_id');
    }
}
