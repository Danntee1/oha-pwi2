<?php

namespace Database\Seeders;

use App\Models\GameSetting;
use App\Models\Leaderboard;
use App\Models\Player;
use App\Models\Quiz;
use App\Models\QuizCategory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Admin Panel
        User::updateOrCreate(
            ['email' => 'admin@healthadventure.id'],
            [
                'name' => 'Admin Health Adventure',
                'password' => Hash::make('admin123'),
                'email_verified_at' => now(),
            ]
        );

        // 2. Pengaturan Aplikasi & Link Download APK
        GameSetting::firstOrCreate(
            ['id' => 1],
            [
                'app_title' => 'Health Adventure',
                'app_subtitle' => 'AR-Based Boardgame',
                'apk_version' => 'v1.0.0',
                'apk_file_size' => '48.5 MB',
                'apk_download_url' => null,
                'apk_local_path' => null,
                'unity_min_android' => 'Android 8.0+ (ARCore Supported)',
                'release_notes' => "Rilis perdana Health Adventure AR Boardgame (Unity + Vuforia/ARCore):\n- Mode Scan Marker Board Game & Roll Dice interaktif\n- Sistem Quiz Q&A Kesehatan Pilihan Ganda terhubung ke Laravel REST API\n- Sinkronisasi skor otomatis ke Leaderboard online",
            ]
        );

        // 3. Kategori Quiz Kesehatan
        $categoriesData = [
            [
                'category_name' => 'Nutrisi & Gizi Seimbang',
                'marker_prefix' => 'NUT',
                'description' => 'Pertanyaan seputar makanan bergizi, vitamin, air minum, dan pola makan sehat sehari-hari.',
            ],
            [
                'category_name' => 'Kebersihan & Sanitasi',
                'marker_prefix' => 'HYG',
                'description' => 'Pertanyaan seputar cuci tangan, kebersihan gigi, lingkungan bersih, dan pencegahan penyakit.',
            ],
            [
                'category_name' => 'Pertolongan Pertama (P3K)',
                'marker_prefix' => 'P3K',
                'description' => 'Pengetahuan dasar penanganan luka ringan, mimisan, demam, dan kondisi darurat awal.',
            ],
            [
                'category_name' => 'Aktivitas Fisik & Istirahat',
                'marker_prefix' => 'FIT',
                'description' => 'Pertanyaan mengenai olahraga rutin, postur tubuh, waktu tidur ideal, dan kebugaran mental.',
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['marker_prefix']] = QuizCategory::updateOrCreate(
                ['category_name' => $cat['category_name']],
                [
                    'marker_prefix' => $cat['marker_prefix'],
                    'description' => $cat['description'],
                ]
            );
        }

        // 4. Soal Quiz Q&A Pilihan Ganda (terhubung dengan Marker AR Unity)
        $quizzesData = [
            [
                'prefix' => 'NUT',
                'marker_code' => 'AR-NUT-01',
                'question' => 'Berapa gelas air putih yang disarankan untuk diminum setiap hari oleh remaja/dewasa agar tubuh tetap terhidrasi dengan baik?',
                'option_a' => '2 gelas per hari',
                'option_b' => '4 gelas per hari',
                'option_c' => '8 gelas (sekitar 2 liter) per hari',
                'option_d' => '15 gelas per hari',
                'correct_answer' => 'C',
                'points' => 100,
                'explanation' => 'Konsumsi sekitar 8 gelas atau 2 liter air putih setiap hari membantu menjaga keseimbangan cairan tubuh dan konsentrasi.',
            ],
            [
                'prefix' => 'NUT',
                'marker_code' => 'AR-NUT-02',
                'question' => 'Vitamin apa yang paling banyak ditemukan pada buah jeruk dan berperan penting menjaga daya tahan tubuh?',
                'option_a' => 'Vitamin A',
                'option_b' => 'Vitamin C',
                'option_c' => 'Vitamin D',
                'option_d' => 'Vitamin K',
                'correct_answer' => 'B',
                'points' => 100,
                'explanation' => 'Vitamin C membantu meningkatkan imunitas tubuh dan penyerapan zat besi.',
            ],
            [
                'prefix' => 'NUT',
                'marker_code' => 'AR-NUT-03',
                'question' => 'Dalam pedoman "Isi Piringku", porsi separuh piring sebaiknya diisi oleh kombinasi apa?',
                'option_a' => 'Sayur-sayuran dan buah-buahan',
                'option_b' => 'Nasi dan mi instan',
                'option_c' => 'Daging dan gorengan',
                'option_d' => 'Makanan manis dan kue',
                'correct_answer' => 'A',
                'points' => 120,
                'explanation' => 'Separuh isi piring dianjurkan berisi sayur dan buah kaya serat serta mikronutrien.',
            ],
            [
                'prefix' => 'HYG',
                'marker_code' => 'AR-HYG-01',
                'question' => 'Berapa lama durasi minimal mencuci tangan dengan sabun dan air mengalir agar kuman hilang secara efektif?',
                'option_a' => '5 detik',
                'option_b' => '10 detik',
                'option_c' => '20 detik',
                'option_d' => '2 menit penuh',
                'correct_answer' => 'C',
                'points' => 100,
                'explanation' => 'Menggosok seluruh bagian tangan dengan sabun minimal 20 detik efektif menghilangkan bakteri dan virus.',
            ],
            [
                'prefix' => 'HYG',
                'marker_code' => 'AR-HYG-02',
                'question' => 'Kapan waktu terbaik menyikat gigi setiap hari untuk menjaga kesehatan mulut?',
                'option_a' => 'Hanya saat bangun tidur',
                'option_b' => 'Pagi setelah sarapan dan malam sebelum tidur',
                'option_c' => 'Seminggu tiga kali saja',
                'option_d' => 'Hanya setelah makan makanan manis',
                'correct_answer' => 'B',
                'points' => 100,
                'explanation' => 'Menyikat gigi dua kali sehari (pagi setelah sarapan dan malam sebelum tidur) mencegah plak dan gigi berlubang.',
            ],
            [
                'prefix' => 'P3K',
                'marker_code' => 'AR-P3K-01',
                'question' => 'Apa langkah pertolongan pertama yang tepat saat mengalami luka gores ringan akibat terjatuh?',
                'option_a' => 'Langsung menempelkan daun atau bubuk kopi',
                'option_b' => 'Mencuci luka dengan air bersih mengalir lalu memberi antiseptik dan plester',
                'option_c' => 'Menggosok luka dengan alkohol keras tanpa dicuci',
                'option_d' => 'Membiarkan luka terkena debu agar cepat kering',
                'correct_answer' => 'B',
                'points' => 150,
                'explanation' => 'Membersihkan luka dengan air mengalir menghilangkan kotoran sebelum diberi antiseptik dan ditutup steril.',
            ],
            [
                'prefix' => 'P3K',
                'marker_code' => 'AR-P3K-02',
                'question' => 'Saat seseorang mengalami mimisan, posisi kepala yang benar adalah?',
                'option_a' => 'Mendongak ke atas sejauh mungkin',
                'option_b' => 'Berbaring telentang tanpa bantal',
                'option_c' => 'Duduk tegak sambil mencondongkan tubuh sedikit ke depan dan menjepit cuping hidung',
                'option_d' => 'Berlari kecil agar aliran darah lancar',
                'correct_answer' => 'C',
                'points' => 150,
                'explanation' => 'Mencondongkan kepala ke depan mencegah darah mengalir ke tenggorokan sehingga aman bagi pernapasan.',
            ],
            [
                'prefix' => 'FIT',
                'marker_code' => 'AR-FIT-01',
                'question' => 'Berapa lama waktu tidur malam yang direkomendasikan untuk remaja dan dewasa muda agar tubuh bugar?',
                'option_a' => '3 - 4 jam per malam',
                'option_b' => '5 jam per malam',
                'option_c' => '7 - 9 jam per malam',
                'option_d' => '12 - 14 jam per malam',
                'correct_answer' => 'C',
                'points' => 100,
                'explanation' => 'Tidur 7–9 jam membantu pemulihan sel tubuh, menjaga imun, dan memperkuat memori.',
            ],
            [
                'prefix' => 'FIT',
                'marker_code' => 'AR-FIT-02',
                'question' => 'Aktivitas fisik intensitas sedang seperti jalan cepat atau bersepeda sebaiknya dilakukan minimal berapa menit per hari?',
                'option_a' => '5 menit',
                'option_b' => '30 menit',
                'option_c' => '3 jam nonstop',
                'option_d' => 'Tidak perlu jika sudah makan sayur',
                'correct_answer' => 'B',
                'points' => 120,
                'explanation' => 'WHO merekomendasikan minimal 30 menit aktivitas fisik sedang setiap hari (150 menit/minggu).',
            ],
        ];

        foreach ($quizzesData as $quiz) {
            Quiz::updateOrCreate(
                ['marker_code' => $quiz['marker_code']],
                [
                    'id_category' => $categories[$quiz['prefix']]->id_category,
                    'question' => $quiz['question'],
                    'option_a' => $quiz['option_a'],
                    'option_b' => $quiz['option_b'],
                    'option_c' => $quiz['option_c'],
                    'option_d' => $quiz['option_d'],
                    'correct_answer' => $quiz['correct_answer'],
                    'points' => $quiz['points'],
                    'explanation' => $quiz['explanation'],
                    'is_active' => true,
                ]
            );
        }

        // 5. Data Player & Riwayat Skor Leaderboard
        $playersData = [
            ['player_name' => 'Anindya', 'username' => 'anindya_ar', 'avatar_badge' => 'champion'],
            ['player_name' => 'Dhia', 'username' => 'dhia_medic', 'avatar_badge' => 'healer'],
            ['player_name' => 'Maria', 'username' => 'maria_explorer', 'avatar_badge' => 'scout'],
            ['player_name' => 'Jessila', 'username' => 'jessila_quiz', 'avatar_badge' => 'scholar'],
            ['player_name' => 'Rahay', 'username' => 'rahay_runner', 'avatar_badge' => 'adventurer'],
            ['player_name' => 'Zidane', 'username' => 'zidane_dice', 'avatar_badge' => 'tactician'],
        ];

        $players = [];
        foreach ($playersData as $p) {
            $players[$p['username']] = Player::updateOrCreate(
                ['username' => $p['username']],
                [
                    'player_name' => $p['player_name'],
                    'avatar_badge' => $p['avatar_badge'],
                ]
            );
        }

        if (Leaderboard::count() === 0) {
            $scores = [
                ['username' => 'anindya_ar', 'score' => 980, 'correct' => 9, 'total' => 9, 'duration' => 165, 'days_ago' => 1],
                ['username' => 'anindya_ar', 'score' => 840, 'correct' => 8, 'total' => 9, 'duration' => 190, 'days_ago' => 3],
                ['username' => 'dhia_medic', 'score' => 920, 'correct' => 8, 'total' => 9, 'duration' => 178, 'days_ago' => 1],
                ['username' => 'maria_explorer', 'score' => 890, 'correct' => 8, 'total' => 9, 'duration' => 195, 'days_ago' => 2],
                ['username' => 'jessila_quiz', 'score' => 810, 'correct' => 7, 'total' => 9, 'duration' => 210, 'days_ago' => 2],
                ['username' => 'rahay_runner', 'score' => 760, 'correct' => 7, 'total' => 9, 'duration' => 224, 'days_ago' => 4],
                ['username' => 'zidane_dice', 'score' => 720, 'correct' => 6, 'total' => 9, 'duration' => 240, 'days_ago' => 4],
            ];

            foreach ($scores as $entry) {
                Leaderboard::create([
                    'id_player' => $players[$entry['username']]->id_player,
                    'score' => $entry['score'],
                    'correct_answers' => $entry['correct'],
                    'total_questions' => $entry['total'],
                    'play_duration_seconds' => $entry['duration'],
                    'game_mode' => 'AR Board Adventure',
                    'played_at' => now()->subDays($entry['days_ago']),
                ]);
            }
        }
    }
}
