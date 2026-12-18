<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LeaderboardResource extends JsonResource
{
    /**
     * Transformasi model Leaderboard beserta relasi Player menjadi JSON terstandarisasi.
     */
    public function toArray(Request $request): array
    {
        $accuracy = $this->total_questions > 0
            ? round(($this->correct_answers / $this->total_questions) * 100, 1)
            : 0;
        $minutes = intdiv((int) $this->play_duration_seconds, 60);
        $seconds = (int) $this->play_duration_seconds % 60;

        return [
            'id' => $this->id_leaderboard,
            'skor' => $this->score,
            'skor_format' => number_format($this->score, 0, ',', '.') . ' pts',
            'jawaban_benar' => $this->correct_answers,
            'total_soal' => $this->total_questions,
            'akurasi_persen' => $accuracy,
            'durasi_detik' => $this->play_duration_seconds,
            'durasi_format' => sprintf('%02d:%02d', $minutes, $seconds),
            'mode_permainan' => $this->game_mode,
            'waktu_main' => $this->played_at?->format('Y-m-d H:i:s'),
            'player' => [
                'id' => $this->player?->id_player,
                'nama' => $this->player?->player_name,
                'username' => $this->player?->username,
                'badge' => $this->player?->avatar_badge,
            ],
        ];
    }
}
