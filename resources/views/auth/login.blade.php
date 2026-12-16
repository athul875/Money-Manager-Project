@extends('layouts.guest')

@section('title', 'Login - MoneyFlow')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold tracking-tight text-white">Masuk ke Akun</h1>
        <p class="text-sm text-zinc-400 mt-1.5 leading-relaxed">Kelola dompet, transaksi, dan anggaran keuanganmu.</p>
    </div>

    <form action="{{ route('login') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus class="form-input"
                placeholder="demo@moneyflow.test">
            @error('email')
                <p class="text-xs font-medium text-rose-400 mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="form-label !mb-0">Password</label>
                @if(Route::has('password.request'))
                    <a href="{{ route('password.request') }}"
                        class="text-xs font-medium text-zinc-400 hover:text-orange-400 transition">
                        Lupa password?
                    </a>
                @endif
            </div>
            <input type="password" id="password" name="password" required class="form-input" placeholder="••••••••">
        </div>

        <div class="flex items-center gap-2 pt-0.5">
            <input type="checkbox" id="remember" name="remember"
                class="rounded bg-zinc-950/85 border-emerald-400/20 text-orange-500 focus:ring-orange-400/40">
            <label for="remember" class="text-xs text-zinc-300">Ingat saya</label>
        </div>

        <button type="submit" class="btn-primary w-full">Masuk</button>
    </form>

    <div class="mt-6 pt-4 border-t border-emerald-400/15 text-center space-y-2">
        <p class="text-xs text-zinc-400">
            Belum punya akun?
            <a href="{{ route('register') }}"
                class="text-orange-400 hover:text-orange-300 font-semibold hover:underline transition">
                Daftar sekarang
            </a>
        </p>
        <p class="text-[11px] text-zinc-400">
            Akun Demo: <span class="font-mono text-emerald-200">demo@moneyflow.test</span> /
            <span class="font-mono text-emerald-200">password</span>
        </p>
    </div>
@endsection