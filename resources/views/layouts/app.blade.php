<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - MoneyFlow</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-zinc-950 text-zinc-100 antialiased relative overflow-x-hidden selection:bg-orange-500/30 
    selection:text-orange-200">

    <!-- Ambient Glow Netral (Efek Cahaya Lembut di Belakang Kaca) -->
    <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 left-1/4 w-[32rem] h-[32rem] rounded-full bg-emerald-500/20 blur-3xl"></div>
        <div class="absolute top-1/2 -right-32 w-96 h-96 rounded-full bg-teal-500/15 blur-3xl"></div>
        <div class="absolute -bottom-40 left-10 w-96 h-96 rounded-full bg-emerald-700/15 blur-3xl"></div>
    </div>

    <!-- Floating-Pill Navbar -->
    <header class="sticky top-4 z-50 max-w-7xl mx-auto w-full px-8 mb-8 grid grid-cols-3 items-center gap-4">
        <!-- Logo Brand -->
        <div class="glass-pill px-3 py-2 flex items-center justify-self-start">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 pr-1">
                <span class="w-8 h-8 rounded-full bg-orange-500 text-white flex items-center justify-center font-bold text-sm 
                    shadow-md shadow-orange-500/20">
                    M
                </span>
                <span class="font-semibold text-sm tracking-tight text-white">MoneyFlow</span>
            </a>
        </div>

        <!-- Menu Navigasi -->
        <nav class="glass-pill px-2 py-2 flex items-center gap-1 justify-self-center">
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'nav-link-active' : 'nav-link' }}">
                Dashboard
            </a>

            <a href="{{ Route::has('wallets.index') ? route('wallets.index') : '#' }}" class="{{ request()->routeIs('wallets.*') ? 
            'nav-link-active' : 'nav-link' }}">
                Dompet
            </a>

            <a href="{{ Route::has('transactions.index') ? route('transactions.index') : '#' }}" class="{{ request()
            ->routeIs('transactions.*') ? 'nav-link-active' : 'nav-link' }}">
                Transaksi
            </a>

            <a href="{{ Route::has('budgets.index') ? route('budgets.index') : '#' }}" class="{{ request()->routeIs('budgets.*') ? 
            'nav-link-active' : 'nav-link' }}">
                Anggaran
            </a>
        </nav>
        
        <!-- Profil & Logout -->
        <div class="glass-pill px-3 py-2 flex items-center gap-3 justify-self-end">
            <span class="text-xs font-medium text-neutral-300 pl-1.5">
                {{ auth()->user()?->name ?? 'Pengguna Demo' }}
            </span>

            @if(Route::has('logout'))
                <form action="{{ route('logout') }}" method="POST" class="flex items-center">
                    @csrf
                    <button type="submit" class="btn-danger">Keluar</button>
                </form>
            @else   
                <a href="{{ route('login') }}" class="nav-link">Login</a>
                <a href="{{ route('register') }}" class="nav-link-active">Register</a>
            @endif
        </div>
    </header>

    <!-- Konten Utama -->
    <main class="max-w-7xl mx-auto px-8 pb-14">
        @if(session('success'))
            <div class="mb-6 p-4 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 text-neutral-100 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>