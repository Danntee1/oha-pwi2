<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leaderboards', function (Blueprint $table) {
            $table->id('id_leaderboard');
            $table->unsignedBigInteger('id_player');
            $table->unsignedInteger('score');
            $table->unsignedInteger('correct_answers')->default(0);
            $table->unsignedInteger('total_questions')->default(0);
            $table->unsignedInteger('play_duration_seconds')->default(0);
            $table->string('game_mode', 40)->default('AR Board Adventure');
            $table->timestamp('played_at')->useCurrent();
            $table->timestamps();

            $table->foreign('id_player')
                ->references('id_player')
                ->on('players')
                ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leaderboards');
    }
};
