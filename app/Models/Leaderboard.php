<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Leaderboard extends Model
{
    protected $table = 'leaderboards';
    protected $primaryKey = 'id_leaderboard';

    protected $fillable = [
        'id_player',
        'score',
        'correct_answers',
        'total_questions',
        'play_duration_seconds',
        'game_mode',
        'played_at',
    ];

    protected function casts(): array
    {
        return [
            'score' => 'integer',
            'correct_answers' => 'integer',
            'total_questions' => 'integer',
            'play_duration_seconds' => 'integer',
            'played_at' => 'datetime',
        ];
    }

    /**
     * Relasi Many-to-One: Setiap entri skor leaderboard dimiliki oleh satu player.
     */
    public function player(): BelongsTo
    {
        return $this->belongsTo(Player::class, 'id_player', 'id_player');
    }
}
