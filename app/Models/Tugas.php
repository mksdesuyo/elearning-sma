<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['subject_id', 'title', 'description', 'type', 'due_date', 'user_id'])]
class Tugas extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'tugas';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'due_date' => 'datetime',
        ];
    }

    /**
     * Get the mata pelajaran that this task belongs to.
     *
     * @return BelongsTo<MataPelajaran, $this>
     */
    public function mataPelajaran(): BelongsTo
    {
        return $this->belongsTo(MataPelajaran::class, 'subject_id');
    }

    /**
     * Get the guru (teacher) who assigned this task.
     *
     * @return BelongsTo<User, $this>
     */
    public function guru(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the quiz questions for this task.
     *
     * @return HasMany<Pertanyaan, $this>
     */
    public function pertanyaan(): HasMany
    {
        return $this->hasMany(Pertanyaan::class, 'assignment_id');
    }

    /**
     * Get the submissions (pengumpulan) for this task.
     *
     * @return HasMany<Pengumpulan, $this>
     */
    public function pengumpulan(): HasMany
    {
        return $this->hasMany(Pengumpulan::class, 'assignment_id');
    }

    /**
     * Get the students (users) who have submitted this task.
     *
     * @return BelongsToMany<User, $this>
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'pengumpulan', 'assignment_id', 'user_id')
            ->withPivot('id', 'file_path', 'submitted_at', 'score', 'feedback')
            ->withTimestamps();
    }
}
