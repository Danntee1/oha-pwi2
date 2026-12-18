<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

abstract class BaseApiController extends Controller
{
    /**
     * Format response sukses standar REST API (Modul 13).
     */
    protected function successResponse(
        mixed $data,
        string $message,
        int $status = 200,
        array $extra = []
    ): JsonResponse {
        $payload = array_merge([
            'success' => true,
            'message' => $message,
        ], $extra);

        if ($data !== null) {
            $payload['data'] = $data;
        }

        return response()->json($payload, $status);
    }

    /**
     * Format response 404 Not Found standar REST API.
     */
    protected function notFoundResponse(string $label, int|string $id): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => "{$label} dengan ID {$id} tidak ditemukan",
            'data' => null,
        ], 404);
    }

    /**
     * Format response 422 Unprocessable Entity untuk gagal validasi atau proteksi relasi.
     */
    protected function validationFailedResponse(string $message, mixed $errors = null): JsonResponse
    {
        $payload = [
            'success' => false,
            'message' => $message,
        ];

        if ($errors !== null) {
            $payload['errors'] = $errors;
        }

        return response()->json($payload, 422);
    }
}
