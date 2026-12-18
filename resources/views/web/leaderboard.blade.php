@extends('layouts.app')

@section('title', 'Leaderboard Per Player — Health Adventure AR')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 pt-8 sm:pt-12 space-y-10">

    <!-- Header Leaderboard -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <span class="inline-block px-3 py-1 rounded-full bg-[#62CAE7] text-[#185A6C] text-xs font-extrabold uppercase tracking-wider mb-2">
                Peringkat Pemain
            </span>
            <h1 class="font-display text-4xl sm:text-5xl text-[#FFF8E2] text-outline-brown">
                Leaderboard Per Player
            </h1>
            <p class="text-sm sm:text-base text-[#5B3318] font-medium mt-1">
                Menampilkan skor tertinggi masing-masing pemain yang terhubung langsung dengan REST API Unity APK.
            </p>
        </div>

        <form method="GET" action="{{ route('leaderboard') }}" class="w-full md:w-auto flex flex-wrap sm:flex-nowrap items-center gap-2">
            <input
                type="text"
                name="search"
                value="{{ $search }}"
                placeholder="Cari nama atau username..."
                class="flex-1 min-w-0 sm:w-60 px-4 py-2.5 rounded-xl border-2 border-[#9F754A] bg-[#FFFDF5] text-sm font-medium focus:outline-none focus:ring-2 focus:ring-[#62CAE7]"
            >
            <button type="submit"
                    class="px-4 py-2.5 rounded-xl bg-[#9ABF17] text-[#FFF8E2] font-bold text-sm shadow-[0_3px_0_#587738] hover:brightness-105 shrink-0">
                Cari
            </button>
            @if ($search !== '')
                <a href="{{ route('leaderboard') }}"
                   class="px-3 py-2.5 rounded-xl bg-[#E25B5B] text-white font-bold text-sm shadow-[0_3px_0_#8A2B2B] shrink-0">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Top 3 Podium -->
    @if ($playersRank->count() > 0 && $search === '')
        <div class="grid md:grid-cols-3 gap-5">
            @foreach ($playersRank->take(3) as $index => $top)
                @php
                    $styles = [
                        0 => ['bg' => 'bg-gradient-to-b from-amber-100 to-amber-50 border-amber-500', 'medal' => '🥇 Rank #1'],
                        1 => ['bg' => 'bg-gradient-to-b from-slate-100 to-white border-slate-400', 'medal' => '🥈 Rank #2'],
                        2 => ['bg' => 'bg-gradient-to-b from-orange-100 to-orange-50 border-orange-400', 'medal' => '🥉 Rank #3'],
                    ];
                @endphp
                <div class="rounded-3xl border-4 {{ $styles[$index]['bg'] }} p-6 shadow-[0_6px_0_#6C3B1A] space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="font-display text-2xl text-[#6C3B1A]">{{ $styles[$index]['medal'] }}</span>
                        <span class="px-2.5 py-1 rounded-full bg-[#6C3B1A] text-[#FFF8E2] text-xs font-bold uppercase">
                            {{ $top->avatar_badge }}
                        </span>
                    </div>
                    <div>
                        <h2 class="font-display text-3xl text-[#6C3B1A]">{{ $top->player_name }}</h2>
                        <p class="text-xs font-semibold text-[#7B563A]">&#64;{{ $top->username }}</p>
                    </div>
                    <div class="grid grid-cols-3 gap-2 pt-3 border-t border-[#9F754A]/30 text-center">
                        <div>
                            <p class="text-[11px] uppercase font-bold text-[#7B563A]">Best Score</p>
                            <p class="font-display text-2xl text-[#587738]">{{ number_format($top->best_score, 0, ',', '.') }}</p>
                        </div>
                        <div>
                            <p class="text-[11px] uppercase font-bold text-[#7B563A]">Akurasi</p>
                            <p class="font-bold text-sm text-[#6C3B1A] mt-1">{{ $top->accuracy }}%</p>
                        </div>
                        <div>
                            <p class="text-[11px] uppercase font-bold text-[#7B563A]">Main</p>
                            <p class="font-bold text-sm text-[#6C3B1A] mt-1">{{ $top->total_matches }}x</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <!-- Tabel Leaderboard Lengkap Per Player -->
    <section class="game-card overflow-hidden">
        <div class="px-4 sm:px-6 py-4 bg-[#F4D8B8] border-b-4 border-[#9F754A] flex flex-wrap items-center justify-between gap-2">
            <h2 class="font-display text-2xl text-[#6C3B1A]">Klasemen Seluruh Player</h2>
            <span class="text-[11px] sm:text-xs font-bold text-[#6C3B1A] bg-[#FFFDF5] px-3 py-1 rounded-full border border-[#9F754A] break-all">
                Total Player: {{ $playersRank->count() }} • API: GET /api/leaderboards?view=per_player
            </span>
        </div>

        <!-- Tampilan Kartu Khusus Mobile (< md) -->
        <div class="md:hidden divide-y divide-[#EFE2CE]">
            @forelse ($playersRank as $idx => $player)
                <div class="p-4 space-y-2.5">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="w-9 h-9 rounded-xl bg-[#F4D8B8] border-2 border-[#9F754A] flex items-center justify-center font-display text-lg text-[#6C3B1A] shrink-0">
                                #{{ $idx + 1 }}
                            </span>
                            <div class="min-w-0">
                                <p class="font-bold text-[#6C3B1A] truncate">{{ $player->player_name }}</p>
                                <p class="text-xs text-[#7B563A] truncate">&#64;{{ $player->username }} • <span class="uppercase">{{ $player->avatar_badge }}</span></p>
                            </div>
                        </div>
                        <div class="text-right shrink-0">
                            <p class="font-display text-2xl text-[#587738] leading-none">{{ number_format($player->best_score, 0, ',', '.') }}</p>
                            <p class="text-[10px] font-bold uppercase text-[#7B563A] mt-0.5">Best Score</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-3 gap-2 pt-1 text-center text-xs">
                        <div class="rounded-xl bg-[#FFF8E2] py-1.5 px-2 border border-[#E5D5BE]">
                            <span class="block text-[10px] font-bold text-[#7B563A]">Akurasi</span>
                            <span class="font-bold text-[#185A6C]">{{ $player->accuracy }}%</span>
                        </div>
                        <div class="rounded-xl bg-[#FFF8E2] py-1.5 px-2 border border-[#E5D5BE]">
                            <span class="block text-[10px] font-bold text-[#7B563A]">Durasi</span>
                            <span class="font-mono font-bold text-[#6C3B1A]">{{ $player->duration_formatted }}</span>
                        </div>
                        <div class="rounded-xl bg-[#FFF8E2] py-1.5 px-2 border border-[#E5D5BE]">
                            <span class="block text-[10px] font-bold text-[#7B563A]">Main</span>
                            <span class="font-bold text-[#6C3B1A]">{{ $player->total_matches }}x</span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="py-10 px-4 text-center text-sm text-[#7B563A]">
                    Tidak ada data player yang cocok dengan pencarian Anda.
                </div>
            @endforelse
        </div>

        <!-- Tampilan Tabel Desktop (>= md) -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#FFF8E2] text-xs uppercase tracking-wider text-[#7B563A] border-b-2 border-[#E5D5BE]">
                        <th class="py-3.5 px-5">Peringkat</th>
                        <th class="py-3.5 px-5">Player</th>
                        <th class="py-3.5 px-5 text-right">Skor Terbaik</th>
                        <th class="py-3.5 px-5 text-right">Rata-rata</th>
                        <th class="py-3.5 px-5 text-center">Akurasi Quiz</th>
                        <th class="py-3.5 px-5 text-center">Durasi</th>
                        <th class="py-3.5 px-5 text-center">Total Main</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EFE2CE] text-sm">
                    @forelse ($playersRank as $idx => $player)
                        <tr class="hover:bg-[#FFF8E2]/60 transition">
                            <td class="py-3.5 px-5 font-display text-xl text-[#6C3B1A]">
                                #{{ $idx + 1 }}
                            </td>
                            <td class="py-3.5 px-5">
                                <p class="font-bold text-[#6C3B1A]">{{ $player->player_name }}</p>
                                <p class="text-xs text-[#7B563A]">&#64;{{ $player->username }} • <span class="uppercase">{{ $player->avatar_badge }}</span></p>
                            </td>
                            <td class="py-3.5 px-5 text-right font-display text-2xl text-[#587738]">
                                {{ number_format($player->best_score, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-5 text-right font-semibold text-[#7B563A]">
                                {{ number_format($player->avg_score, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-5 text-center">
                                <span class="inline-block px-2.5 py-1 rounded-full text-xs font-bold bg-[#62CAE7]/25 text-[#185A6C]">
                                    {{ $player->accuracy }}% ({{ $player->correct_answers }}/{{ $player->total_questions }})
                                </span>
                            </td>
                            <td class="py-3.5 px-5 text-center font-mono text-xs font-bold text-[#6C3B1A]">
                                {{ $player->duration_formatted }}
                            </td>
                            <td class="py-3.5 px-5 text-center font-bold text-[#6C3B1A]">
                                {{ $player->total_matches }}x
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center text-[#7B563A]">
                                Tidak ada data player yang cocok dengan pencarian Anda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <!-- Aktivitas Pertandingan Terbaru -->
    <section class="game-parchment p-6 space-y-4">
        <h2 class="font-display text-2xl text-[#6C3B1A]">Riwayat Skor Terbaru dari Unity</h2>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-3">
            @forelse ($recentMatches as $match)
                <div class="bg-[#FFFDF5] rounded-2xl p-4 border-2 border-[#9F754A] space-y-1">
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-sm text-[#6C3B1A]">{{ $match->player?->player_name ?? 'Player' }}</span>
                        <span class="font-display text-lg text-[#587738]">{{ $match->score }} pts</span>
                    </div>
                    <p class="text-xs text-[#7B563A]">
                        Benar {{ $match->correct_answers }}/{{ $match->total_questions }} • {{ $match->game_mode }}
                    </p>
                    <p class="text-[11px] text-[#9F754A]">{{ $match->played_at?->diffForHumans() }}</p>
                </div>
            @empty
                <p class="text-sm text-[#7B563A]">Belum ada riwayat pertandingan.</p>
            @endforelse
        </div>
    </section>

</div>
@endsection
