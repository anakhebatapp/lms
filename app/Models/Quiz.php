<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quiz extends Model
{
    use HasFactory;

    protected $fillable = [
        'kelas_id',
        'chapter_id',
        'title',
        'description',
        'passing_score',
        'time_limit',
        'is_final_exam',
        'is_pretest',
        'is_posttest',
        'randomize_questions',
        'randomize_answers',
        'max_attempts',
        'show_score',
        'grading_method',
    ];

    protected $casts = [
        'is_final_exam' => 'boolean',
        'is_pretest' => 'boolean',
        'is_posttest' => 'boolean',
    ];

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class);
    }

    public function chapter(): BelongsTo
    {
        return $this->belongsTo(Chapter::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class)->orderBy('order');
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }
}
