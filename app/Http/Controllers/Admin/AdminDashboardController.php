<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GameSetting;
use App\Models\Leaderboard;
use App\Models\Player;
use App\Models\Quiz;
use App\Models\QuizCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    /**
     * Halaman utama Admin Panel: Data API, Monitoring & Manajemen CRUD.
     */
    public function index(): View
    {
        $stats = [
            'total_quizzes' => Quiz::count(),
            'active_quizzes' => Quiz::where('is_active', true)->count(),
            'total_categories' => QuizCategory::count(),
            'total_players' => Player::count(),
            'total_leaderboards' => Leaderboard::count(),
        ];

        $categories = QuizCategory::withCount('quizzes')
            ->orderBy('id_category')
            ->get();

        $players = Player::withCount('leaderboards')
            ->withMax('leaderboards as best_score', 'score')
            ->orderBy('id_player', 'desc')
            ->get();

        $leaderboards = Leaderboard::with('player')
            ->orderByDesc('score')
            ->orderBy('play_duration_seconds')
            ->get();

        $setting = GameSetting::current();

        return view('admin.dashboard', compact(
            'stats',
            'categories',
            'players',
            'leaderboards',
            'setting'
        ));
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_name' => 'required|string|min:3|max:50|unique:quiz_categories,category_name',
            'marker_prefix' => 'nullable|string|max:20',
            'description' => 'required|string',
        ]);

        QuizCategory::create($validated);

        return redirect()
            ->route('admin.dashboard', ['tab' => 'categories'])
            ->with('success', 'Kategori quiz baru berhasil ditambahkan.');
    }

    public function updateCategory(Request $request, int $id): RedirectResponse
    {
        $category = QuizCategory::findOrFail($id);

        $validated = $request->validate([
            'category_name' => 'required|string|min:3|max:50|unique:quiz_categories,category_name,' . $id . ',id_category',
            'marker_prefix' => 'nullable|string|max:20',
            'description' => 'required|string',
        ]);

        $category->update($validated);

        return redirect()
            ->route('admin.dashboard', ['tab' => 'categories'])
            ->with('success', 'Kategori quiz berhasil diperbarui.');
    }

    public function destroyCategory(int $id): RedirectResponse
    {
        $category = QuizCategory::findOrFail($id);

        if (Quiz::where('id_category', $id)->exists()) {
            return redirect()
                ->route('admin.dashboard', ['tab' => 'categories'])
                ->with('error', 'Kategori "' . $category->category_name . '" tidak dapat dihapus karena masih digunakan oleh soal quiz.');
        }

        $category->delete();

        return redirect()
            ->route('admin.dashboard', ['tab' => 'categories'])
            ->with('success', 'Kategori quiz berhasil dihapus.');
    }

    public function storePlayer(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'player_name' => 'required|string|min:2|max:60',
            'username' => 'required|string|min:3|max:40|alpha_dash|unique:players,username',
            'avatar_badge' => 'required|string|max:30',
        ]);

        $validated['username'] = strtolower($validated['username']);
        Player::create($validated);

        return redirect()
            ->route('admin.dashboard', ['tab' => 'players'])
            ->with('success', 'Data player berhasil ditambahkan.');
    }

    public function destroyPlayer(int $id): RedirectResponse
    {
        $player = Player::findOrFail($id);

        if (Leaderboard::where('id_player', $id)->exists()) {
            return redirect()
                ->route('admin.dashboard', ['tab' => 'players'])
                ->with('error', 'Player "' . $player->player_name . '" tidak dapat dihapus karena masih memiliki riwayat skor leaderboard.');
        }

        $player->delete();

        return redirect()
            ->route('admin.dashboard', ['tab' => 'players'])
            ->with('success', 'Player berhasil dihapus.');
    }

    public function storeLeaderboard(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_player' => 'required|integer|exists:players,id_player',
            'score' => 'required|integer|min:0|max:1000000',
            'correct_answers' => 'required|integer|min:0|lte:total_questions',
            'total_questions' => 'required|integer|min:1|max:500',
            'play_duration_seconds' => 'required|integer|min:0|max:86400',
            'game_mode' => 'nullable|string|max:40',
        ]);

        Leaderboard::create([
            'id_player' => $validated['id_player'],
            'score' => $validated['score'],
            'correct_answers' => $validated['correct_answers'],
            'total_questions' => $validated['total_questions'],
            'play_duration_seconds' => $validated['play_duration_seconds'],
            'game_mode' => $validated['game_mode'] ?: 'AR Board Adventure',
            'played_at' => now(),
        ]);

        return redirect()
            ->route('admin.dashboard', ['tab' => 'leaderboards'])
            ->with('success', 'Skor leaderboard berhasil ditambahkan.');
    }

    public function updateLeaderboard(Request $request, int $id): RedirectResponse
    {
        $entry = Leaderboard::findOrFail($id);

        $validated = $request->validate([
            'id_player' => 'required|integer|exists:players,id_player',
            'score' => 'required|integer|min:0|max:1000000',
            'correct_answers' => 'required|integer|min:0|lte:total_questions',
            'total_questions' => 'required|integer|min:1|max:500',
            'play_duration_seconds' => 'required|integer|min:0|max:86400',
            'game_mode' => 'nullable|string|max:40',
        ]);

        $entry->update([
            'id_player' => $validated['id_player'],
            'score' => $validated['score'],
            'correct_answers' => $validated['correct_answers'],
            'total_questions' => $validated['total_questions'],
            'play_duration_seconds' => $validated['play_duration_seconds'],
            'game_mode' => $validated['game_mode'] ?: 'AR Board Adventure',
        ]);

        return redirect()
            ->route('admin.dashboard', ['tab' => 'leaderboards'])
            ->with('success', 'Data skor leaderboard berhasil diperbarui.');
    }

    public function destroyLeaderboard(int $id): RedirectResponse
    {
        $entry = Leaderboard::findOrFail($id);
        $entry->delete();

        return redirect()
            ->route('admin.dashboard', ['tab' => 'leaderboards'])
            ->with('success', 'Entri skor leaderboard berhasil dihapus.');
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'app_title' => 'required|string|max:100',
            'app_subtitle' => 'required|string|max:120',
            'apk_version' => 'required|string|max:30',
            'apk_file_size' => 'required|string|max:30',
            'apk_download_url' => 'nullable|url|max:500',
            'unity_min_android' => 'required|string|max:100',
            'release_notes' => 'nullable|string',
            'apk_file' => 'nullable|file|max:204800',
        ]);

        $setting = GameSetting::first() ?? new GameSetting();
        $setting->fill([
            'app_title' => $validated['app_title'],
            'app_subtitle' => $validated['app_subtitle'],
            'apk_version' => $validated['apk_version'],
            'apk_file_size' => $validated['apk_file_size'],
            'apk_download_url' => $validated['apk_download_url'] ?? null,
            'unity_min_android' => $validated['unity_min_android'],
            'release_notes' => $validated['release_notes'] ?? null,
        ]);

        if ($request->hasFile('apk_file')) {
            if ($setting->apk_local_path && Storage::disk('public')->exists($setting->apk_local_path)) {
                Storage::disk('public')->delete($setting->apk_local_path);
            }
            $file = $request->file('apk_file');
            $filename = 'health-adventure-' . Str::slug($validated['apk_version']) . '.apk';
            $setting->apk_local_path = $file->storeAs('apk', $filename, 'public');
        }

        $setting->save();

        return redirect()
            ->route('admin.dashboard', ['tab' => 'apk'])
            ->with('success', 'Pengaturan link download APK berhasil disimpan.');
    }
}
