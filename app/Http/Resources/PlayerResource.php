<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PlayerResource extends JsonResource
{
    /**
     * Transformasi model Player menjadi struktur JSON yang terstandarisasi.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id_player,
            'nama_player' => $this->player_name,
            'username' => $this->username,
            'badge' => $this->avatar_badge,
            'skor_tertinggi' => $this->whenNotNull($this->best_score ?? null),
            'total_bermain' => $this->whenCounted('leaderboards'),
            'terdaftar_pada' => $this->created_at?->toIso8601String(),
        ];
    }
}
