<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['assignment_id', 'user_id', 'file_path', 'submitted_at', 'score', 'feedback'])]
class Pengumpulan extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'pengumpulan';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'submitted_at' => 'datetime',
        ];
    }

    /**
     * Get the assignment (Tugas) for this submission.
     *
     * @return BelongsTo<Tugas, $this>
     */
    public function assignment(): BelongsTo
    {
        return $this->belongsTo(Tugas::class, 'assignment_id');
    }

    /**
     * Get the user (student) who made the submission.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the answers submitted for this quiz submission.
     *
     * @return HasMany<PengumpulanJawaban, $this>
     */
    public function submissionAnswers(): HasMany
    {
        return $this->hasMany(PengumpulanJawaban::class, 'submission_id');
    }
}
