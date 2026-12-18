<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminQuizController;
use App\Http\Controllers\Web\PublicWebController;
use Illuminate\Support\Facades\Route;

// ========================
// WEB PUBLIK (HEALTH ADVENTURE)
// ========================
Route::get('/', [PublicWebController::class, 'landing'])->name('landing');
Route::get('/leaderboard', [PublicWebController::class, 'leaderboard'])->name('leaderboard');
Route::get('/download', [PublicWebController::class, 'download'])->name('download');
Route::get('/download/apk', [PublicWebController::class, 'downloadApk'])->name('download.apk');
Route::get('/guide', [PublicWebController::class, 'guide'])->name('guide');

// ========================
// ADMIN PANEL AUTH & CRUD
// ========================
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

        // Menu Admin: Data API & Pengaturan
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::post('/categories', [AdminDashboardController::class, 'storeCategory'])->name('categories.store');
        Route::put('/categories/{id}', [AdminDashboardController::class, 'updateCategory'])->name('categories.update');
        Route::delete('/categories/{id}', [AdminDashboardController::class, 'destroyCategory'])->name('categories.destroy');

        Route::post('/players', [AdminDashboardController::class, 'storePlayer'])->name('players.store');
        Route::delete('/players/{id}', [AdminDashboardController::class, 'destroyPlayer'])->name('players.destroy');

        Route::post('/leaderboards', [AdminDashboardController::class, 'storeLeaderboard'])->name('leaderboards.store');
        Route::put('/leaderboards/{id}', [AdminDashboardController::class, 'updateLeaderboard'])->name('leaderboards.update');
        Route::delete('/leaderboards/{id}', [AdminDashboardController::class, 'destroyLeaderboard'])->name('leaderboards.destroy');

        Route::post('/settings', [AdminDashboardController::class, 'updateSettings'])->name('settings.update');

        // Menu Admin: Input Quiz Q&A
        Route::get('/quizzes', [AdminQuizController::class, 'index'])->name('quizzes.index');
        Route::post('/quizzes', [AdminQuizController::class, 'store'])->name('quizzes.store');
        Route::put('/quizzes/{id}', [AdminQuizController::class, 'update'])->name('quizzes.update');
        Route::patch('/quizzes/{id}/toggle', [AdminQuizController::class, 'toggleStatus'])->name('quizzes.toggle');
        Route::delete('/quizzes/{id}', [AdminQuizController::class, 'destroy'])->name('quizzes.destroy');
    });
});
