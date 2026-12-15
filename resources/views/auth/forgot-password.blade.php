@extends('layouts.guest')

@section('title', 'Reset Password')

@section('content')
    <div class="mb-6">
        <span class="badge-neutral">Pemulihan Akun</span>
        <h1 class="text-2xl font-bold tracking-tight text-white">Reset Password</h1>
        <p class="text-sm text-zinc-400 mt-1.5 leading-relaxed">
            Masukkan Email akun yang terdaftar beserta password baru untuk memulihkan akses.
        </p>
    </div>

    <form action="{{ route('password.update') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="form-label uppercase tracking-wider">
                Email Terdaftar <span class="text-orange-400">*</span>
            </label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                class="form-input" placeholder="demo@moneyflow.test">
            @error('email')
                <p class="text-xs font-medium text-rose-400 mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="form-label uppercase tracking-wider">
                Password Baru <span class="text-orange-400">*</span>
            </label>
            <input type="password" id="password" name="password" required class="form-input" placeholder="••••••••">
            <p class="text-xs font-medium text-zinc-400">Minimal 6 karakter</p>
            @error('password')
                <p class="text-xs font-medium text-rose-400 mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="form-label uppercase tracking-wider">
                Konfirmasi Password Baru <span class="text-orange-400">*</span>
            </label>
            <input type="password" id="password_confirmation" name="password_confirmation" required class="form-input" placeholder="••••••••">
            <p class="text-xs font-medium text-zinc-400">Ulangi Password Baru</p>
        </div>

        <button type="submit" class="btn-primary w-full">Simpan Password Baru</button>
    </form>

    <div class="mt-6 pt-4 border-t border-emerald-400/15 text-center">
        <p class="text-xs text-zinc-400">
            Ingat password lama?
            <a href="{{ route('login') }}" class="text-orange-400 hover:text-orange-300 font-semibold hover:underline transition">
                Kembali ke login
            </a>
        </p>
    </div>
@endsection