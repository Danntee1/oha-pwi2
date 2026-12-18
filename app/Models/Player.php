<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Player extends Model
{
    protected $table = 'players';
    protected $primaryKey = 'id_player';

    protected $fillable = [
        'player_name',
        'username',
        'avatar_badge',
    ];

    /**
     * Relasi One-to-Many: Satu player dapat memiliki banyak riwayat skor leaderboard.
     */
    public function leaderboards(): HasMany
    {
        return $this->hasMany(Leaderboard::class, 'id_player', 'id_player');
    }
}
