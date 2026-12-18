<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Quiz extends Model
{
    protected $table = 'quizzes';
    protected $primaryKey = 'id_quiz';

    protected $fillable = [
        'id_category',
        'marker_code',
        'question',
        'option_a',
        'option_b',
        'option_c',
        'option_d',
        'correct_answer',
        'points',
        'explanation',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'points' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Relasi Many-to-One: Setiap soal quiz dimiliki oleh satu kategori quiz.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(QuizCategory::class, 'id_category', 'id_category');
    }
}
