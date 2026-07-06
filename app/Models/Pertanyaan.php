<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['assignment_id', 'question_text', 'options', 'correct_answer'])]
class Pertanyaan extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'pertanyaan';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'options' => 'array',
        ];
    }

    /**
     * Get the assignment (Tugas) that owns this question.
     *
     * @return BelongsTo<Tugas, $this>
     */
    public function assignment(): BelongsTo
    {
        return $this->belongsTo(Tugas::class, 'assignment_id');
    }
}
