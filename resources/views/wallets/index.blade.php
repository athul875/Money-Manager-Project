@extends ('layouts.app')

@section('title', 'Account & Wallets')

@section('content')
    <div class="flex items-center justify-between mb-8">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-white">Dompet & Rekening</h2>
            <p class="text-sm text-neutral-400 mt-1">Kelola Tunai, Rekening Bank, & Dompet Digital</p>
        </div>
        <a href="{{ Route::has('wallets.create') ? route('wallets.create') : '#' }}" class="btn-primary">
            + Tambah Dompet
        </a>
    </div>

    <div class="card">
        <form action="{{ Route::has('wallets.index') ? route('wallets.index') : '#' }}" method="GET" class="flex items-center justify-between gap-4 mb-6">
            <div class="flex items-center gap-3 w-full max-w-md">
                <input type="text" name="search" value="{{ request('search') }}" class="form-input" placeholder="Cari nama atau jenis dompet...">
                <button type="submit" class="btn-secondary">Cari</button>
                
                @if (request('search'))
                    <a href="{{ route('wallets.index') }}" class="text-xs text-neutral-400 hover:text-white transition">
                        Reset
                    </a>
                @endif
            </div>

            <div class="text-xs text-neutral-400">
                Total: <span class="text-white font-semibold">{{ $wallets->count() }}</span> dompet
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="table-glass table-fixed">
                <thead>
                    <tr>
                        <th class="w-16">No</th>
                        <th class="w-65">Nama Dompet</th>
                        <th class="w-30">Jenis</th>
                        <th class="w-100 text-right">Saldo saat ini</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($wallets as $index => $wallet)
                        <tr class="hover: bg-white/[0.03] transition">
                            <td class="text-neutral-400">{{ $index + 1 }}</td>
                            <td class="font-medium text-white">{{ $wallet->nama }}</td>
                            <td><span class="badge-neutral">{{ $wallet->type }}</span></td>
                            <td class="font-semibold text-white text-right tabular-nums">
                                <span class="text-neutral-500 font-normal mr-1">Rp. </span>
                                {{ number_format($wallet->balance, 0, ',', '.') }}
                            </td>
                            <td class="text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('wallets.edit', $wallet->id) }}" class="px-3 py-1.5 rounded-full bg-white/10 
                                    hover:bg-white/20 text-neutral-200 text-xs font-medium border border-white/15 transition">
                                        Edit
                                    </a>

                                    <form action="{{ route('wallets.destroy', $wallet->id) }}" method="POST" onsubmit="return confirm
                                        ('Yakin ingin menghapus dompet {{ $wallet->nama }}? Semua transaksi terkait juga akan terhapus.')">
                                        @csrf

                                        @method('DELETE')
                                        <button type="submit" class="btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-neutral-500">
                                Belum ada dompet{{ request('search') ? ' yang cocok dengan pencarian "' . request('search') . '"' : '' }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection