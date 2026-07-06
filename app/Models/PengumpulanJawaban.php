<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['submission_id', 'question_id', 'selected_answer'])]
class PengumpulanJawaban extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'pengumpulan_jawaban';

    /**
     * Get the submission (Pengumpulan) that owns this answer.
     *
     * @return BelongsTo<Pengumpulan, $this>
     */
    public function submission(): BelongsTo
    {
        return $this->belongsTo(Pengumpulan::class, 'submission_id');
    }

    /**
     * Get the question (Pertanyaan) this answer belongs to.
     *
     * @return BelongsTo<Pertanyaan, $this>
     */
    public function question(): BelongsTo
    {
        return $this->belongsTo(Pertanyaan::class, 'question_id');
    }
}
