@extends('layouts.app')

@section('title', 'Guide Bermain — Health Adventure AR')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 pt-8 sm:pt-12 space-y-10">

    <div class="text-center space-y-2">
        <span class="inline-block px-3 py-1 rounded-full bg-[#A88AED] text-[#FFF8E2] text-xs font-extrabold uppercase tracking-wider">
            Panduan Permainan
        </span>
        <p class="text-sm sm:text-base text-[#5B3318] font-medium">
            Ikuti panduan berikut untuk memainkan board game fisik dan aplikasi AR <strong>Health Adventure</strong>.
        </p>
    </div>

    <!-- Scroll Card Panduan Bermain (Sesuai Frame Guide Figma: judul & tombol back menempel di border) -->
    <div class="relative pt-6 pb-8">
        <div class="game-parchment relative px-4 pt-10 pb-12 sm:px-10 sm:pt-14 sm:pb-16 space-y-6 sm:space-y-8">
            <h1 class="font-display text-4xl sm:text-6xl text-[#FFF8E2] text-outline-brown absolute -top-6 sm:-top-8 left-1/2 -translate-x-1/2 px-4 tracking-wide whitespace-nowrap">
                guide
            </h1>
        <div class="grid md:grid-cols-2 gap-4 sm:gap-6">
            <div class="bg-[#FFFDF5] rounded-2xl p-4 sm:p-6 border-2 border-[#9F754A] flex gap-3 sm:gap-4 items-start">
                <img src="{{ asset('assets/figma/btn-dice.svg') }}" alt="Roll Dice" class="w-14 h-[54px] object-contain shrink-0">
                <div>
                    <span class="text-xs font-extrabold uppercase text-[#185A6C]">Langkah 1</span>
                    <h2 class="font-display text-2xl text-[#6C3B1A]">Roll Dice &amp; Jalankan Pion</h2>
                    <p class="text-sm text-[#5B3318] mt-1 leading-relaxed">
                        Siapkan papan board game fisik. Pemain menekan tombol <strong>Roll Dice</strong> di aplikasi Unity
                        atau melempar dadu fisik untuk menentukan jumlah langkah pion pada petak board.
                    </p>
                </div>
            </div>

            <div class="bg-[#FFFDF5] rounded-2xl p-6 border-2 border-[#9F754A] flex gap-4 items-start">
                <img src="{{ asset('assets/figma/btn-scan.svg') }}" alt="Scan Marker" class="w-14 h-[54px] object-contain shrink-0">
                <div>
                    <span class="text-xs font-extrabold uppercase text-[#65538D]">Langkah 2</span>
                    <h2 class="font-display text-2xl text-[#6C3B1A]">Scan Marker AR</h2>
                    <p class="text-sm text-[#5B3318] mt-1 leading-relaxed">
                        Saat berhenti di petak bertanda Quiz AR, tekan tombol <strong>Scan</strong> dan arahkan kamera HP
                        ke kotak scanner (<em>"Scan the Marker for Question"</em>) hingga objek/pertanyaan AR muncul.
                    </p>
                </div>
            </div>

            <div class="bg-[#FFFDF5] rounded-2xl p-6 border-2 border-[#9F754A] flex gap-4 items-start">
                <img src="{{ asset('assets/figma/icon-qr.svg') }}" alt="Quiz AR" class="w-14 h-14 p-2 rounded-2xl bg-[#6C3B1A] object-contain shrink-0">
                <div>
                    <span class="text-xs font-extrabold uppercase text-[#587738]">Langkah 3</span>
                    <h2 class="font-display text-2xl text-[#6C3B1A]">Jawab Question! (Q&amp;A)</h2>
                    <p class="text-sm text-[#5B3318] mt-1 leading-relaxed">
                        Aplikasi mengambil soal pilihan ganda (A, B, C, D) secara real-time dari server Laravel
                        berdasarkan kode marker AR. Jawaban benar akan menambah poin pemain.
                    </p>
                </div>
            </div>

            <div class="bg-[#FFFDF5] rounded-2xl p-6 border-2 border-[#9F754A] flex gap-4 items-start">
                <div class="w-14 h-14 rounded-2xl bg-[#9ABF17] border-2 border-[#587738] flex items-center justify-center text-3xl shrink-0">
                    🏆
                </div>
                <div>
                    <span class="text-xs font-extrabold uppercase text-[#587738]">Langkah 4</span>
                    <h2 class="font-display text-2xl text-[#6C3B1A]">Kirim Skor ke Leaderboard</h2>
                    <p class="text-sm text-[#5B3318] mt-1 leading-relaxed">
                        Setelah permainan selesai, APK Unity mengirim skor, jumlah jawaban benar, dan durasi main
                        ke API Leaderboard sehingga peringkat langsung tampil di halaman <a href="{{ route('leaderboard') }}" class="underline font-bold">Leaderboard Web</a>.
                    </p>
                </div>
            </div>
        </div>

        <!-- Daftar Kategori & Kode Marker AR Aktif -->
        <div class="bg-[#FFFDF5] rounded-2xl p-6 border-2 border-[#9F754A] space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h3 class="font-display text-2xl text-[#6C3B1A]">Kategori &amp; Marker AR Tersedia</h3>
                <span class="text-xs font-bold text-[#7B563A]">Dikelola lewat Admin Panel → Input Quiz Q&amp;A</span>
            </div>

            <div class="grid sm:grid-cols-2 gap-3">
                @foreach ($categories as $cat)
                    <div class="rounded-xl p-4 bg-[#FFF8E2] border border-[#9F754A]/60 flex items-start justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded bg-[#6C3B1A] text-[#FFF8E2] font-mono text-xs font-bold">
                                    AR-{{ $cat->marker_prefix ?: 'GEN' }}-*
                                </span>
                                <h4 class="font-bold text-sm text-[#6C3B1A]">{{ $cat->category_name }}</h4>
                            </div>
                            <p class="text-xs text-[#7B563A] mt-1">{{ $cat->description }}</p>
                        </div>
                        <span class="shrink-0 px-2.5 py-1 rounded-lg bg-[#9ABF17]/20 text-[#587738] text-xs font-extrabold">
                            {{ $cat->quizzes_count }} Soal
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

            <div class="flex justify-center pt-2">
                <a href="{{ route('download') }}"
                   class="btn-game px-6 py-3 rounded-2xl bg-[#62CAE7] text-[#185A6C] font-display text-xl shadow-[0_4px_0_#185A6C]">
                    Download APK →
                </a>
            </div>
        </div>

        <div class="flex justify-center -mt-9 relative z-10">
            <a href="{{ route('landing') }}" title="Kembali ke Home" class="btn-game inline-flex items-center justify-center">
                <img src="{{ asset('assets/figma/btn-back.svg') }}" alt="Kembali ke Home" class="w-16 h-[61px] object-contain drop-shadow-md">
            </a>
        </div>
    </div>

</div>
@endsection
