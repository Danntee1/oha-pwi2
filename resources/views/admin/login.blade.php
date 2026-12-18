<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin Panel — Health Adventure AR</title>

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
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 antialiased">
    <div class="w-full max-w-md space-y-6">
        <div class="text-center space-y-3">
            <a href="{{ route('landing') }}" class="inline-block">
                <img
                    src="{{ asset('assets/figma/logo-health-adventure.png') }}"
                    alt="Health Adventure AR"
                    class="h-24 w-auto mx-auto object-contain drop-shadow"
                >
            </a>
            <div>
                <span class="inline-block px-3 py-1 rounded-full bg-[#F4D8B8] border-2 border-[#9F754A] text-xs font-extrabold uppercase tracking-wider text-[#6C3B1A]">
                    Admin Panel
                </span>
                <h1 class="font-display text-3xl text-[#6C3B1A] mt-2">Masuk Pengelola AR &amp; API</h1>
                <p class="text-sm text-[#7B563A]">Kelola Data API, Input Quiz Q&amp;A, dan Link Download APK Unity</p>
            </div>
        </div>

        <div class="bg-[#FFFDF5] border-4 border-[#9F754A] shadow-[0_8px_0_#6C3B1A] rounded-3xl p-6 sm:p-8 space-y-5">
            @if (session('success'))
                <div class="rounded-xl border-2 border-emerald-500 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-900">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-xl border-2 border-red-400 bg-red-50 px-4 py-3 text-sm font-semibold text-red-900">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-extrabold uppercase tracking-wider text-[#6C3B1A] mb-1.5">
                        Email Admin
                    </label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        placeholder="admin@healthadventure.id"
                        class="w-full px-4 py-3 rounded-xl border-2 border-[#9F754A] bg-white text-sm font-semibold text-[#3E2210] focus:outline-none focus:ring-2 focus:ring-[#62CAE7]"
                    >
                </div>

                <div>
                    <label for="password" class="block text-xs font-extrabold uppercase tracking-wider text-[#6C3B1A] mb-1.5">
                        Password
                    </label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        placeholder="••••••••"
                        class="w-full px-4 py-3 rounded-xl border-2 border-[#9F754A] bg-white text-sm font-semibold text-[#3E2210] focus:outline-none focus:ring-2 focus:ring-[#62CAE7]"
                    >
                </div>

                <div class="flex items-center justify-between text-xs">
                    <label class="inline-flex items-center gap-2 font-semibold text-[#7B563A] cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-[#9F754A] text-[#9ABF17] focus:ring-[#9ABF17]">
                        <span>Ingat sesi login</span>
                    </label>
                    <a href="{{ route('landing') }}" class="font-bold text-[#185A6C] hover:underline">
                        ← Kembali ke Web
                    </a>
                </div>

                <button
                    type="submit"
                    class="w-full py-3.5 rounded-2xl bg-[#9ABF17] text-[#FFF8E2] font-display text-2xl tracking-wide shadow-[0_5px_0_#587738] hover:brightness-105 active:translate-y-0.5 transition"
                >
                    Login Admin
                </button>
            </form>
        </div>
    </div>
</body>
</html>
