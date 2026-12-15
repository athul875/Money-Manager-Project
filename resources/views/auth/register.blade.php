@extends('layouts.guest')

@section('title', 'Register')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold tracking-tight text-white">Daftar Akun Baru</h1>
        <p class="text-sm text-zinc-400 mt-1.5 leading-relaxed">Buat akun untuk mulai mencatat arus kas dan anggaran.</p>
    </div>

    <form action="{{ route('register') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="form-label">Nama Lengkap</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus
                class="form-input" placeholder="Masukkan nama lengkap">
            @error('name')
                <p class="text-xs font-medium text-rose-400 mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required
                class="form-input" placeholder="nama@email.com">
            @error('email')
                <p class="text-xs font-medium text-rose-400 mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="form-label">
                Password <span class="text-zinc-500 font-normal">(minimal 6 karakter)</span>
            </label>
            <input type="password" id="password" name="password" required
                class="form-input" placeholder="••••••••">
            @error('password')
                <p class="text-xs font-medium text-rose-400 mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required
                class="form-input" placeholder="Ulangi password">
        </div>

        <button type="submit" class="btn-primary w-full">Daftar Sekarang</button>
    </form>

    <div class="mt-6 pt-4 border-t border-emerald-400/15 text-center">
        <p class="text-xs text-zinc-400">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-orange-400 hover:text-orange-300 font-semibold hover:underline transition">
                Masuk di sini
            </a>
        </p>
    </div>
@endsection