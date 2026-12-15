@extends('layouts.app')

@section('title', 'Tambah Dompet')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-7">
        <a href="{{ route('wallets.index') }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-neutral-400 
                hover:text-emerald-400 transition">
            Kembali ke Daftar Dompet
        </a>
        <h1 class="text-2xl font-bold tracking-tight text-white mt-2.5">
            Edit Dompet
        </h1>
        <p class="text-sm text-neutral-400 leeading-relaxed">
            Perbarui identitas dompet <span>{{ $wallet->nama }}</span> atau melakukan penyesuaian saldo.
        </p>
    </div>

    <div class="card">
        <div class="flex items-center justify-between pb-5 mb-6 border-b border-white/10">
            <div>    
                <h2 class="text-base font-semibold text-white">Detail Perubahan</h2>
                <p class="text-xs text-neutral-400 mt-0.5">Pastikan data yang diubah sudah sesuai sebelum menyimpan.</p>
            </div>
            <span class="badge-neutral">{{ $wallet->type }}</span>
        </div>

        <form action="{{ route('wallets.update', $wallet->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="nama" class="form-label uppercase tracking-wider">
                    Nama Dompet <span class="text-orange-400">*</span>
                </label>
                <input type="text" id="nama" name="nama" value="{{ old('nama', $wallet->nama) }}" required autofocus 
                        class="form-input" placeholder="Contoh: BRI, Dana atau Shopeepay">
                <p class="text-xs text-zinc-500 mt-1.5">
                    Gunakan nama yang mudah dikenali saat memilih dompet di halaman transaksi.
                </p>

                @error('nama')
                    <p class="text-xs font-medium text-rose-400 mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="type" class="form-label uppercase tracking-wider">
                    Jenis Dompet <span class="text-orange-400">*</span>
                </label>
                <select id="type" name="type" required class="form-input">
                    <option value="Bank" {{ old('type', $wallet->type) === 'Bank' ? 'selected' : '' }}>Bank</option>
                    <option value="Cash" {{ old('type', $wallet->type) === 'Cash' ? 'selected' : '' }}>Cash(Tunai)</option>
                    <option value="E-Wallet" {{ old('type', $wallet->type) === 'E-Wallet' ? 'selected' : '' }}>E-Wallet</option>
                </select>

                @error('nama')
                    <p class="text-xs font-medium text-rose-400 mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="balance" class="form-label uppercase tracking-wider">
                    Saldo Awal <span class="text-orange-400">*</span>
                </label>
                <div class="relative">
                    <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-sm font-semibold text-emerald-300 select-none">
                        Rp. 
                    </span>
                    <input type="number" id="balance" name="balance" value="{{ old('balance', (int) $wallet->balance) }}" min="0" step="any" required
                            class="form-input pl-11 font-semibold tabular-nums" placeholder="0">
                </div>

                @error('nama')
                    <p class="text-xs font-medium text-rose-400 mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end gap-3.5 pt-5 border-t border-emerald-400/15">
                <a href="{{route('wallets.index') }}" class="btn-secondary">Batal</a>
                <button type="submit" class="btn-primary">Simpen Dompet</button>
            </div>
        </form>
    </div>
</div>

@endsection