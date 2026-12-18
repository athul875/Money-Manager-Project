@extends('layouts.app')

@section('title', 'Tambah Transaksi')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-7">
        <h1 class="text-2xl font-bold tracking-tight text-white mt-2.5">
            Tambah Transaksi Baru
        </h1>
        <p class="text-sm text-neutral-400 leeading-relaxed">
            Catat pemasukan atau pengeluaran baru untuk mengetahui arus kas.
        </p>
    </div>

    <div class="card">
        <div class="flex items-center justify-between pb-5 mb-6 border-b border-white/10">
            <div>    
                <h2 class="text-base font-semibold text-white">Detail Transaksi</h2>
                <p class="text-xs text-neutral-400 mt-0.5">Pilih jenis transaksi lalu lengkapi nominal dan dompet tujuan.</p>
            </div>
            <span class="badge-neutral">Transaksi Baru</span>
        </div>

        <form action="{{ route('transactions.store') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label for="title" class="form-label uppercase tracking-wider">
                    Judul Transaksi
                </label>
                <input type="text" id="title" name="title" value="{{ old('title') }}" required autofocus 
                        class="form-input" placeholder="Contoh: Makan Siang, Gaji Bulanan, Isi Bensin">
                @error('title')
                    <p class="text-xs font-medium text-rose-400 mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="type" class="form-label uppercase tracking-wider">
                    Jenis Transaksi
                </label>
                <div class="grid grid-cols-2 gap-4">
                    <label class="cursor-pointer">
                        <input type="radio" name="type" value="income" class="peer sr-only" 
                            {{ old('type', 'expense') === 'income' ? 'checked' : '' }} required>

                        <div class="card-inner flex items-center justify-center gap-2 py-3 text-sm font-semibold text-neutral-400 
                            transition peer-checked:bg-emerald-500/15 peer-checked:border-emerald-400/50 peer-checked:text-emerald-300">
                            <span>+</span>
                            <span>Pemasukan</span>
                        </div>
                    </label>

                    <label class="cursor-pointer">
                        <input type="radio" name="type" value="expense" class="peer sr-only" 
                            {{ old('type', 'expense') === 'expense' ? 'checked' : '' }} required>

                        <div class="card-inner flex items-center justify-center gap-2 py-3 text-sm font-semibold text-neutral-400 
                            transition peer-checked:bg-rose-500/15 peer-checked:border-rose-400/50 peer-checked:text-rose-300">
                            <span>-</span>
                            <span>Pengeluaran</span>
                        </div>
                    </label>
                </div>

                @error('type')
                    <p class="text-xs font-medium text-rose-400 mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-2 gap-5">
                <div>
                    <label for="wallet_id" class="form-label uppercase tracking-wider">
                        Dompet / Rekening
                    </label>
                    <select id="wallet_id" name="wallet_id" required class="form-input">
                        <option value="" disabled {{ old('wallets_id') ? '' : 'selected' }}>Piih Dompet...</option>
                        @foreach($wallets as $wallet)
                            <option value="{{ $wallet->id }}" {{ (string) old('wallet_id') === (string) $wallet->id ? 'selected' : '' }}>
                                {{ $wallet->nama }} (Rp {{ number_format($wallet->balance, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                    @if($wallets->isEmpty())
                        <p class="text-xs text-neutral-400 mt-1.5">
                            Belum ada dompet. 
                            <a href="{{ route('wallets.create') }}" class="text-orange-400 hover:text-orange-300 font-semibold 
                                hover:underline transition">
                                Tambah dompet dulu
                            </a>.
                        </p> 
                    @endif
                    @error('wallet_id')
                        <p class="text-xs font-medium text-rose-400 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label for="category" class="form-label uppercase tracking-wider">
                        Kategori
                    </label>
                    <select id="category" name="category" required class="form-input">
                        <option value="" disabled {{ old('category') ? '' : 'selected' }}>Piih Kategori...</option>
                        @foreach($categories as $category)
                            <option value="{{ $category }}" {{ old('category') === $category ? 'selected' : '' }}>
                                {{ $category }}
                            </option>
                        @endforeach
                    </select>

                    @error('category')
                        <p class="text-xs font-medium text-rose-400 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-3 gap-5">
                <div class="col-span-2">
                    <label for="amount" class="form-label uppercase tracking-wider">
                        Nominal
                    </label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-sm font-semibold text-emerald-300 select-none">Rp </span>
                        <input type="number" id="amount" name="amount" value="{{ old('amount') }}" min="1" step="any" required
                                class="form-input pl-11 font-semibold tabular-nums" placeholder="0"> 
                    </div>
                    @error('amount')
                        <p class="text-xs font-medium text-rose-400 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label for="transaction_date" class="form-label uppercase tracking-wider">
                        Tanggal
                    </label>
                    <input type="date" id="transaction_date" name="transaction_date" value="{{ old('transaction_date', now()->format('Y-m-d')) }}" required
                            class="form-input tabular-nums">
                    @error('transaction_date')
                        <p class="text-xs font-medium text-rose-400 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="note" class="form-label uppercase tracking-wider">
                    Catatan <span class="text-neutral-500 normal-case font-normal">(Opsional)</span>
                </label>
                <textarea id="note" name="note" rows="3" class="form-input resize-none" 
                    placeholder="Tambahkan detail transaksi bila perlu...">
                    {{ old('note') }}
                </textarea>
                
                @error('note')
                    <p class="text-xs font-medium text-rose-400 mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end gap-3.5 pt-5 border-t border-emerald-400/15">
                <a href="{{route('wallets.index') }}" class="btn-secondary">Batal</a>
                <button type="submit" class="btn-primary">Simpan Transaksi</button>
            </div>
        </form>
    </div>
</div>
@endsection