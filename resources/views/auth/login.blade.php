@extends('layouts.guest')

@section('title', 'Login - MoneyFlow')

@section('content')
    <div class="mb-6">
        <h1 class="text-xl font-bold text-white">Masuk ke Akun</h1>
        <p class="text-xs text-neutral-400 mt-1">Kelola dompet, transaksi, dan anggaran keuanganmu.</p>
    </div>

    <form action="{{ route('login') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                   class="form-input" placeholder="demo@moneyflow.test">
            @error('email')
                <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="form-label !mb-0">Password</label>
                @if(Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-xs text-neutral-400 hover:text-white transition">
                        Lupa password?
                    </a>
                @endif
            </div>
            <input type="password" id="password" name="password" required
                   class="form-input" placeholder="••••••••">
        </div>

        <div class="flex items-center gap-2">
            <input type="checkbox" id="remember" name="remember" class="rounded bg-neutral-900 border-white/20">
            <label for="remember" class="text-xs text-neutral-400">Ingat saya</label>
        </div>

        <button type="submit" class="btn-primary w-full">Masuk</button>
    </form>

    <div class="mt-6 pt-4 border-t border-white/10 text-center space-y-2">
        <p class="text-xs text-neutral-400">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-white font-medium hover:underline">Daftar sekarang</a>
        </p>
        <p class="text-[11px] text-neutral-500">
            Akun Demo: <span class="text-neutral-300">demo@moneyflow.test</span> / <span class="text-neutral-300">password</span>
        </p>
    </div>
@endsection