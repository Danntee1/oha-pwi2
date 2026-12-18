<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('game_settings', function (Blueprint $table) {
            $table->id();
            $table->string('app_title', 100)->default('Health Adventure');
            $table->string('app_subtitle', 120)->default('AR-Based Boardgame');
            $table->string('apk_version', 30)->default('v1.0.0');
            $table->string('apk_file_size', 30)->default('48.5 MB');
            $table->string('apk_download_url', 500)->nullable();
            $table->string('apk_local_path', 255)->nullable();
            $table->string('unity_min_android', 100)->default('Android 8.0+ (ARCore Supported)');
            $table->text('release_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('game_settings');
    }
};
