<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\LeaderboardResource;
use App\Models\Leaderboard;
use App\Models\Player;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class LeaderboardApiController extends BaseApiController
{
    /**
     * GET /api/leaderboards
     * Mendukung ?view=per_player untuk peringkat skor tertinggi unik per player.
     */
    public function index(Request $request): JsonResponse
    {
        $entries = Leaderboard::with('player')
            ->orderByDesc('score')
            ->orderBy('play_duration_seconds')
            ->orderBy('id_leaderboard', 'asc')
            ->get();

        if ($request->query('view') === 'per_player') {
            $entries = $entries->unique('id_player')->values();
        }

        return $this->successResponse(
            LeaderboardResource::collection($entries),
            'Daftar leaderboard berhasil diambil',
            200,
            ['total_data' => $entries->count()]
        );
    }

    /**
     * POST /api/leaderboards
     * Mendukung pengiriman id_player (Postman/Relasi) maupun player_name langsung (Unity APK).
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'id_player' => 'required_without:player_name|integer|exists:players,id_player',
            'player_name' => 'required_without:id_player|string|min:2|max:60',
            'username' => 'sometimes|nullable|string|min:3|max:40|alpha_dash',
            'score' => 'required|integer|min:0|max:1000000',
            'correct_answers' => 'required|integer|min:0|lte:total_questions',
            'total_questions' => 'required|integer|min:1|max:500',
            'play_duration_seconds' => 'required|integer|min:0|max:86400',
            'game_mode' => 'sometimes|string|max:40',
        ]);

        if ($validator->fails()) {
            return $this->validationFailedResponse(
                'Validasi data leaderboard gagal',
                $validator->errors()
            );
        }

        $validated = $validator->validated();
        $playerId = $validated['id_player'] ?? null;

        if (!$playerId) {
            $playerName = trim($validated['player_name']);
            $username = isset($validated['username'])
                ? strtolower($validated['username'])
                : Str::slug($playerName, '_');

            $player = Player::where('username', $username)
                ->orWhereRaw('LOWER(player_name) = ?', [strtolower($playerName)])
                ->first();

            if (!$player) {
                $player = Player::create([
                    'player_name' => $playerName,
                    'username' => $username ?: 'player_' . time(),
                    'avatar_badge' => 'adventurer',
                ]);
            }

            $playerId = $player->id_player;
        }

        $entry = Leaderboard::create([
            'id_player' => $playerId,
            'score' => $validated['score'],
            'correct_answers' => $validated['correct_answers'],
            'total_questions' => $validated['total_questions'],
            'play_duration_seconds' => $validated['play_duration_seconds'],
            'game_mode' => $validated['game_mode'] ?? 'AR Board Adventure',
            'played_at' => now(),
        ]);
        $entry->load('player');

        return $this->successResponse(
            new LeaderboardResource($entry),
            'Skor leaderboard berhasil ditambahkan',
            201
        );
    }

    /**
     * GET /api/leaderboards/{id}
     */
    public function show($id): JsonResponse
    {
        $entry = Leaderboard::with('player')->find($id);

        if (!$entry) {
            return $this->notFoundResponse('Data leaderboard', $id);
        }

        return $this->successResponse(
            new LeaderboardResource($entry),
            'Detail skor leaderboard berhasil diambil'
        );
    }

    /**
     * PUT / PATCH /api/leaderboards/{id}
     */
    public function update(Request $request, $id): JsonResponse
    {
        $entry = Leaderboard::find($id);

        if (!$entry) {
            return $this->notFoundResponse('Data leaderboard', $id);
        }

        $validator = Validator::make($request->all(), [
            'id_player' => 'sometimes|required|integer|exists:players,id_player',
            'score' => 'sometimes|required|integer|min:0|max:1000000',
            'correct_answers' => 'sometimes|required|integer|min:0',
            'total_questions' => 'sometimes|required|integer|min:1|max:500',
            'play_duration_seconds' => 'sometimes|required|integer|min:0|max:86400',
            'game_mode' => 'sometimes|required|string|max:40',
        ]);

        if ($validator->fails()) {
            return $this->validationFailedResponse(
                'Validasi perubahan data leaderboard gagal',
                $validator->errors()
            );
        }

        $data = $validator->validated();
        $nextCorrect = $data['correct_answers'] ?? $entry->correct_answers;
        $nextTotal = $data['total_questions'] ?? $entry->total_questions;
        if ($nextCorrect > $nextTotal) {
            return $this->validationFailedResponse(
                'Validasi perubahan data leaderboard gagal',
                ['correct_answers' => ['Jumlah jawaban benar tidak boleh melebihi total soal.']]
            );
        }

        $entry->update($data);
        $entry->load('player');

        return $this->successResponse(
            new LeaderboardResource($entry),
            'Skor leaderboard berhasil diperbarui'
        );
    }

    /**
     * DELETE /api/leaderboards/{id}
     */
    public function destroy($id): JsonResponse
    {
        $entry = Leaderboard::with('player')->find($id);

        if (!$entry) {
            return $this->notFoundResponse('Data leaderboard', $id);
        }

        $namaPlayer = $entry->player?->player_name ?? 'Player';
        $entry->delete();

        return $this->successResponse(
            null,
            'Skor leaderboard milik "' . $namaPlayer . '" berhasil dihapus'
        );
    }
}
