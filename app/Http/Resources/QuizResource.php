<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class QuizResource extends JsonResource
{
    /**
     * Transformasi model Quiz menjadi struktur JSON yang rapi untuk Unity & Postman.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id_quiz,
            'kode_marker' => $this->marker_code,
            'pertanyaan' => $this->question,
            'pilihan' => [
                'A' => $this->option_a,
                'B' => $this->option_b,
                'C' => $this->option_c,
                'D' => $this->option_d,
            ],
            'jawaban_benar' => $this->correct_answer,
            'poin' => $this->points,
            'label_poin' => '+' . $this->points . ' Poin',
            'pembahasan' => $this->explanation,
            'status_aktif' => $this->is_active ? 'Aktif' : 'Nonaktif',
            'is_active' => (bool) $this->is_active,
            'kategori' => [
                'id' => $this->category?->id_category,
                'nama' => $this->category?->category_name,
                'prefix_marker' => $this->category?->marker_prefix,
            ],
        ];
    }
}
