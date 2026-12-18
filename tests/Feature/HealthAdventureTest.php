<?php

namespace Tests\Feature;

use App\Models\QuizCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HealthAdventureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_web_pages_render_successfully(): void
    {
        $this->get('/')->assertOk()->assertSee('Health Adventure');
        $this->get('/leaderboard')->assertOk()->assertSee('Leaderboard Per Player');
        $this->get('/download')->assertOk()->assertSee('download');
        $this->get('/guide')->assertOk()->assertSee('guide');
    }

    public function test_admin_panel_requires_auth_and_renders_all_tabs(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertOk()->assertSee('Login Admin');

        $admin = User::where('email', 'admin@healthadventure.id')->firstOrFail();

        $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('Data API & Manajemen Game AR');
        $this->actingAs($admin)->get('/admin?tab=players')->assertOk()->assertSee('Daftar Player Terdaftar');
        $this->actingAs($admin)->get('/admin?tab=leaderboards')->assertOk()->assertSee('Semua Entri Skor Leaderboard');
        $this->actingAs($admin)->get('/admin?tab=apk')->assertOk()->assertSee('Pengaturan Download APK');
        $this->actingAs($admin)->get('/admin?tab=api-docs')->assertOk()->assertSee('Daftar Endpoint REST API');
        $this->actingAs($admin)->get('/admin/quizzes')->assertOk()->assertSee('Input & Manajemen Quiz Q&A');
    }

    public function test_admin_can_crud_quiz_qa(): void
    {
        $admin = User::where('email', 'admin@healthadventure.id')->firstOrFail();
        $category = QuizCategory::firstOrFail();

        $this->actingAs($admin)->post('/admin/quizzes', [
            'id_category' => $category->id_category,
            'marker_code' => 'AR-TEST-01',
            'question' => 'Apakah olahraga rutin baik untuk jantung?',
            'option_a' => 'Ya, sangat baik',
            'option_b' => 'Tidak berpengaruh',
            'option_c' => 'Membuat lemas selamanya',
            'option_d' => 'Dilarang dokter',
            'correct_answer' => 'A',
            'points' => 150,
            'explanation' => 'Olahraga aerobik memperkuat otot jantung.',
            'is_active' => '1',
        ])->assertRedirect('/admin/quizzes');

        $this->assertDatabaseHas('quizzes', ['marker_code' => 'AR-TEST-01']);
    }

    public function test_modul_13_rest_api_crud_and_validation_work_correctly(): void
    {
        $this->getJson('/api/test')
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->getJson('/api/app-info')
            ->assertOk()
            ->assertJsonStructure(['success', 'message', 'data' => ['app_title', 'apk_version', 'download_url']]);

        // 1. Quiz Categories CRUD + 422 FK protection
        $catRes = $this->postJson('/api/quiz-categories', [
            'category_name' => 'Kesehatan Mental',
            'marker_prefix' => 'MNT',
            'description' => 'Soal tentang manajemen stres.',
        ]);
        $catRes->assertCreated()->assertJsonPath('data.nama_kategori', 'Kesehatan Mental');
        $catId = $catRes->json('data.id');

        // Validation failure -> 422
        $this->postJson('/api/quiz-categories', [
            'category_name' => 'AB',
        ])->assertUnprocessable()->assertJsonPath('success', false);

        // Category still used by quizzes cannot be deleted -> 422
        $usedCat = QuizCategory::firstOrFail();
        $this->deleteJson("/api/quiz-categories/{$usedCat->id_category}")
            ->assertUnprocessable()
            ->assertJsonPath('success', false);

        // 2. Quizzes CRUD + partial update + Unity random & check-answer
        $quizRes = $this->postJson('/api/quizzes', [
            'id_category' => $catId,
            'marker_code' => 'AR-MNT-01',
            'question' => 'Cara sehat mengelola stres belajar adalah?',
            'option_a' => 'Istirahat cukup dan olahraga',
            'option_b' => 'Begadang seminggu penuh',
            'option_c' => 'Melewatkan makan',
            'option_d' => 'Mengisolasi diri',
            'correct_answer' => 'A',
            'points' => 120,
            'explanation' => 'Tidur cukup dan olahraga membantu menstabilkan mood.',
        ]);
        $quizRes->assertCreated()->assertJsonPath('data.kategori.id', $catId);
        $quizId = $quizRes->json('data.id');

        // Partial PUT update (Modul 13 sometimes|required)
        $this->putJson("/api/quizzes/{$quizId}", [
            'points' => 200,
        ])->assertOk()->assertJsonPath('data.poin', 200);

        // Unity random & check-answer
        $this->getJson('/api/quizzes/random?marker_code=AR-MNT-01')
            ->assertOk()
            ->assertJsonPath('data.kode_marker', 'AR-MNT-01');

        $this->postJson("/api/quizzes/{$quizId}/check-answer", ['answer' => 'A'])
            ->assertOk()
            ->assertJsonPath('data.benar', true)
            ->assertJsonPath('data.poin_diperoleh', 200);

        // Delete quiz & unused category, then verify 404
        $this->deleteJson("/api/quizzes/{$quizId}")->assertOk();
        $this->getJson("/api/quizzes/{$quizId}")->assertNotFound();
        $this->deleteJson("/api/quiz-categories/{$catId}")->assertOk();

        // 3. Player & Leaderboard full CRUD + 422 FK protection + 404
        $playerRes = $this->postJson('/api/players', [
            'player_name' => 'Unity Tester',
            'username' => 'unity_tester',
            'avatar_badge' => 'champion',
        ]);
        $playerRes->assertCreated()->assertJsonPath('data.username', 'unity_tester');
        $playerId = $playerRes->json('data.id');

        $this->putJson("/api/players/{$playerId}", [
            'player_name' => 'Unity Pro',
        ])->assertOk()->assertJsonPath('data.nama_player', 'Unity Pro');

        $lbRes = $this->postJson('/api/leaderboards', [
            'id_player' => $playerId,
            'score' => 999,
            'correct_answers' => 9,
            'total_questions' => 10,
            'play_duration_seconds' => 145,
        ]);
        $lbRes->assertCreated()->assertJsonPath('data.player.username', 'unity_tester');
        $lbId = $lbRes->json('data.id');

        // Player with leaderboard entries cannot be deleted -> 422 FK protection
        $this->deleteJson("/api/players/{$playerId}")
            ->assertUnprocessable()
            ->assertJsonPath('success', false);

        // Leaderboard update & validation
        $this->putJson("/api/leaderboards/{$lbId}", [
            'score' => 1050,
        ])->assertOk()->assertJsonPath('data.skor', 1050);

        $this->getJson('/api/leaderboards?view=per_player')
            ->assertOk()
            ->assertJsonPath('success', true);

        // Delete leaderboard entry, then delete player -> 200 OK, then 404 on show
        $this->deleteJson("/api/leaderboards/{$lbId}")->assertOk();
        $this->getJson("/api/leaderboards/{$lbId}")->assertNotFound();
        $this->deleteJson("/api/players/{$playerId}")->assertOk();
        $this->getJson("/api/players/{$playerId}")->assertNotFound();
    }
}
