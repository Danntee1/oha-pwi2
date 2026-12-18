<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuizCategory extends Model
{
    protected $table = 'quiz_categories';
    protected $primaryKey = 'id_category';

    protected $fillable = [
        'category_name',
        'marker_prefix',
        'description',
    ];

    /**
     * Relasi One-to-Many: Satu kategori memiliki banyak soal quiz.
     */
    public function quizzes(): HasMany
    {
        return $this->hasMany(Quiz::class, 'id_category', 'id_category');
    }
}
