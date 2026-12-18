<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\PlayerResource;
use App\Models\Leaderboard;
use App\Models\Player;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PlayerApiController extends BaseApiController
{
    /**
     * GET /api/players
     */
    public function index(): JsonResponse
    {
        $players = Player::withCount('leaderboards')
            ->withMax('leaderboards as best_score', 'score')
            ->orderBy('id_player', 'desc')
            ->get();

        return $this->successResponse(
            PlayerResource::collection($players),
            'Daftar data player berhasil diambil',
            200,
            ['total_data' => $players->count()]
        );
    }

    /**
     * POST /api/players
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'player_name' => 'required|string|min:2|max:60',
            'username' => 'required|string|min:3|max:40|alpha_dash|unique:players,username',
            'avatar_badge' => 'sometimes|string|max:30',
        ]);

        if ($validator->fails()) {
            return $this->validationFailedResponse(
                'Validasi data player gagal',
                $validator->errors()
            );
        }

        $data = $validator->validated();
        $data['username'] = strtolower($data['username']);
        $data['avatar_badge'] = $data['avatar_badge'] ?? 'adventurer';

        $player = Player::create($data);
        $player->loadCount('leaderboards');

        return $this->successResponse(
            new PlayerResource($player),
            'Data player berhasil ditambahkan',
            201
        );
    }

    /**
     * GET /api/players/{id}
     */
    public function show($id): JsonResponse
    {
        $player = Player::withCount('leaderboards')
            ->withMax('leaderboards as best_score', 'score')
            ->find($id);

        if (!$player) {
            return $this->notFoundResponse('Data player', $id);
        }

        return $this->successResponse(
            new PlayerResource($player),
            'Detail data player berhasil diambil'
        );
    }

    /**
     * PUT / PATCH /api/players/{id}
     */
    public function update(Request $request, $id): JsonResponse
    {
        $player = Player::find($id);

        if (!$player) {
            return $this->notFoundResponse('Data player', $id);
        }

        $validator = Validator::make($request->all(), [
            'player_name' => 'sometimes|required|string|min:2|max:60',
            'username' => 'sometimes|required|string|min:3|max:40|alpha_dash|unique:players,username,' . $id . ',id_player',
            'avatar_badge' => 'sometimes|required|string|max:30',
        ]);

        if ($validator->fails()) {
            return $this->validationFailedResponse(
                'Validasi perubahan data player gagal',
                $validator->errors()
            );
        }

        $data = $validator->validated();
        if (isset($data['username'])) {
            $data['username'] = strtolower($data['username']);
        }

        $player->update($data);
        $player->loadCount('leaderboards');

        return $this->successResponse(
            new PlayerResource($player),
            'Data player berhasil diperbarui'
        );
    }

    /**
     * DELETE /api/players/{id}
     */
    public function destroy($id): JsonResponse
    {
        $player = Player::find($id);

        if (!$player) {
            return $this->notFoundResponse('Data player', $id);
        }

        // Proteksi relasi Foreign Key: cegah hapus jika player masih memiliki skor leaderboard
        if (Leaderboard::where('id_player', $id)->exists()) {
            return $this->validationFailedResponse(
                'Player "' . $player->player_name . '" tidak dapat dihapus karena masih memiliki riwayat skor leaderboard'
            );
        }

        $nama = $player->player_name;
        $player->delete();

        return $this->successResponse(
            null,
            'Player "' . $nama . '" berhasil dihapus'
        );
    }
}
