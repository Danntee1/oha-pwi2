<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameSetting extends Model
{
    protected $table = 'game_settings';

    protected $fillable = [
        'app_title',
        'app_subtitle',
        'apk_version',
        'apk_file_size',
        'apk_download_url',
        'apk_local_path',
        'unity_min_android',
        'release_notes',
    ];

    /**
     * Mengambil konfigurasi aplikasi aktif (atau instance default jika belum ada di DB).
     */
    public static function current(): self
    {
        return static::query()->first() ?? new static([
            'app_title' => 'Health Adventure',
            'app_subtitle' => 'AR-Based Boardgame',
            'apk_version' => 'v1.0.0',
            'apk_file_size' => '48.5 MB',
            'apk_download_url' => null,
            'apk_local_path' => null,
            'unity_min_android' => 'Android 8.0+ (ARCore Supported)',
            'release_notes' => 'Rilis awal Health Adventure AR Boardgame dengan pemindaian marker AR, dadu interaktif, Quiz Q&A kesehatan, dan sinkronisasi Leaderboard online.',
        ]);
    }
}
