@extends('layouts.app')

@section('title', 'Health Adventure — AR-Based Boardgame')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 pt-6 sm:pt-12 space-y-10 sm:space-y-14">

    <!-- HERO SECTION (Terinspirasi Main Menu Figma) -->
    <section class="game-card p-4 sm:p-10 relative overflow-hidden">
        <div class="grid lg:grid-cols-12 gap-6 sm:gap-8 items-center">
            <div class="lg:col-span-7 space-y-5 sm:space-y-6 text-center lg:text-left">
                <span class="inline-flex items-center gap-2 px-3 sm:px-4 py-1.5 rounded-full bg-[#F4D8B8] border-2 border-[#9F754A] text-[11px] sm:text-xs font-extrabold uppercase tracking-wider text-[#6C3B1A]">
                    <span>🎲</span> Unity AR Board Game • Laravel REST API
                </span>

                <div class="flex justify-center lg:justify-start">
                    <img
                        src="{{ asset('assets/figma/logo-health-adventure.png') }}"
                        alt="Health Adventure AR-Based Boardgame"
                        class="max-w-[260px] sm:max-w-[400px] w-full h-auto object-contain drop-shadow"
                    >
                </div>

                <p class="text-sm sm:text-lg text-[#5B3318] font-medium leading-relaxed max-w-2xl mx-auto lg:mx-0">
                    Petualangan board game edukasi kesehatan berbasis <strong>Augmented Reality (Unity APK)</strong>.
                    Lempar dadu, scan marker AR di papan permainan, jawab tantangan <strong>Quiz Q&amp;A Kesehatan</strong>,
                    dan kejar peringkat teratas di <strong>Leaderboard</strong>!
                </p>

                <!-- 3 Tombol Aksi Heksagonal di atas Bukit Cokelat ala Figma Main Menu (selalu 1 baris rapi di HP) -->
                <div class="pt-2 sm:pt-4">
                    <div class="relative rounded-3xl bg-[#FFF8E2] border-2 border-[#9F754A]/60 pt-4 sm:pt-5 overflow-hidden">
                        <div class="relative z-10 px-2 sm:px-6 pb-4 sm:pb-5 pt-2 grid grid-cols-3 items-end gap-2 sm:gap-8">
                            <a href="{{ route('download') }}" class="btn-game flex flex-col items-center gap-1 group">
                                <div class="relative w-14 h-[53px] sm:w-[76px] sm:h-[73px] flex items-center justify-center">
                                    <img src="{{ asset('assets/figma/hex-rim.svg') }}" alt="" class="absolute inset-0 w-full h-full object-contain">
                                    <img src="{{ asset('assets/figma/btn-download.svg') }}" alt="Download APK" class="relative w-[48px] h-[46px] sm:w-[66px] sm:h-[63px] object-contain">
                                </div>
                                <span class="font-display text-base sm:text-xl text-[#FFF8E2] text-outline-brown group-hover:text-[#62CAE7]">download</span>
                            </a>

                            <a href="{{ route('leaderboard') }}" class="btn-game flex flex-col items-center gap-1 group -translate-y-1.5 sm:-translate-y-2">
                                <div class="relative w-16 h-[62px] sm:w-[96px] sm:h-[92px] flex items-center justify-center">
                                    <img src="{{ asset('assets/figma/hex-rim.svg') }}" alt="" class="absolute inset-0 w-full h-full object-contain">
                                    <img src="{{ asset('assets/figma/btn-play.svg') }}" alt="Leaderboard" class="relative w-[56px] h-[54px] sm:w-[84px] sm:h-[81px] object-contain">
                                </div>
                                <span class="font-display text-lg sm:text-2xl text-[#FFF8E2] text-outline-brown group-hover:text-[#9ABF17] leading-none">leaderboard</span>
                            </a>

                            <a href="{{ route('guide') }}" class="btn-game flex flex-col items-center gap-1 group">
                                <div class="relative w-14 h-[53px] sm:w-[76px] sm:h-[73px] flex items-center justify-center">
                                    <img src="{{ asset('assets/figma/hex-rim.svg') }}" alt="" class="absolute inset-0 w-full h-full object-contain">
                                    <img src="{{ asset('assets/figma/btn-guide.svg') }}" alt="Guide" class="relative w-[48px] h-[46px] sm:w-[66px] sm:h-[63px] object-contain">
                                </div>
                                <span class="font-display text-base sm:text-xl text-[#FFF8E2] text-outline-brown group-hover:text-[#62CAE7]">guide</span>
                            </a>
                        </div>
                        <div class="absolute inset-x-0 bottom-0 h-16 sm:h-20 bg-[#6C3B1A] border-t-[6px] border-[#9F754A] rounded-t-[100%]"></div>
                    </div>
                </div>
            </div>

            <!-- Kartu Preview Mode Game AR -->
            <div class="lg:col-span-5">
                <div class="game-parchment p-4 sm:p-6 space-y-4 sm:space-y-5">
                    <div class="flex items-center justify-between">
                        <span class="font-display text-xl sm:text-2xl text-[#FFF8E2] text-outline-brown">Game Flow</span>
                        <span class="px-3 py-1 rounded-full bg-[#6C3B1A] text-[#FFF8E2] text-xs font-bold">
                            {{ $setting->apk_version }}
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-3 sm:gap-4">
                        <div class="bg-[#FFFDF5] rounded-2xl p-4 border-2 border-[#9F754A] text-center space-y-2">
                            <img src="{{ asset('assets/figma/btn-dice.svg') }}" alt="Roll Dice" class="w-12 h-[46px] mx-auto object-contain">
                            <p class="font-display text-lg text-[#6C3B1A]">1. Roll Dice</p>
                            <p class="text-xs text-[#7B563A]">Kocok dadu &amp; jalankan pion di papan</p>
                        </div>
                        <div class="bg-[#FFFDF5] rounded-2xl p-4 border-2 border-[#9F754A] text-center space-y-2">
                            <img src="{{ asset('assets/figma/btn-scan.svg') }}" alt="Scan AR" class="w-12 h-[46px] mx-auto object-contain">
                            <p class="font-display text-lg text-[#6C3B1A]">2. Scan AR</p>
                            <p class="text-xs text-[#7B563A]">Arahkan kamera ke kartu marker AR</p>
                        </div>
                        <div class="bg-[#FFFDF5] rounded-2xl p-4 border-2 border-[#9F754A] text-center space-y-2">
                            <div class="w-12 h-12 mx-auto rounded-2xl bg-[#9ABF17] border-2 border-[#587738] flex items-center justify-center font-display text-2xl text-[#FFF8E2]">
                                Q!
                            </div>
                            <p class="font-display text-lg text-[#6C3B1A]">3. Jawab Quiz</p>
                            <p class="text-xs text-[#7B563A]">Soal diambil live dari API Laravel</p>
                        </div>
                        <div class="bg-[#FFFDF5] rounded-2xl p-4 border-2 border-[#9F754A] text-center space-y-2">
                            <div class="w-12 h-12 mx-auto rounded-2xl bg-[#A88AED] border-2 border-[#65538D] flex items-center justify-center text-2xl">
                                🏆
                            </div>
                            <p class="font-display text-lg text-[#6C3B1A]">4. Skor Naik</p>
                            <p class="text-xs text-[#7B563A]">Skor otomatis masuk Leaderboard</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- STATISTIK RINGKAS -->
    <section class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="game-card p-5 text-center">
            <p class="text-xs font-extrabold uppercase tracking-wider text-[#9F754A]">Soal Quiz Aktif</p>
            <p class="font-display text-4xl text-[#6C3B1A] mt-1">{{ $stats['total_quizzes'] }}</p>
        </div>
        <div class="game-card p-5 text-center">
            <p class="text-xs font-extrabold uppercase tracking-wider text-[#9F754A]">Kategori Marker</p>
            <p class="font-display text-4xl text-[#6C3B1A] mt-1">{{ $stats['total_categories'] }}</p>
        </div>
        <div class="game-card p-5 text-center">
            <p class="text-xs font-extrabold uppercase tracking-wider text-[#9F754A]">Player Terdaftar</p>
            <p class="font-display text-4xl text-[#6C3B1A] mt-1">{{ $stats['total_players'] }}</p>
        </div>
        <div class="game-card p-5 text-center">
            <p class="text-xs font-extrabold uppercase tracking-wider text-[#9F754A]">Sesi Tersimpan</p>
            <p class="font-display text-4xl text-[#6C3B1A] mt-1">{{ $stats['total_matches'] }}</p>
        </div>
    </section>

    <!-- PREVIEW TOP 3 LEADERBOARD PER PLAYER -->
    <section class="game-card p-6 sm:p-8 space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="font-display text-3xl text-[#6C3B1A]">Top 3 Player Leaderboard</h2>
                <p class="text-sm text-[#7B563A]">Peringkat skor tertinggi yang disinkronkan dari game Unity AR</p>
            </div>
            <a href="{{ route('leaderboard') }}"
               class="px-5 py-2.5 rounded-xl bg-[#62CAE7] text-[#185A6C] font-extrabold text-sm shadow-[0_4px_0_#185A6C] hover:brightness-105 transition">
                Lihat Semua Leaderboard →
            </a>
        </div>

        @if ($topPlayers->isEmpty())
            <div class="rounded-2xl bg-[#FFF8E2] border-2 border-dashed border-[#9F754A] p-8 text-center text-sm text-[#7B563A]">
                Belum ada skor leaderboard yang tercatat. Mainkan game atau kirim data lewat API Postman!
            </div>
        @else
            <div class="grid md:grid-cols-3 gap-5">
                @foreach ($topPlayers as $idx => $player)
                    @php
                        $medals = ['🥇', '🥈', '🥉'];
                        $badgeBg = ['bg-amber-100 border-amber-400', 'bg-slate-100 border-slate-300', 'bg-orange-100 border-orange-300'];
                    @endphp
                    <div class="rounded-2xl p-5 border-2 {{ $badgeBg[$idx] ?? 'bg-[#FFF8E2] border-[#9F754A]' }} flex flex-col justify-between gap-3">
                        <div class="flex items-center justify-between">
                            <span class="text-3xl">{{ $medals[$idx] ?? '🏅' }}</span>
                            <span class="px-2.5 py-0.5 rounded-full bg-[#6C3B1A] text-[#FFF8E2] text-xs font-bold uppercase">
                                #{{ $idx + 1 }} • {{ $player->avatar_badge }}
                            </span>
                        </div>
                        <div>
                            <h3 class="font-display text-2xl text-[#6C3B1A]">{{ $player->player_name }}</h3>
                            <p class="text-xs text-[#7B563A] font-semibold">&#64;{{ $player->username }}</p>
                        </div>
                        <div class="pt-3 border-t border-[#9F754A]/30 flex items-center justify-between">
                            <div>
                                <p class="text-[11px] uppercase font-bold text-[#7B563A]">Skor Terbaik</p>
                                <p class="font-display text-3xl text-[#587738]">{{ number_format($player->best_score, 0, ',', '.') }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-[11px] uppercase font-bold text-[#7B563A]">Akurasi</p>
                                <p class="font-bold text-sm text-[#6C3B1A]">{{ $player->accuracy }}%</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    <!-- CREDITS DEVELOPED BY (Sesuai Splash Screen - 3 Figma) -->
    <section class="game-parchment p-6 sm:p-8 text-center space-y-5">
        <p class="font-display text-xl text-[#6C3B1A]">Developed by</p>
        <div class="flex flex-wrap justify-center gap-3">
            @foreach ($teamMembers as $member)
                <span class="px-5 py-2 rounded-2xl bg-[#FFFDF5] border-2 border-[#9F754A] shadow-[0_3px_0_#6C3B1A] font-display text-2xl text-[#6C3B1A]">
                    {{ $member }}
                </span>
            @endforeach
        </div>
    </section>

</div>
@endsection
