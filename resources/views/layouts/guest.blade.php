<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Login') - MoneyFlow</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-zinc-950 text-zinc-100 antialiased relative overflow-x-hidden selection:bg-orange-500/30 
    selection:text-orange-200">

    <!-- 60% Kanvas Gelap + Pantulan Cahaya 30% Hijau Zamrud di Belakang Kaca -->
    <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 left-1/4 w-[32rem] h-[32rem] rounded-full bg-emerald-500/20 blur-3xl"></div>
        <div class="absolute top-1/2 -right-32 w-96 h-96 rounded-full bg-teal-500/15 blur-3xl"></div>
        <div class="absolute -bottom-40 left-10 w-96 h-96 rounded-full bg-emerald-700/15 blur-3xl"></div>
    </div>

    <!-- Floating-Pill Navbar -->
    <header class="sticky top-4 z-50 max-w-5xl mx-auto w-full px-8 mb-8 grid grid-cols-3 items-center gap-4">
        <!-- Logo Brand -->
        <div class="glass-pill px-3 py-2 flex items-center justify-self-start">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 pr-1">
                <span class="w-8 h-8 rounded-full bg-orange-500 text-white flex items-center justify-center font-bold text-sm 
                    shadow-md shadow-orange-500/30">
                    M
                </span>
                <span class="font-semibold text-sm tracking-tight text-white">MoneyFlow</span>
            </a>
        </div>

        <!-- Menu Navigasi -->
        <nav class="glass-pill px-2 py-2 flex items-center gap-1 justify-self-center">
            <a href="{{ route('login') }}"
                class="{{ request()->routeIs('login') ? 'nav-link-active' : 'nav-link' }}">
                Login
            </a>

            <a href="{{ Route::has('register') ? route('register') : '#' }}"
                class="{{ request()->routeIs('register') ? 'nav-link-active' : 'nav-link' }}">
                Register
            </a>
        </nav>
    </header>

    <!-- Konten Utama -->
    <main class="flex-1 flex items-center justify-center px-8 pb-14">
        <div class="w-full max-w-md">
            @if(session('status'))
                <div class="mb-4 p-3.5 rounded-xl bg-emerald-950/80 backdrop-blur-xl border border-emerald-400/30 text-xs 
                    text-teal-200 shadow-lg">
                    {{ session('status') }}
                </div>
            @endif

            <div class="card">
                @yield('content')
            </div>
        </div>
    </main>

    @stack('scripts')
</body>
</html>