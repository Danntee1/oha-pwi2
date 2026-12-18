<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class QuizCategoryResource extends JsonResource
{
    /**
     * Transformasi model QuizCategory menjadi struktur JSON yang terstandarisasi.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id_category,
            'nama_kategori' => $this->category_name,
            'prefix_marker' => $this->marker_prefix,
            'deskripsi' => $this->description,
            'total_quiz' => $this->whenCounted('quizzes'),
            'dibuat_pada' => $this->created_at?->toIso8601String(),
        ];
    }
}
