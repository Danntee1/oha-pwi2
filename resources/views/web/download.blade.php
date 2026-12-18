@extends('layouts.app')

@section('title', 'Download APK — Health Adventure AR')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 pt-8 sm:pt-12 space-y-8">

    <div class="text-center space-y-2">
        <span class="inline-block px-3 py-1 rounded-full bg-[#62CAE7] text-[#185A6C] text-xs font-extrabold uppercase tracking-wider">
            Unity Android Build
        </span>
        <p class="text-sm sm:text-base text-[#5B3318] font-medium">
            Unduh aplikasi Android (.APK) board game AR <strong>{{ $setting->app_title }}</strong> untuk mulai bermain.
        </p>
    </div>

    @if (session('info'))
        <div class="rounded-2xl border-2 border-amber-500 bg-amber-50 p-4 text-sm font-semibold text-amber-900">
            ℹ️ {{ session('info') }}
        </div>
    @endif

    <!-- Scroll Card Download (Sesuai Frame Download Figma: judul & tombol back menempel di border) -->
    <div class="relative pt-6 pb-8">
        <div class="game-parchment relative px-4 pt-10 pb-12 sm:px-10 sm:pt-14 sm:pb-16 space-y-6 sm:space-y-8">
            <h1 class="font-display text-4xl sm:text-6xl text-[#FFF8E2] text-outline-brown absolute -top-6 sm:-top-8 left-1/2 -translate-x-1/2 px-4 tracking-wide whitespace-nowrap">
                download
            </h1>
        <div class="flex flex-col md:flex-row items-center gap-5 sm:gap-6 justify-between bg-[#FFFDF5] rounded-2xl p-4 sm:p-6 border-2 border-[#9F754A]">
            <div class="flex flex-col sm:flex-row items-center text-center sm:text-left gap-4">
                <img src="{{ asset('assets/figma/btn-download.svg') }}" alt="Download Icon" class="w-16 h-[62px] object-contain shrink-0">
                <div>
                    <h2 class="font-display text-3xl text-[#6C3B1A]">{{ $setting->app_title }} APK</h2>
                    <p class="text-sm font-semibold text-[#7B563A]">{{ $setting->app_subtitle }}</p>
                    <div class="flex flex-wrap gap-2 mt-2 text-xs font-bold">
                        <span class="px-2.5 py-0.5 rounded-full bg-[#9ABF17]/20 text-[#587738]">
                            Versi {{ $setting->apk_version }}
                        </span>
                        <span class="px-2.5 py-0.5 rounded-full bg-[#62CAE7]/20 text-[#185A6C]">
                            Ukuran {{ $setting->apk_file_size }}
                        </span>
                        <span class="px-2.5 py-0.5 rounded-full bg-[#A88AED]/20 text-[#65538D]">
                            {{ $setting->unity_min_android }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="w-full md:w-auto flex flex-col items-center gap-2">
                <a href="{{ route('download.apk') }}"
                   class="btn-game w-full md:w-auto px-7 py-4 rounded-2xl bg-[#9ABF17] text-[#FFF8E2] font-display text-2xl tracking-wide text-center shadow-[0_6px_0_#587738] hover:brightness-105">
                    ⬇ Download APK
                </a>
                @if ($hasLocalApk)
                    <span class="text-[11px] font-bold text-[#587738]">File APK tersedia di server lokal</span>
                @elseif (!empty($setting->apk_download_url))
                    <span class="text-[11px] font-bold text-[#185A6C]">Link mirror eksternal aktif</span>
                @else
                    <span class="text-[11px] font-bold text-amber-700">Link/File APK dapat diatur di Admin Panel → Data API</span>
                @endif
            </div>
        </div>

        <!-- Release Notes -->
        <div class="bg-[#FFFDF5] rounded-2xl p-6 border-2 border-[#9F754A] space-y-2">
            <h3 class="font-display text-2xl text-[#6C3B1A]">Catatan Rilis ({{ $setting->apk_version }})</h3>
            <div class="text-sm text-[#5B3318] whitespace-pre-line leading-relaxed">{{ $setting->release_notes ?: 'Build Android board game AR terhubung dengan REST API Laravel.' }}</div>
        </div>

        <!-- Cara Install APK -->
        <div class="space-y-3">
            <h3 class="font-display text-2xl text-[#6C3B1A]">Cara Pemasangan di Android</h3>
            <div class="grid sm:grid-cols-3 gap-4 text-sm">
                <div class="bg-[#FFFDF5] rounded-2xl p-4 border-2 border-[#9F754A] space-y-1">
                    <span class="font-display text-xl text-[#185A6C]">Langkah 1</span>
                    <p class="font-bold text-[#6C3B1A]">Unduh File APK</p>
                    <p class="text-xs text-[#7B563A]">Klik tombol Download APK di atas dari HP Android Anda.</p>
                </div>
                <div class="bg-[#FFFDF5] rounded-2xl p-4 border-2 border-[#9F754A] space-y-1">
                    <span class="font-display text-xl text-[#587738]">Langkah 2</span>
                    <p class="font-bold text-[#6C3B1A]">Izinkan Sumber Tidak Dikenal</p>
                    <p class="text-xs text-[#7B563A]">Aktifkan "Install from Unknown Sources" saat diminta Android.</p>
                </div>
                <div class="bg-[#FFFDF5] rounded-2xl p-4 border-2 border-[#9F754A] space-y-1">
                    <span class="font-display text-xl text-[#65538D]">Langkah 3</span>
                    <p class="font-bold text-[#6C3B1A]">Izinkan Kamera AR</p>
                    <p class="text-xs text-[#7B563A]">Buka aplikasi Health Adventure, beri izin kamera untuk scan marker AR.</p>
                </div>
            </div>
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
