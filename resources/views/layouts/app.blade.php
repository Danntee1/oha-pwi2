<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Health Adventure — AR-Based Boardgame')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Darumadrop+One&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            cream: '#FFF8E2',
                            parchment: '#E9C39F',
                            brown: {
                                DEFAULT: '#6C3B1A',
                                mid: '#9F754A',
                                soft: '#C89B6E',
                            },
                            adventure: {
                                green: '#9ABF17',
                                greenDark: '#587738',
                                blue: '#62CAE7',
                                blueDark: '#185A6C',
                                purple: '#A88AED',
                                purpleDark: '#65538D',
                                red: '#E25B5B',
                                redDark: '#8A2B2B',
                            }
                        },
                        fontFamily: {
                            display: ['"Darumadrop One"', 'cursive'],
                            sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        }
                    }
                }
            }
        </script>
    @endif

    <style>
        body {
            background-color: #FFF8E2;
            background-image: url("{{ asset('assets/figma/health-pattern.svg') }}");
            background-repeat: repeat;
            background-size: 180px 180px;
            color: #6C3B1A;
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
        }
        .font-display {
            font-family: 'Darumadrop One', cursive;
        }
        .text-outline-brown {
            text-shadow:
                -2px -2px 0 #6C3B1A,
                 2px -2px 0 #6C3B1A,
                -2px  2px 0 #6C3B1A,
                 2px  2px 0 #6C3B1A,
                 0px  4px 0 #4B2811;
        }
        .game-card {
            background: #FFFDF5;
            border: 4px solid #9F754A;
            box-shadow: 0 8px 0 #6C3B1A;
            border-radius: 24px;
        }
        .game-parchment {
            background: #F4D8B8;
            border: 4px solid #9F754A;
            box-shadow: 0 8px 0 #6C3B1A;
            border-radius: 24px;
        }
        .btn-game {
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .btn-game:hover {
            transform: translateY(-2px);
        }
        .btn-game:active {
            transform: translateY(2px);
        }
    </style>
</head>
<body class="min-h-screen flex flex-col antialiased">
    <!-- Top Navigation Bar (Responsif Mobile & Desktop) -->
    <header class="sticky top-0 z-40 bg-[#6C3B1A] text-[#FFF8E2] border-b-4 border-[#9F754A] shadow-md">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="min-h-16 py-2 flex items-center justify-between gap-3">
                <a href="{{ route('landing') }}" class="flex items-center gap-2.5 sm:gap-3 group min-w-0">
                    <img
                        src="{{ asset('assets/figma/logo-health-adventure.png') }}"
                        alt="Health Adventure Logo"
                        class="h-9 sm:h-10 w-auto object-contain drop-shadow shrink-0"
                    >
                    <div class="leading-tight min-w-0">
                        <span class="font-display text-lg sm:text-xl tracking-wide text-[#FFF8E2] block truncate">Health Adventure</span>
                        <span class="text-[10px] sm:text-[11px] font-semibold uppercase tracking-widest text-[#E9C39F] block truncate">AR-Based Boardgame</span>
                    </div>
                </a>

                <!-- Tombol Menu Mobile -->
                <button
                    type="button"
                    id="mobileMenuBtn"
                    aria-label="Toggle Menu"
                    aria-expanded="false"
                    onclick="const m = document.getElementById('mobileMenu'); const open = m.classList.toggle('hidden'); this.setAttribute('aria-expanded', String(!open));"
                    class="md:hidden inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-[#824B24] border-2 border-[#9F754A] text-xs font-extrabold text-[#FFF8E2] shrink-0"
                >
                    <span>☰</span>
                    <span>Menu</span>
                </button>

                <!-- Navigasi Desktop -->
                <nav class="hidden md:flex items-center gap-2">
                    <a href="{{ route('landing') }}"
                       class="px-3 py-1.5 rounded-xl text-sm font-bold transition {{ request()->routeIs('landing') ? 'bg-[#9ABF17] text-[#FFF8E2] shadow-[0_3px_0_#587738]' : 'hover:bg-[#824B24] text-[#FFF8E2]' }}">
                        Home
                    </a>
                    <a href="{{ route('leaderboard') }}"
                       class="px-3 py-1.5 rounded-xl text-sm font-bold transition {{ request()->routeIs('leaderboard') ? 'bg-[#62CAE7] text-[#185A6C] shadow-[0_3px_0_#185A6C]' : 'hover:bg-[#824B24] text-[#FFF8E2]' }}">
                        Leaderboard
                    </a>
                    <a href="{{ route('guide') }}"
                       class="px-3 py-1.5 rounded-xl text-sm font-bold transition {{ request()->routeIs('guide') ? 'bg-[#A88AED] text-[#FFF8E2] shadow-[0_3px_0_#65538D]' : 'hover:bg-[#824B24] text-[#FFF8E2]' }}">
                        Guide
                    </a>
                    <a href="{{ route('download') }}"
                       class="px-3 py-1.5 rounded-xl text-sm font-bold transition {{ request()->routeIs('download') ? 'bg-[#62CAE7] text-[#185A6C] shadow-[0_3px_0_#185A6C]' : 'hover:bg-[#824B24] text-[#FFF8E2]' }}">
                        Download APK
                    </a>
                    <a href="{{ route('admin.dashboard') }}"
                       class="ml-1 px-3.5 py-1.5 rounded-xl text-sm font-extrabold bg-[#FFF8E2] text-[#6C3B1A] hover:bg-[#F4D8B8] shadow-[0_3px_0_#9F754A] transition">
                        Admin Panel
                    </a>
                </nav>
            </div>

            <!-- Drawer Menu Mobile -->
            <nav id="mobileMenu" class="hidden md:hidden pb-3 pt-1 border-t border-[#9F754A]/40 grid grid-cols-2 gap-2">
                <a href="{{ route('landing') }}"
                   class="px-3 py-2.5 rounded-xl text-sm font-bold text-center transition {{ request()->routeIs('landing') ? 'bg-[#9ABF17] text-[#FFF8E2] shadow-[0_3px_0_#587738]' : 'bg-[#582E12] text-[#FFF8E2]' }}">
                    Home
                </a>
                <a href="{{ route('leaderboard') }}"
                   class="px-3 py-2.5 rounded-xl text-sm font-bold text-center transition {{ request()->routeIs('leaderboard') ? 'bg-[#62CAE7] text-[#185A6C] shadow-[0_3px_0_#185A6C]' : 'bg-[#582E12] text-[#FFF8E2]' }}">
                    Leaderboard
                </a>
                <a href="{{ route('guide') }}"
                   class="px-3 py-2.5 rounded-xl text-sm font-bold text-center transition {{ request()->routeIs('guide') ? 'bg-[#A88AED] text-[#FFF8E2] shadow-[0_3px_0_#65538D]' : 'bg-[#582E12] text-[#FFF8E2]' }}">
                    Guide
                </a>
                <a href="{{ route('download') }}"
                   class="px-3 py-2.5 rounded-xl text-sm font-bold text-center transition {{ request()->routeIs('download') ? 'bg-[#62CAE7] text-[#185A6C] shadow-[0_3px_0_#185A6C]' : 'bg-[#582E12] text-[#FFF8E2]' }}">
                    Download APK
                </a>
                <a href="{{ route('admin.dashboard') }}"
                   class="col-span-2 px-3 py-2.5 rounded-xl text-sm font-extrabold text-center bg-[#FFF8E2] text-[#6C3B1A] shadow-[0_3px_0_#9F754A]">
                    Admin Panel
                </a>
            </nav>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="mt-16 bg-[#6C3B1A] text-[#FFF8E2] border-t-4 border-[#9F754A]">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="text-center md:text-left">
                <p class="font-display text-2xl">Health Adventure</p>
                <p class="text-sm text-[#E9C39F]">AR-Based Boardgame • Terintegrasi Laravel REST API & Unity APK</p>
            </div>
            <div class="text-center md:text-right text-xs sm:text-sm text-[#E9C39F]">
                <p class="font-bold text-[#FFF8E2] mb-1">Developed by:</p>
                <p>Anindya • Dhia • Maria • Jessila • Rahay • Zidane</p>
            </div>
        </div>
    </footer>
</body>
</html>
