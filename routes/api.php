<?php

use App\Http\Controllers\Api\LeaderboardApiController;
use App\Http\Controllers\Api\PlayerApiController;
use App\Http\Controllers\Api\QuizApiController;
use App\Http\Controllers\Api\QuizCategoryApiController;
use App\Models\GameSetting;
use Illuminate\Support\Facades\Route;

// 1. Endpoint sederhana untuk memastikan REST API berjalan
Route::get('/test', function () {
    return response()->json([
        'success' => true,
        'message' => 'REST API Health Adventure AR Laravel berjalan dengan baik!',
    ], 200);
});

// 2. Endpoint informasi versi & link download APK untuk Unity / Web
Route::get('/app-info', function () {
    $setting = GameSetting::current();

    return response()->json([
        'success' => true,
        'message' => 'Informasi aplikasi Health Adventure berhasil diambil',
        'data' => [
            'app_title' => $setting->app_title,
            'app_subtitle' => $setting->app_subtitle,
            'apk_version' => $setting->apk_version,
            'apk_file_size' => $setting->apk_file_size,
            'unity_min_android' => $setting->unity_min_android,
            'download_url' => $setting->apk_download_url ?: url('/download/apk'),
            'release_notes' => $setting->release_notes,
        ],
    ], 200);
});

// 3. Endpoint khusus Unity AR: mengambil soal acak & mengecek jawaban
Route::get('quizzes/random', [QuizApiController::class, 'random'])->name('quizzes.random');
Route::post('quizzes/{id}/check-answer', [QuizApiController::class, 'checkAnswer'])->name('quizzes.check-answer');

// 4. Endpoint CRUD REST API menggunakan Route::apiResource (Standar Modul 13)
Route::apiResource('quiz-categories', QuizCategoryApiController::class);
Route::apiResource('quizzes', QuizApiController::class);
Route::apiResource('players', PlayerApiController::class);
Route::apiResource('leaderboards', LeaderboardApiController::class);
