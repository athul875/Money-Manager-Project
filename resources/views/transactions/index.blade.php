@extends('layouts.app')

@section('title', 'Riwayat Transaksi')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-white">Riwayat Transaksi</h1>
            <p class="text-sm text-neutral-400 mt-1 leading-relaxed">
                Pantau arus pemasukan dan pengeluaran dari setiap dompet.
            </p>
        </div>

        <a href="{{ Route::has('transactions.create') ? route('transactions.create') : '#' }}" class="btn-primary">
            Catat Transaksi
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">
        <div class="card">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-semibold text-neutral-400 uppercase tracking-widest">Pemasukan</span>
            </div>

            <p class="text-3xl font-bold tracking-tight tabular-nums text-teal-300">
                <span class="text-lg font-medium text-teal-300/75 mr-1">+ Rp</span>{{ number_format($totalIncome, 0, ',', '.') }}
            </p>
        </div>

        <div class="card">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-semibold text-neutral-400 uppercase tracking-widest">Pengeluaran</span>
            </div>

            <p class="text-3xl font-bold tracking-tight tabular-nums text-rose-400">
                <span class="text-lg font-medium text-rose-400/75 mr-1">- Rp</span>{{ number_format($totalExpense, 0, ',', '.') }}
            </p>
        </div>

        <div class="card">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-semibold text-neutral-400 uppercase tracking-widest">Arus Kas Bersih</span>
            </div>

            <p class="text-3xl font-bold tracking-tight tabular-nums {{ $netFlow >= 0 ? 'text-white' : 'text-rose-400' }}">
                {{ $netFlow < 0 ? '- ' : '' }}
                <span class="text-lg font-medium text-zinc-400 mr-1">Rp</span>
                {{ number_format(abs($netFlow), 0, ',', '.') }}
            </p>
        </div>
    </div>

    <div class="card">
        <form action="{{ Route::has('transactions.index') ? route('transactions.index') : '#' }}" method="GET" 
            class="flex items-center justify-between gap-4 mb-6">
            <div class="flex items-center gap-3 w-full max-w-lg">
                <input type="text" name="search" value="{{ request('search') }}" class="form-input" 
                    placeholder="Cari judul, kategori, atau catatan...">

                <select name="type" class="form-input w-44">
                    <option value="">Semua Jenis</option>
                    <option value="income" {{ request('type') === 'income' ? 'selected' : '' }}>Pemasukan</option>
                    <option value="expense" {{ request('type') === 'expense' ? 'selected' : '' }}>Pengeluaran</option>
                </select>

                <button type="submit" class="btn-secondary">Filter</button>
                
                <a href="{{ route('transactions.index') }}" class="text-xs text-neutral-400 hover:text-white transition">
                    Reset
                </a>
            </div>

            <div class="text-xs text-neutral-400">
                Total: <span class="text-white font-semibold tabular-nums">{{ $transaction->count() }}</span> transaksi
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="table-glass table-fixed">
                <thead>
                    <tr>
                        <th class="px-4 w-28">Tanggal</th>
                        <th class="px-4 w-65">Transaksi</th>
                        <th class="px-4 w-36">Kategori</th>
                        <th class="px-4 w-32 text-right">Dompet</th>
                        <th class="px-4 w-28">Jenis</th>
                        <th class="px-4 w-40 text-right">Nominal</th>
                        <th class="px-4 w-36 text-right">aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaction as $t)
                        <tr>
                            <td class="text-xs text-neutral-400 tabular-nums">
                                {{ \carbon\carbon::parse($t->transaction_date)->format('d M Y') }}
                            </td>
                            <td>
                                <p class="font-medium text-white">{{ $t->title }}</p>
                                @if($t->note)
                                    <p class="text-xs text-neutral-400 mt-0.5 truncate max-w-xs">
                                        {{ $t->note }}
                                    </p>
                                @endif
                            </td>
                            <td>
                                <span class="badge-neutral">{{ $t->category }}</span>
                            </td>
                            <td class="text-neutral-400 text-xs font-medium text-right">
                                {{ $t->wallet->nama ?? '-' }}
                            </td>
                            <td>
                                @if($t->type === 'income')
                                    <span class="badge-neutral">Pemasukan</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium tracking-wide bg-rose-500/15 
                                            text-rose-300 border border-rose-400/20">
                                        Pengeluaran
                                    </span>
                                @endif
                            </td>
                            <td class="text-right text-sm font-semibold tabular-nums {{ $t->type === 'income' ? 'text-teal-300' : 'text-rose-400' }}">
                                {{ $t->type === 'income' ? '+' : '-' }} Rp {{ number_format($t->amount, 0, ',', '.') }}
                            </td>
                            <td class="text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('transactions.edit', $t->id) }}" class="px-3 py-1.5 rounded-full bg-white/10 
                                    hover:bg-white/20 text-neutral-200 text-xs font-medium border border-white/15 transition">
                                        Edit
                                    </a>

                                    <form action="{{ route('transactions.destroy', $t->id) }}" method="POST" onsubmit="return confirm
                                        ('Yakin ingin menghapus transaksi {{ $t->title }}?')">
                                        @csrf

                                        @method('DELETE')
                                        <button type="submit" class="btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center text-neutral-500">
                                Belum ada data transaksi{{ request('search') || request('type') ? ' yang cocok dengan filter saat ini' : '' }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection