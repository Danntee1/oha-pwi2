<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\GameSetting;
use App\Models\Leaderboard;
use App\Models\Player;
use App\Models\Quiz;
use App\Models\QuizCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PublicWebController extends Controller
{
    /**
     * Halaman Landing Page utama Health Adventure AR Boardgame.
     */
    public function landing(): View
    {
        $setting = GameSetting::current();

        $topPlayers = $this->buildPerPlayerLeaderboard()->take(3)->values();

        $stats = [
            'total_quizzes' => Quiz::where('is_active', true)->count(),
            'total_categories' => QuizCategory::count(),
            'total_players' => Player::count(),
            'total_matches' => Leaderboard::count(),
        ];

        $teamMembers = [
            'Anindya',
            'Dhia',
            'Maria',
            'Jessila',
            'Rahay',
            'Zidane',
        ];

        return view('web.landing', compact('setting', 'topPlayers', 'stats', 'teamMembers'));
    }

    /**
     * Halaman Leaderboard per player.
     */
    public function leaderboard(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $playersRank = $this->buildPerPlayerLeaderboard($search);
        $recentMatches = Leaderboard::with('player')
            ->orderByDesc('played_at')
            ->limit(8)
            ->get();

        return view('web.leaderboard', compact('playersRank', 'recentMatches', 'search'));
    }

    /**
     * Halaman Link Download APK Board Game Unity.
     */
    public function download(): View
    {
        $setting = GameSetting::current();
        $hasLocalApk = $setting->apk_local_path
            && Storage::disk('public')->exists($setting->apk_local_path);
        $hasDownloadSource = $hasLocalApk || !empty($setting->apk_download_url);

        return view('web.download', compact('setting', 'hasLocalApk', 'hasDownloadSource'));
    }

    /**
     * Proses unduh file APK atau redirect ke URL download APK eksternal.
     */
    public function downloadApk(): StreamedResponse|RedirectResponse
    {
        $setting = GameSetting::current();

        if ($setting->apk_local_path && Storage::disk('public')->exists($setting->apk_local_path)) {
            $filename = 'HealthAdventure-' . ($setting->apk_version ?: 'v1.0.0') . '.apk';
            return Storage::disk('public')->download($setting->apk_local_path, $filename);
        }

        if (!empty($setting->apk_download_url)) {
            return redirect()->away($setting->apk_download_url);
        }

        return redirect()
            ->route('download')
            ->with('info', 'Link atau file APK belum diunggah di Admin Panel. Silakan tambahkan URL/file APK melalui menu Admin Panel -> Data API.');
    }

    /**
     * Halaman Guide cara bermain board game AR Health Adventure.
     */
    public function guide(): View
    {
        $categories = QuizCategory::withCount(['quizzes' => function ($query) {
            $query->where('is_active', true);
        }])->orderBy('id_category')->get();

        return view('web.guide', compact('categories'));
    }

    /**
     * Menyusun ranking leaderboard unik per player berdasarkan skor terbaik.
     */
    private function buildPerPlayerLeaderboard(string $search = '')
    {
        $players = Player::with(['leaderboards' => function ($query) {
            $query->orderByDesc('score')
                ->orderBy('play_duration_seconds')
                ->orderByDesc('played_at');
        }])
            ->when($search !== '', function ($query) use ($search) {
                $term = '%' . $search . '%';
                $query->where(function ($q) use ($term) {
                    $q->where('player_name', 'like', $term)
                        ->orWhere('username', 'like', $term);
                });
            })
            ->get();

        return $players
            ->map(function (Player $player) {
                $bestEntry = $player->leaderboards->first();
                $totalMatches = $player->leaderboards->count();
                $avgScore = $totalMatches > 0
                    ? (int) round($player->leaderboards->avg('score'))
                    : 0;

                $accuracy = ($bestEntry && $bestEntry->total_questions > 0)
                    ? round(($bestEntry->correct_answers / $bestEntry->total_questions) * 100, 1)
                    : 0;

                $durationSec = $bestEntry?->play_duration_seconds ?? 0;

                return (object) [
                    'id_player' => $player->id_player,
                    'player_name' => $player->player_name,
                    'username' => $player->username,
                    'avatar_badge' => $player->avatar_badge,
                    'best_score' => $bestEntry?->score ?? 0,
                    'avg_score' => $avgScore,
                    'total_matches' => $totalMatches,
                    'correct_answers' => $bestEntry?->correct_answers ?? 0,
                    'total_questions' => $bestEntry?->total_questions ?? 0,
                    'accuracy' => $accuracy,
                    'duration_seconds' => $durationSec,
                    'duration_formatted' => sprintf('%02d:%02d', intdiv($durationSec, 60), $durationSec % 60),
                    'last_played_at' => $bestEntry?->played_at,
                ];
            })
            ->sort(function ($a, $b) {
                if ($a->best_score !== $b->best_score) {
                    return $b->best_score <=> $a->best_score;
                }
                return $a->duration_seconds <=> $b->duration_seconds;
            })
            ->values();
    }
}
