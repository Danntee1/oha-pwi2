<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel — Health Adventure AR')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Darumadrop+One&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif

    <style>
        body {
            background-color: #FAF4E8;
            color: #3E2210;
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
        }
        .font-display {
            font-family: 'Darumadrop One', cursive;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col lg:flex-row">
    <!-- Sidebar / Mobile Topbar -->
    <aside class="w-full lg:w-64 bg-[#6C3B1A] text-[#FFF8E2] flex flex-col shrink-0 border-b-4 lg:border-b-0 lg:border-r-4 border-[#9F754A]">
        <div class="p-4 sm:p-5 flex items-center justify-between gap-3 border-b border-[#9F754A]/40">
            <div class="flex items-center gap-3 min-w-0">
                <img src="{{ asset('assets/figma/logo-health-adventure.png') }}" alt="Health Adventure" class="h-9 sm:h-10 w-auto object-contain shrink-0">
                <div class="min-w-0">
                    <p class="font-display text-lg leading-none truncate">Health Adventure</p>
                    <p class="text-[11px] text-[#E9C39F] font-semibold mt-1 uppercase tracking-wider">Admin Panel</p>
                </div>
            </div>
            @auth
            <form method="POST" action="{{ route('admin.logout') }}" class="lg:hidden shrink-0">
                @csrf
                <button type="submit" class="px-3 py-1.5 rounded-lg bg-[#E25B5B] hover:bg-[#c94a4a] text-white text-xs font-bold transition">
                    Keluar
                </button>
            </form>
            @endauth
        </div>

        <nav class="p-3 sm:p-4 flex lg:flex-col gap-2 overflow-x-auto flex-1">
            <a href="{{ route('admin.dashboard') }}"
               class="px-3.5 py-2 sm:px-4 sm:py-2.5 rounded-xl font-bold text-xs sm:text-sm flex items-center gap-2 whitespace-nowrap shrink-0 transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#9ABF17] text-[#FFF8E2] shadow-[0_3px_0_#587738]' : 'hover:bg-[#824B24] text-[#FFF8E2]' }}">
                <span>📊</span>
                <span>Data API &amp; CRUD</span>
            </a>

            <a href="{{ route('admin.quizzes.index') }}"
               class="px-3.5 py-2 sm:px-4 sm:py-2.5 rounded-xl font-bold text-xs sm:text-sm flex items-center gap-2 whitespace-nowrap shrink-0 transition {{ request()->routeIs('admin.quizzes.*') ? 'bg-[#62CAE7] text-[#185A6C] shadow-[0_3px_0_#185A6C]' : 'hover:bg-[#824B24] text-[#FFF8E2]' }}">
                <span>❓</span>
                <span>Input Quiz Q&amp;A</span>
            </a>

            <a href="{{ route('admin.dashboard', ['tab' => 'api-docs']) }}"
               class="px-3.5 py-2 sm:px-4 sm:py-2.5 rounded-xl font-bold text-xs sm:text-sm flex items-center gap-2 whitespace-nowrap shrink-0 transition hover:bg-[#824B24] text-[#E9C39F]">
                <span>🔌</span>
                <span>Postman &amp; Unity API</span>
            </a>

            <div class="hidden lg:block my-2 border-t border-[#9F754A]/40"></div>

            <a href="{{ route('landing') }}"
               class="px-3.5 py-2 sm:px-4 sm:py-2.5 rounded-xl font-semibold text-xs sm:text-sm flex items-center gap-2 whitespace-nowrap shrink-0 hover:bg-[#824B24] text-[#FFF8E2]/90">
                <span>🌐</span>
                <span>Lihat Web Publik</span>
            </a>
        </nav>

        @auth
        <div class="hidden lg:flex p-4 border-t border-[#9F754A]/40 items-center justify-between gap-2 bg-[#582E12]">
            <div class="min-w-0">
                <p class="text-xs font-bold truncate">{{ auth()->user()->name }}</p>
                <p class="text-[11px] text-[#E9C39F] truncate">{{ auth()->user()->email }}</p>
            </div>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="px-3 py-1.5 rounded-lg bg-[#E25B5B] hover:bg-[#c94a4a] text-white text-xs font-bold transition">
                    Keluar
                </button>
            </form>
        </div>
        @endauth
    </aside>

    <!-- Main Content -->
    <div class="flex-1 min-w-0 flex flex-col">
        <header class="bg-white border-b border-[#E5D5BE] px-4 sm:px-6 py-3.5 sm:py-4 flex flex-wrap items-center justify-between gap-3">
            <div class="min-w-0">
                <h1 class="text-lg sm:text-xl font-extrabold text-[#6C3B1A]">@yield('page_title', 'Dashboard Admin')</h1>
                <p class="text-xs text-[#7B563A]">@yield('page_subtitle', 'Kelola data REST API untuk Unity APK & Postman')</p>
            </div>
            <div class="flex items-center gap-2 text-xs max-w-full">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 font-bold break-all">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse shrink-0"></span>
                    API Base: {{ url('/api') }}
                </span>
            </div>
        </header>

        <div class="p-4 sm:p-6 flex-1 space-y-5 sm:space-y-6">
            @if (session('success'))
                <div class="rounded-xl border-2 border-emerald-500 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-900">
                    ✅ {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="rounded-xl border-2 border-red-400 bg-red-50 px-4 py-3 text-sm font-semibold text-red-900">
                    ⚠️ {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-xl border-2 border-amber-400 bg-amber-50 px-4 py-3 text-sm text-amber-900">
                    <p class="font-bold mb-1">Periksa kembali input Anda:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </div>
</body>
</html>
