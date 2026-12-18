@extends('layouts.admin')

@section('title', 'Data API & CRUD — Admin Panel Health Adventure')
@section('page_title', 'Data API & Manajemen Game AR')
@section('page_subtitle', 'Kelola Kategori, Player, Leaderboard, APK Unity, dan pantau endpoint REST API (Modul 13)')

@section('content')
@php
    $activeTab = request()->query('tab', 'categories');
    $validTabs = ['categories', 'players', 'leaderboards', 'apk', 'api-docs'];
    if (!in_array($activeTab, $validTabs, true)) {
        $activeTab = 'categories';
    }
@endphp

<!-- Ringkasan Statistik -->
<div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
    <div class="bg-white rounded-2xl border-2 border-[#E5D5BE] p-4 shadow-sm">
        <p class="text-[11px] font-extrabold uppercase tracking-wider text-[#9F754A]">Quiz Aktif / Total</p>
        <p class="font-display text-3xl text-[#6C3B1A] mt-1">
            {{ $stats['active_quizzes'] }} <span class="text-base font-sans font-bold text-[#9F754A]">/ {{ $stats['total_quizzes'] }}</span>
        </p>
    </div>
    <div class="bg-white rounded-2xl border-2 border-[#E5D5BE] p-4 shadow-sm">
        <p class="text-[11px] font-extrabold uppercase tracking-wider text-[#9F754A]">Kategori Marker</p>
        <p class="font-display text-3xl text-[#185A6C] mt-1">{{ $stats['total_categories'] }}</p>
    </div>
    <div class="bg-white rounded-2xl border-2 border-[#E5D5BE] p-4 shadow-sm">
        <p class="text-[11px] font-extrabold uppercase tracking-wider text-[#9F754A]">Total Player</p>
        <p class="font-display text-3xl text-[#587738] mt-1">{{ $stats['total_players'] }}</p>
    </div>
    <div class="bg-white rounded-2xl border-2 border-[#E5D5BE] p-4 shadow-sm">
        <p class="text-[11px] font-extrabold uppercase tracking-wider text-[#9F754A]">Entri Leaderboard</p>
        <p class="font-display text-3xl text-[#65538D] mt-1">{{ $stats['total_leaderboards'] }}</p>
    </div>
    <div class="bg-white rounded-2xl border-2 border-[#E5D5BE] p-4 shadow-sm col-span-2 lg:col-span-1 flex flex-col justify-between">
        <p class="text-[11px] font-extrabold uppercase tracking-wider text-[#9F754A]">Input Soal Quiz</p>
        <a href="{{ route('admin.quizzes.index') }}"
           class="mt-2 inline-flex items-center justify-center px-3 py-2 rounded-xl bg-[#62CAE7] text-[#185A6C] font-extrabold text-xs shadow-[0_3px_0_#185A6C] hover:brightness-105 transition">
            + Kelola Quiz Q&amp;A →
        </a>
    </div>
</div>

<!-- Navigasi Tab (Scrollable rapi di layar HP) -->
<div class="flex gap-2 overflow-x-auto border-b-2 border-[#E5D5BE] pb-3">
    <a href="{{ route('admin.dashboard', ['tab' => 'categories']) }}"
       class="px-3.5 py-2 rounded-xl text-xs sm:text-sm font-bold whitespace-nowrap shrink-0 transition {{ $activeTab === 'categories' ? 'bg-[#6C3B1A] text-[#FFF8E2]' : 'bg-white border border-[#E5D5BE] text-[#6C3B1A] hover:bg-[#F4D8B8]/50' }}">
        🏷️ Kategori Quiz ({{ $categories->count() }})
    </a>
    <a href="{{ route('admin.dashboard', ['tab' => 'players']) }}"
       class="px-3.5 py-2 rounded-xl text-xs sm:text-sm font-bold whitespace-nowrap shrink-0 transition {{ $activeTab === 'players' ? 'bg-[#6C3B1A] text-[#FFF8E2]' : 'bg-white border border-[#E5D5BE] text-[#6C3B1A] hover:bg-[#F4D8B8]/50' }}">
        🎮 Data Player ({{ $players->count() }})
    </a>
    <a href="{{ route('admin.dashboard', ['tab' => 'leaderboards']) }}"
       class="px-3.5 py-2 rounded-xl text-xs sm:text-sm font-bold whitespace-nowrap shrink-0 transition {{ $activeTab === 'leaderboards' ? 'bg-[#6C3B1A] text-[#FFF8E2]' : 'bg-white border border-[#E5D5BE] text-[#6C3B1A] hover:bg-[#F4D8B8]/50' }}">
        🏆 Data Leaderboard ({{ $leaderboards->count() }})
    </a>
    <a href="{{ route('admin.dashboard', ['tab' => 'apk']) }}"
       class="px-3.5 py-2 rounded-xl text-xs sm:text-sm font-bold whitespace-nowrap shrink-0 transition {{ $activeTab === 'apk' ? 'bg-[#6C3B1A] text-[#FFF8E2]' : 'bg-white border border-[#E5D5BE] text-[#6C3B1A] hover:bg-[#F4D8B8]/50' }}">
        📱 Link Download APK
    </a>
    <a href="{{ route('admin.dashboard', ['tab' => 'api-docs']) }}"
       class="px-3.5 py-2 rounded-xl text-xs sm:text-sm font-bold whitespace-nowrap shrink-0 transition {{ $activeTab === 'api-docs' ? 'bg-[#6C3B1A] text-[#FFF8E2]' : 'bg-white border border-[#E5D5BE] text-[#6C3B1A] hover:bg-[#F4D8B8]/50' }}">
        🔌 Data API &amp; Postman
    </a>
</div>

{{-- TAB 1: KATEGORI QUIZ --}}
@if ($activeTab === 'categories')
<div class="grid lg:grid-cols-12 gap-6 items-start">
    <div class="lg:col-span-4 bg-white rounded-2xl border-2 border-[#E5D5BE] p-5 shadow-sm space-y-4">
        <div>
            <h2 class="text-base font-extrabold text-[#6C3B1A]">Tambah Kategori Quiz</h2>
            <p class="text-xs text-[#7B563A]">Sinkron dengan endpoint <code class="font-mono bg-[#FAF4E8] px-1 rounded">/api/quiz-categories</code></p>
        </div>

        <form method="POST" action="{{ route('admin.categories.store') }}" class="space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-bold text-[#6C3B1A] mb-1">Nama Kategori *</label>
                <input type="text" name="category_name" required maxlength="50" placeholder="Contoh: Kesehatan Gigi"
                       class="w-full px-3 py-2 rounded-xl border border-[#C89B6E] text-sm focus:outline-none focus:ring-2 focus:ring-[#62CAE7]">
            </div>
            <div>
                <label class="block text-xs font-bold text-[#6C3B1A] mb-1">Prefix Marker AR</label>
                <input type="text" name="marker_prefix" maxlength="20" placeholder="Contoh: GIGI"
                       class="w-full px-3 py-2 rounded-xl border border-[#C89B6E] text-sm uppercase focus:outline-none focus:ring-2 focus:ring-[#62CAE7]">
            </div>
            <div>
                <label class="block text-xs font-bold text-[#6C3B1A] mb-1">Deskripsi *</label>
                <textarea name="description" rows="3" required placeholder="Jelaskan topik soal dalam kategori ini..."
                          class="w-full px-3 py-2 rounded-xl border border-[#C89B6E] text-sm focus:outline-none focus:ring-2 focus:ring-[#62CAE7]"></textarea>
            </div>
            <button type="submit"
                    class="w-full py-2.5 rounded-xl bg-[#9ABF17] text-[#FFF8E2] font-extrabold text-sm shadow-[0_3px_0_#587738] hover:brightness-105">
                Simpan Kategori
            </button>
        </form>
    </div>

    <div class="lg:col-span-8 bg-white rounded-2xl border-2 border-[#E5D5BE] overflow-hidden shadow-sm">
        <div class="px-5 py-3.5 bg-[#FAF4E8] border-b border-[#E5D5BE] flex items-center justify-between">
            <h2 class="text-base font-extrabold text-[#6C3B1A]">Daftar Kategori Quiz</h2>
            <span class="text-xs font-mono text-[#7B563A]">GET /api/quiz-categories</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#FFF8E2] text-xs uppercase text-[#7B563A] border-b border-[#E5D5BE]">
                    <tr>
                        <th class="py-3 px-4">ID</th>
                        <th class="py-3 px-4">Kategori &amp; Deskripsi</th>
                        <th class="py-3 px-4 text-center">Prefix</th>
                        <th class="py-3 px-4 text-center">Soal</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F3E7D7]">
                    @forelse ($categories as $cat)
                        <tr>
                            <td class="py-3 px-4 font-mono text-xs font-bold">#{{ $cat->id_category }}</td>
                            <td class="py-3 px-4">
                                <p class="font-bold text-[#6C3B1A]">{{ $cat->category_name }}</p>
                                <p class="text-xs text-[#7B563A] line-clamp-2">{{ $cat->description }}</p>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="px-2 py-0.5 rounded bg-[#6C3B1A] text-[#FFF8E2] font-mono text-xs font-bold">
                                    {{ $cat->marker_prefix ?: '-' }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center font-bold text-[#587738]">{{ $cat->quizzes_count }}</td>
                            <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                                <button type="button"
                                        onclick="openCategoryEdit({{ $cat->id_category }}, @js($cat->category_name), @js($cat->marker_prefix ?? ''), @js($cat->description))"
                                        class="px-2.5 py-1 rounded-lg bg-[#62CAE7]/25 text-[#185A6C] text-xs font-bold hover:bg-[#62CAE7]/40">
                                    Edit
                                </button>
                                <form method="POST" action="{{ route('admin.categories.destroy', $cat->id_category) }}" class="inline"
                                      onsubmit="return confirm('Hapus kategori {{ $cat->category_name }}? Kategori yang masih memiliki soal tidak dapat dihapus.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 rounded-lg bg-red-100 text-red-700 text-xs font-bold hover:bg-red-200">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-[#7B563A]">Belum ada kategori quiz.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Edit Kategori -->
<div id="modalEditCategory" class="hidden fixed inset-0 z-50 bg-black/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl border-4 border-[#9F754A] max-w-md w-full p-6 space-y-4 shadow-xl">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-extrabold text-[#6C3B1A]">Edit Kategori Quiz</h3>
            <button type="button" onclick="document.getElementById('modalEditCategory').classList.add('hidden')" class="text-sm font-bold text-[#7B563A]">✕</button>
        </div>
        <form id="formEditCategory" method="POST" class="space-y-3">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-bold text-[#6C3B1A] mb-1">Nama Kategori *</label>
                <input id="editCatName" type="text" name="category_name" required maxlength="50"
                       class="w-full px-3 py-2 rounded-xl border border-[#C89B6E] text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-[#6C3B1A] mb-1">Prefix Marker AR</label>
                <input id="editCatPrefix" type="text" name="marker_prefix" maxlength="20"
                       class="w-full px-3 py-2 rounded-xl border border-[#C89B6E] text-sm uppercase">
            </div>
            <div>
                <label class="block text-xs font-bold text-[#6C3B1A] mb-1">Deskripsi *</label>
                <textarea id="editCatDesc" name="description" rows="3" required
                          class="w-full px-3 py-2 rounded-xl border border-[#C89B6E] text-sm"></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('modalEditCategory').classList.add('hidden')"
                        class="px-4 py-2 rounded-xl border border-[#C89B6E] text-xs font-bold text-[#6C3B1A]">Batal</button>
                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-[#9ABF17] text-[#FFF8E2] text-xs font-extrabold shadow-[0_3px_0_#587738]">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endif

{{-- TAB 2: DATA PLAYER --}}
@if ($activeTab === 'players')
<div class="grid lg:grid-cols-12 gap-6 items-start">
    <div class="lg:col-span-4 bg-white rounded-2xl border-2 border-[#E5D5BE] p-5 shadow-sm space-y-4">
        <div>
            <h2 class="text-base font-extrabold text-[#6C3B1A]">Tambah Player Baru</h2>
            <p class="text-xs text-[#7B563A]">Sinkron dengan endpoint <code class="font-mono bg-[#FAF4E8] px-1 rounded">/api/players</code></p>
        </div>

        <form method="POST" action="{{ route('admin.players.store') }}" class="space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-bold text-[#6C3B1A] mb-1">Nama Player *</label>
                <input type="text" name="player_name" required maxlength="60" placeholder="Contoh: Raka Pratama"
                       class="w-full px-3 py-2 rounded-xl border border-[#C89B6E] text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-[#6C3B1A] mb-1">Username *</label>
                <input type="text" name="username" required maxlength="40" placeholder="raka_ar"
                       class="w-full px-3 py-2 rounded-xl border border-[#C89B6E] text-sm lowercase">
            </div>
            <div>
                <label class="block text-xs font-bold text-[#6C3B1A] mb-1">Avatar Badge *</label>
                <select name="avatar_badge" class="w-full px-3 py-2 rounded-xl border border-[#C89B6E] text-sm bg-white">
                    <option value="adventurer">adventurer</option>
                    <option value="champion">champion</option>
                    <option value="healer">healer</option>
                    <option value="scout">scout</option>
                    <option value="scholar">scholar</option>
                    <option value="tactician">tactician</option>
                </select>
            </div>
            <button type="submit"
                    class="w-full py-2.5 rounded-xl bg-[#9ABF17] text-[#FFF8E2] font-extrabold text-sm shadow-[0_3px_0_#587738] hover:brightness-105">
                Simpan Player
            </button>
        </form>
    </div>

    <div class="lg:col-span-8 bg-white rounded-2xl border-2 border-[#E5D5BE] overflow-hidden shadow-sm">
        <div class="px-5 py-3.5 bg-[#FAF4E8] border-b border-[#E5D5BE] flex items-center justify-between">
            <h2 class="text-base font-extrabold text-[#6C3B1A]">Daftar Player Terdaftar</h2>
            <span class="text-xs font-mono text-[#7B563A]">GET /api/players</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#FFF8E2] text-xs uppercase text-[#7B563A] border-b border-[#E5D5BE]">
                    <tr>
                        <th class="py-3 px-4">ID</th>
                        <th class="py-3 px-4">Nama &amp; Username</th>
                        <th class="py-3 px-4">Badge</th>
                        <th class="py-3 px-4 text-right">Best Score</th>
                        <th class="py-3 px-4 text-center">Main</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F3E7D7]">
                    @forelse ($players as $player)
                        <tr>
                            <td class="py-3 px-4 font-mono text-xs font-bold">#{{ $player->id_player }}</td>
                            <td class="py-3 px-4">
                                <p class="font-bold text-[#6C3B1A]">{{ $player->player_name }}</p>
                                <p class="text-xs text-[#7B563A]">&#64;{{ $player->username }}</p>
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded-full bg-[#F4D8B8] text-[#6C3B1A] text-xs font-bold uppercase">
                                    {{ $player->avatar_badge }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right font-bold text-[#587738]">
                                {{ $player->best_score !== null ? number_format($player->best_score, 0, ',', '.') : '-' }}
                            </td>
                            <td class="py-3 px-4 text-center font-semibold">{{ $player->leaderboards_count }}x</td>
                            <td class="py-3 px-4 text-right">
                                <form method="POST" action="{{ route('admin.players.destroy', $player->id_player) }}" class="inline"
                                      onsubmit="return confirm('Hapus player {{ $player->player_name }}? Player yang masih punya skor leaderboard tidak bisa dihapus.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 rounded-lg bg-red-100 text-red-700 text-xs font-bold hover:bg-red-200">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-[#7B563A]">Belum ada data player.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

{{-- TAB 3: DATA LEADERBOARD --}}
@if ($activeTab === 'leaderboards')
<div class="grid lg:grid-cols-12 gap-6 items-start">
    <div class="lg:col-span-4 bg-white rounded-2xl border-2 border-[#E5D5BE] p-5 shadow-sm space-y-4">
        <div>
            <h2 class="text-base font-extrabold text-[#6C3B1A]">Input Skor Leaderboard</h2>
            <p class="text-xs text-[#7B563A]">Sinkron dengan <code class="font-mono bg-[#FAF4E8] px-1 rounded">POST /api/leaderboards</code></p>
        </div>

        <form method="POST" action="{{ route('admin.leaderboards.store') }}" class="space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-bold text-[#6C3B1A] mb-1">Pilih Player *</label>
                <select name="id_player" required class="w-full px-3 py-2 rounded-xl border border-[#C89B6E] text-sm bg-white">
                    <option value="">-- Pilih Player --</option>
                    @foreach ($players as $p)
                        <option value="{{ $p->id_player }}">{{ $p->player_name }} (@{{ $p->username }})</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-[#6C3B1A] mb-1">Skor *</label>
                    <input type="number" name="score" required min="0" max="1000000" value="850"
                           class="w-full px-3 py-2 rounded-xl border border-[#C89B6E] text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#6C3B1A] mb-1">Durasi (detik) *</label>
                    <input type="number" name="play_duration_seconds" required min="0" max="86400" value="180"
                           class="w-full px-3 py-2 rounded-xl border border-[#C89B6E] text-sm">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-[#6C3B1A] mb-1">Jawaban Benar *</label>
                    <input type="number" name="correct_answers" required min="0" value="8"
                           class="w-full px-3 py-2 rounded-xl border border-[#C89B6E] text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#6C3B1A] mb-1">Total Soal *</label>
                    <input type="number" name="total_questions" required min="1" max="500" value="10"
                           class="w-full px-3 py-2 rounded-xl border border-[#C89B6E] text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-[#6C3B1A] mb-1">Mode Permainan</label>
                <input type="text" name="game_mode" maxlength="40" value="AR Board Adventure"
                       class="w-full px-3 py-2 rounded-xl border border-[#C89B6E] text-sm">
            </div>
            <button type="submit"
                    class="w-full py-2.5 rounded-xl bg-[#9ABF17] text-[#FFF8E2] font-extrabold text-sm shadow-[0_3px_0_#587738] hover:brightness-105">
                Simpan Skor
            </button>
        </form>
    </div>

    <div class="lg:col-span-8 bg-white rounded-2xl border-2 border-[#E5D5BE] overflow-hidden shadow-sm">
        <div class="px-5 py-3.5 bg-[#FAF4E8] border-b border-[#E5D5BE] flex items-center justify-between">
            <h2 class="text-base font-extrabold text-[#6C3B1A]">Semua Entri Skor Leaderboard</h2>
            <span class="text-xs font-mono text-[#7B563A]">GET /api/leaderboards</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#FFF8E2] text-xs uppercase text-[#7B563A] border-b border-[#E5D5BE]">
                    <tr>
                        <th class="py-3 px-4">ID</th>
                        <th class="py-3 px-4">Player</th>
                        <th class="py-3 px-4 text-right">Skor</th>
                        <th class="py-3 px-4 text-center">Benar/Soal</th>
                        <th class="py-3 px-4 text-center">Durasi</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F3E7D7]">
                    @forelse ($leaderboards as $entry)
                        <tr>
                            <td class="py-3 px-4 font-mono text-xs font-bold">#{{ $entry->id_leaderboard }}</td>
                            <td class="py-3 px-4">
                                <p class="font-bold text-[#6C3B1A]">{{ $entry->player?->player_name ?? 'Player' }}</p>
                                <p class="text-[11px] text-[#7B563A]">{{ $entry->game_mode }} • {{ $entry->played_at?->format('d M Y H:i') }}</p>
                            </td>
                            <td class="py-3 px-4 text-right font-display text-xl text-[#587738]">
                                {{ number_format($entry->score, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-4 text-center font-semibold">
                                {{ $entry->correct_answers }}/{{ $entry->total_questions }}
                            </td>
                            <td class="py-3 px-4 text-center font-mono text-xs">
                                {{ sprintf('%02d:%02d', intdiv((int) $entry->play_duration_seconds, 60), (int) $entry->play_duration_seconds % 60) }}
                            </td>
                            <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                                <button type="button"
                                        onclick="openLeaderboardEdit({{ $entry->id_leaderboard }}, {{ $entry->id_player }}, {{ $entry->score }}, {{ $entry->correct_answers }}, {{ $entry->total_questions }}, {{ $entry->play_duration_seconds }}, @js($entry->game_mode))"
                                        class="px-2.5 py-1 rounded-lg bg-[#62CAE7]/25 text-[#185A6C] text-xs font-bold hover:bg-[#62CAE7]/40">
                                    Edit
                                </button>
                                <form method="POST" action="{{ route('admin.leaderboards.destroy', $entry->id_leaderboard) }}" class="inline"
                                      onsubmit="return confirm('Hapus entri skor #{{ $entry->id_leaderboard }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 rounded-lg bg-red-100 text-red-700 text-xs font-bold hover:bg-red-200">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-[#7B563A]">Belum ada skor leaderboard.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Edit Leaderboard -->
<div id="modalEditLeaderboard" class="hidden fixed inset-0 z-50 bg-black/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl border-4 border-[#9F754A] max-w-md w-full p-6 space-y-4 shadow-xl">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-extrabold text-[#6C3B1A]">Edit Entri Leaderboard</h3>
            <button type="button" onclick="document.getElementById('modalEditLeaderboard').classList.add('hidden')" class="text-sm font-bold text-[#7B563A]">✕</button>
        </div>
        <form id="formEditLeaderboard" method="POST" class="space-y-3">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-bold text-[#6C3B1A] mb-1">Player *</label>
                <select id="editLbPlayer" name="id_player" required class="w-full px-3 py-2 rounded-xl border border-[#C89B6E] text-sm bg-white">
                    @foreach ($players as $p)
                        <option value="{{ $p->id_player }}">{{ $p->player_name }} (@{{ $p->username }})</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-[#6C3B1A] mb-1">Skor *</label>
                    <input id="editLbScore" type="number" name="score" required min="0" max="1000000"
                           class="w-full px-3 py-2 rounded-xl border border-[#C89B6E] text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#6C3B1A] mb-1">Durasi (detik) *</label>
                    <input id="editLbDuration" type="number" name="play_duration_seconds" required min="0" max="86400"
                           class="w-full px-3 py-2 rounded-xl border border-[#C89B6E] text-sm">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-[#6C3B1A] mb-1">Jawaban Benar *</label>
                    <input id="editLbCorrect" type="number" name="correct_answers" required min="0"
                           class="w-full px-3 py-2 rounded-xl border border-[#C89B6E] text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#6C3B1A] mb-1">Total Soal *</label>
                    <input id="editLbTotal" type="number" name="total_questions" required min="1" max="500"
                           class="w-full px-3 py-2 rounded-xl border border-[#C89B6E] text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-[#6C3B1A] mb-1">Mode Permainan</label>
                <input id="editLbMode" type="text" name="game_mode" maxlength="40"
                       class="w-full px-3 py-2 rounded-xl border border-[#C89B6E] text-sm">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('modalEditLeaderboard').classList.add('hidden')"
                        class="px-4 py-2 rounded-xl border border-[#C89B6E] text-xs font-bold text-[#6C3B1A]">Batal</button>
                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-[#9ABF17] text-[#FFF8E2] text-xs font-extrabold shadow-[0_3px_0_#587738]">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endif

{{-- TAB 4: PENGATURAN & LINK DOWNLOAD APK --}}
@if ($activeTab === 'apk')
<div class="bg-white rounded-2xl border-2 border-[#E5D5BE] p-6 shadow-sm max-w-3xl space-y-5">
    <div>
        <h2 class="text-lg font-extrabold text-[#6C3B1A]">Pengaturan Download APK Board Game Unity</h2>
        <p class="text-xs text-[#7B563A]">Data ini tampil di halaman publik <a href="{{ route('download') }}" class="underline font-bold">/download</a> dan endpoint <code class="font-mono bg-[#FAF4E8] px-1 rounded">GET /api/app-info</code>.</p>
    </div>

    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-[#6C3B1A] mb-1">Judul Aplikasi *</label>
                <input type="text" name="app_title" required maxlength="100" value="{{ old('app_title', $setting->app_title) }}"
                       class="w-full px-3 py-2 rounded-xl border border-[#C89B6E] text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-[#6C3B1A] mb-1">Subjudul *</label>
                <input type="text" name="app_subtitle" required maxlength="120" value="{{ old('app_subtitle', $setting->app_subtitle) }}"
                       class="w-full px-3 py-2 rounded-xl border border-[#C89B6E] text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-[#6C3B1A] mb-1">Versi APK *</label>
                <input type="text" name="apk_version" required maxlength="30" value="{{ old('apk_version', $setting->apk_version) }}"
                       class="w-full px-3 py-2 rounded-xl border border-[#C89B6E] text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-[#6C3B1A] mb-1">Ukuran File *</label>
                <input type="text" name="apk_file_size" required maxlength="30" value="{{ old('apk_file_size', $setting->apk_file_size) }}"
                       class="w-full px-3 py-2 rounded-xl border border-[#C89B6E] text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-[#6C3B1A] mb-1">Minimum Requirement Android *</label>
            <input type="text" name="unity_min_android" required maxlength="100" value="{{ old('unity_min_android', $setting->unity_min_android) }}"
                   class="w-full px-3 py-2 rounded-xl border border-[#C89B6E] text-sm">
        </div>

        <div>
            <label class="block text-xs font-bold text-[#6C3B1A] mb-1">Link Download APK Eksternal (Google Drive / GitHub Releases / Mediafire)</label>
            <input type="url" name="apk_download_url" maxlength="500" value="{{ old('apk_download_url', $setting->apk_download_url) }}"
                   placeholder="https://github.com/.../HealthAdventure.apk"
                   class="w-full px-3 py-2 rounded-xl border border-[#C89B6E] text-sm">
        </div>

        <div>
            <label class="block text-xs font-bold text-[#6C3B1A] mb-1">Atau Unggah File .APK Langsung ke Server (Opsional)</label>
            <input type="file" name="apk_file" accept=".apk"
                   class="w-full px-3 py-2 rounded-xl border border-dashed border-[#9F754A] bg-[#FAF4E8] text-xs">
            @if ($setting->apk_local_path)
                <p class="text-xs text-emerald-700 font-bold mt-1">File APK tersimpan di server: {{ $setting->apk_local_path }}</p>
            @endif
        </div>

        <div>
            <label class="block text-xs font-bold text-[#6C3B1A] mb-1">Catatan Rilis (Release Notes)</label>
            <textarea name="release_notes" rows="4"
                      class="w-full px-3 py-2 rounded-xl border border-[#C89B6E] text-sm">{{ old('release_notes', $setting->release_notes) }}</textarea>
        </div>

        <button type="submit"
                class="px-6 py-3 rounded-xl bg-[#9ABF17] text-[#FFF8E2] font-extrabold text-sm shadow-[0_4px_0_#587738] hover:brightness-105">
            Simpan Pengaturan APK
        </button>
    </form>
</div>
@endif

{{-- TAB 5: DATA API & PANDUAN POSTMAN / UNITY --}}
@if ($activeTab === 'api-docs')
<div class="space-y-6">
    <div class="bg-white rounded-2xl border-2 border-[#E5D5BE] p-6 shadow-sm space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-extrabold text-[#6C3B1A]">Daftar Endpoint REST API (Standar Modul 13)</h2>
                <p class="text-xs text-[#7B563A]">Gunakan header <code class="font-mono bg-[#FAF4E8] px-1.5 py-0.5 rounded font-bold">Accept: application/json</code> dan Body <code class="font-mono bg-[#FAF4E8] px-1.5 py-0.5 rounded font-bold">raw → JSON</code> di Postman maupun Unity <code class="font-mono">UnityWebRequest</code>.</p>
            </div>
            <button type="button" onclick="testEndpoint('/api/test')"
                    class="px-4 py-2 rounded-xl bg-[#62CAE7] text-[#185A6C] font-extrabold text-xs shadow-[0_3px_0_#185A6C] hover:brightness-105">
                ⚡ Tes GET /api/test Live
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm border-collapse">
                <thead class="bg-[#FFF8E2] text-xs uppercase text-[#7B563A] border-b-2 border-[#E5D5BE]">
                    <tr>
                        <th class="py-3 px-4">Method</th>
                        <th class="py-3 px-4">Endpoint</th>
                        <th class="py-3 px-4">Fungsi</th>
                        <th class="py-3 px-4">Status Code</th>
                        <th class="py-3 px-4 text-right">Coba</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F3E7D7]">
                    @php
                        $endpoints = [
                            ['GET', '/api/test', 'Cek koneksi REST API berjalan', '200 OK', true],
                            ['GET', '/api/app-info', 'Ambil versi & link download APK untuk Unity', '200 OK', true],
                            ['GET / POST', '/api/quiz-categories', 'List & tambah kategori quiz (QuizCategoryResource)', '200 / 201 / 422', true],
                            ['GET / PUT / DELETE', '/api/quiz-categories/{id}', 'Detail, update, hapus kategori (proteksi FK 422)', '200 / 404 / 422', false],
                            ['GET / POST', '/api/quizzes', 'List (filter ?id_category, ?marker_code, ?is_active) & tambah quiz', '200 / 201 / 422', true],
                            ['GET / PUT / DELETE', '/api/quizzes/{id}', 'Detail, update parsial, hapus soal quiz', '200 / 404 / 422', false],
                            ['GET', '/api/quizzes/random', 'Khusus Unity: ambil 1 soal aktif acak (?marker_code / ?id_category)', '200 / 404', true],
                            ['POST', '/api/quizzes/{id}/check-answer', 'Khusus Unity: validasi jawaban ({"answer":"C"}) & hitung poin', '200 / 404 / 422', false],
                            ['GET / POST', '/api/players', 'List & tambah player (PlayerResource)', '200 / 201 / 422', true],
                            ['GET / PUT / DELETE', '/api/players/{id}', 'Detail, update, hapus player (proteksi FK 422)', '200 / 404 / 422', false],
                            ['GET / POST', '/api/leaderboards', 'List (?view=per_player) & kirim skor dari Unity/Postman', '200 / 201 / 422', true],
                            ['GET / PUT / DELETE', '/api/leaderboards/{id}', 'Detail, update, hapus entri skor leaderboard', '200 / 404 / 422', false],
                        ];
                    @endphp
                    @foreach ($endpoints as [$method, $uri, $desc, $codes, $canTest])
                        <tr>
                            <td class="py-3 px-4 font-mono font-bold text-[#185A6C]">{{ $method }}</td>
                            <td class="py-3 px-4 font-mono font-bold text-[#6C3B1A]">{{ $uri }}</td>
                            <td class="py-3 px-4 text-[#5B3318]">{{ $desc }}</td>
                            <td class="py-3 px-4 font-mono text-xs">{{ $codes }}</td>
                            <td class="py-3 px-4 text-right">
                                @if ($canTest)
                                    <button type="button" onclick="testEndpoint('{{ $uri }}')"
                                            class="px-2.5 py-1 rounded-lg bg-[#9ABF17]/20 text-[#587738] text-xs font-bold hover:bg-[#9ABF17]/35">
                                        Preview JSON
                                    </button>
                                @else
                                    <span class="text-xs text-[#9F754A]">Postman</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Live JSON Output Viewer -->
    <div class="bg-[#231710] text-[#FFF8E2] rounded-2xl p-5 space-y-2 border-2 border-[#6C3B1A]">
        <div class="flex items-center justify-between text-xs">
            <span class="font-bold uppercase tracking-wider text-[#E9C39F]">Live JSON Preview: <span id="previewUrl">/api/test</span></span>
            <span id="previewStatus" class="font-mono px-2 py-0.5 rounded bg-[#6C3B1A]">Siap diuji</span>
        </div>
        <pre id="previewOutput" class="text-xs font-mono overflow-x-auto max-h-80 text-emerald-300">Klik "Preview JSON" pada salah satu endpoint GET di atas untuk melihat response JSON Resource.</pre>
    </div>

    <!-- Contoh Body JSON Postman -->
    <div class="grid md:grid-cols-2 gap-4">
        <div class="bg-white rounded-2xl border-2 border-[#E5D5BE] p-5 space-y-2">
            <h3 class="font-extrabold text-sm text-[#6C3B1A]">Contoh Body POST /api/quizzes (Postman)</h3>
            <pre class="bg-[#FAF4E8] p-3 rounded-xl text-xs font-mono overflow-x-auto text-[#3E2210]">{
  "id_category": 1,
  "marker_code": "AR-NUT-99",
  "question": "Buah apa yang kaya kalium dan baik untuk energi?",
  "option_a": "Pisang",
  "option_b": "Keripik",
  "option_c": "Permen",
  "option_d": "Soda",
  "correct_answer": "A",
  "points": 100,
  "explanation": "Pisang mengandung kalium dan karbohidrat alami.",
  "is_active": true
}</pre>
        </div>

        <div class="bg-white rounded-2xl border-2 border-[#E5D5BE] p-5 space-y-2">
            <h3 class="font-extrabold text-sm text-[#6C3B1A]">Contoh Body POST /api/leaderboards (Unity APK)</h3>
            <pre class="bg-[#FAF4E8] p-3 rounded-xl text-xs font-mono overflow-x-auto text-[#3E2210]">{
  "player_name": "Bima Sakti",
  "username": "bima_ar",
  "score": 950,
  "correct_answers": 9,
  "total_questions": 10,
  "play_duration_seconds": 175,
  "game_mode": "AR Board Adventure"
}</pre>
        </div>
    </div>
</div>
@endif

<script>
    function openCategoryEdit(id, name, prefix, desc) {
        const form = document.getElementById('formEditCategory');
        form.action = "{{ url('/admin/categories') }}/" + id;
        document.getElementById('editCatName').value = name;
        document.getElementById('editCatPrefix').value = prefix;
        document.getElementById('editCatDesc').value = desc;
        document.getElementById('modalEditCategory').classList.remove('hidden');
    }

    function openLeaderboardEdit(id, playerId, score, correct, total, duration, mode) {
        const form = document.getElementById('formEditLeaderboard');
        form.action = "{{ url('/admin/leaderboards') }}/" + id;
        document.getElementById('editLbPlayer').value = playerId;
        document.getElementById('editLbScore').value = score;
        document.getElementById('editLbCorrect').value = correct;
        document.getElementById('editLbTotal').value = total;
        document.getElementById('editLbDuration').value = duration;
        document.getElementById('editLbMode').value = mode || 'AR Board Adventure';
        document.getElementById('modalEditLeaderboard').classList.remove('hidden');
    }

    async function testEndpoint(path) {
        const urlEl = document.getElementById('previewUrl');
        const statusEl = document.getElementById('previewStatus');
        const outEl = document.getElementById('previewOutput');
        if (!urlEl || !statusEl || !outEl) return;

        urlEl.textContent = path;
        statusEl.textContent = 'Loading...';
        try {
            const res = await fetch("{{ url('') }}" + path, {
                headers: { 'Accept': 'application/json' }
            });
            statusEl.textContent = 'HTTP ' + res.status;
            const json = await res.json();
            outEl.textContent = JSON.stringify(json, null, 2);
        } catch (err) {
            statusEl.textContent = 'Error';
            outEl.textContent = String(err);
        }
    }
</script>
@endsection
