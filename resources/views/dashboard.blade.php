@extends('layouts.app')

@section('title', 'Dashboard Keuangan')

@section('content')
    <!-- Header Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-white">Ringkasan Keuangan</h1>
            <p class="text-sm text-zinc-400 mt-1">Periode {{ now()->translatedFormat('F Y') }}</p>
        </div>

        <div class="flex flex-wrap gap-3">
            <a href="{{ Route::has('transactions.create') ? route('transactions.create') : '#' }}" class="btn-primary">
                Catat Transaksi
            </a>
            <a href="{{ Route::has('wallets.create') ? route('wallets.create') : '#' }}" class="btn-secondary">
                Tambah Dompet
            </a>
        </div>
    </div>

    <!-- 3 Kartu Ringkasan Utama -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">
        <div class="card">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-semibold text-zinc-400 uppercase tracking-widest">Total Saldo</span>
                <span class="badge-neutral">Aktif</span>
            </div>
            <p class="text-3xl font-bold tracking-tight tabular-nums text-white">
                <span class="text-lg font-medium text-zinc-400 mr-1">Rp</span>{{ number_format($totalBalance, 0, ',', '.') }}
            </p>
            <p class="text-xs text-zinc-400 mt-2">Dari {{ $wallets->count() }} dompet terdaftar</p>
        </div>

        <div class="card">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-semibold text-zinc-400 uppercase tracking-widest">Pemasukan</span>
                <span class="badge-neutral">Bulan Ini</span>
            </div>
            <p class="text-3xl font-bold tracking-tight tabular-nums text-teal-300">
                <span class="text-lg font-medium text-teal-300/75 mr-1">+ Rp</span>{{ number_format($monthlyIncome, 0, ',', '.') }}
            </p>
            <p class="text-xs text-zinc-400 mt-2">Total arus kas masuk</p>
        </div>

        <div class="card">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-semibold text-zinc-400 uppercase tracking-widest">Pengeluaran</span>
                <span class="badge-neutral">Bulan Ini</span>
            </div>
            <p class="text-3xl font-bold tracking-tight tabular-nums text-rose-400">
                <span class="text-lg font-medium text-rose-400/75 mr-1">- Rp</span>{{ number_format($monthlyExpense, 0, ',', '.') }}
            </p>
            <p class="text-xs text-zinc-400 mt-2">Total arus kas keluar</p>
        </div>
    </div>

    <!-- Grid Tengah: Daftar Dompet & Integrasi Public API Kurs -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-8">
        <!-- Daftar Dompet -->
        <div class="card">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold tracking-tight text-white">Dompet Saya</h2>
                <a href="{{ Route::has('wallets.index') ? route('wallets.index') : '#' }}" class="text-xs font-medium text-zinc-400 hover:text-orange-400 transition">
                    Semua
                </a>
            </div>

            <div class="space-y-3">
                @forelse($wallets as $wallet)
                    <div class="card-inner flex items-center justify-between">
                        <div>
                            <p class="font-semibold text-sm text-white">{{ $wallet->name }}</p>
                            <span class="text-xs text-zinc-400 mt-0.5 block">{{ $wallet->type }}</span>
                        </div>
                        <p class="font-semibold text-sm tabular-nums text-white">
                            <span class="text-xs font-normal text-zinc-400 mr-1">Rp</span>{{ number_format($wallet->balance, 0, ',', '.') }}
                        </p>
                    </div>
                @empty
                    <p class="text-sm text-zinc-400 py-6 text-center">Belum ada data dompet.</p>
                @endforelse
            </div>
        </div>

        <!-- Konversi Valuta Asing (Public API) -->
        <div class="lg:col-span-2 card flex flex-col justify-between">
            <div>
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
                    <div>
                        <h2 class="text-lg font-semibold tracking-tight text-white">Estimasi Aset Valuta Asing</h2>
                        <p class="text-xs text-zinc-400 mt-0.5">{{ $exchangeRates['source'] }}</p>
                    </div>
                    <span class="badge-neutral w-fit">Live Exchange API</span>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-5">
                    @foreach(['USD' => '$', 'EUR' => '€', 'JPY' => '¥', 'SGD' => 'S$'] as $currency => $symbol)
                        <div class="card-inner">
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-zinc-400">{{ $currency }}</p>
                            <p class="text-base font-bold tracking-tight tabular-nums text-white mt-1">
                                {{ $symbol }} {{ number_format($totalBalance * $exchangeRates[$currency], $currency === 'JPY' ? 0 : 2) }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Kalkulator Simulasi Kurs -->
            <div class="card-inner">
                <label for="idrInput" class="form-label">Simulasi Konversi Rupiah (IDR):</label>
                <div class="flex flex-col sm:flex-row gap-3">
                    <input type="number" id="idrInput" value="{{ (int) $totalBalance }}" min="0"
                        data-rates='@json($exchangeRates)'
                        class="form-input tabular-nums sm:w-1/2"
                        placeholder="Nominal Rp">

                    <select id="currencySelect" class="form-input sm:w-1/4">
                        <option value="USD">USD ($)</option>
                        <option value="EUR">EUR (€)</option>
                        <option value="JPY">JPY (¥)</option>
                        <option value="SGD">SGD (S$)</option>
                    </select>

                    <div id="conversionResult" class="sm:w-1/4 px-3.5 py-2.5 rounded-xl bg-orange-500/15 border border-orange-400/30 flex items-center justify-center font-bold text-sm tabular-nums text-orange-300">
                        $ {{ number_format($totalBalance * $exchangeRates['USD'], 2) }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Grid Bawah: Progres Anggaran & Tabel Transaksi Terbaru -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <!-- Target Anggaran -->
        <div class="card">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold tracking-tight text-white">Target Anggaran</h2>
                <a href="{{ Route::has('budgets.index') ? route('budgets.index') : '#' }}" class="text-xs font-medium text-zinc-400 hover:text-orange-400 transition">
                    Kelola
                </a>
            </div>

            <div class="space-y-4">
                @forelse($budgets as $budget)
                    @php
                        $spent = $budget->spent_amount;
                        $percent = $budget->limit_amount > 0 ? min(100, round(($spent / $budget->limit_amount) * 100)) : 0;
                        $barColor = $percent >= 90 ? 'bg-rose-400' : ($percent >= 70 ? 'bg-amber-300' : 'bg-orange-500');
                    @endphp
                    <div>
                        <div class="flex items-baseline justify-between mb-1.5">
                            <span class="text-sm font-medium text-white">{{ $budget->category }}</span>
                            <span class="text-xs font-semibold tabular-nums text-zinc-300">{{ $percent }}%</span>
                        </div>
                        <div class="w-full h-2 rounded-full bg-black/40 overflow-hidden">
                            <div class="h-full {{ $barColor }} rounded-full transition-all" @style(["width: {$percent}%"])></div>
                        </div>
                        <p class="text-xs tabular-nums text-zinc-400 mt-1.5">
                            Rp {{ number_format($spent, 0, ',', '.') }} / Rp {{ number_format($budget->limit_amount, 0, ',', '.') }}
                        </p>
                    </div>
                @empty
                    <p class="text-sm text-zinc-400 py-6 text-center">Belum ada anggaran bulan ini.</p>
                @endforelse
            </div>
        </div>

        <!-- Tabel 5 Transaksi Terakhir -->
        <div class="lg:col-span-2 card">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold tracking-tight text-white">Transaksi Terakhir</h2>
                <a href="{{ Route::has('transactions.index') ? route('transactions.index') : '#' }}" class="text-xs font-medium text-zinc-400 hover:text-orange-400 transition">
                    Semua
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="table-glass">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Keterangan</th>
                            <th>Kategori</th>
                            <th>Dompet</th>
                            <th class="text-right">Nominal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentTransactions as $trx)
                            <tr class="hover:bg-emerald-400/[0.05] transition">
                                <td class="text-zinc-400 text-xs tabular-nums">{{ $trx->transaction_date->format('d M Y') }}</td>
                                <td class="text-sm font-medium text-white">{{ $trx->title }}</td>
                                <td><span class="badge-neutral">{{ $trx->category }}</span></td>
                                <td class="text-zinc-400 text-xs">{{ $trx->wallet->name ?? '-' }}</td>
                                <td class="text-right text-sm font-semibold tabular-nums {{ $trx->type === 'income' ? 'text-teal-300' : 'text-rose-400' }}">
                                    {{ $trx->type === 'income' ? '+' : '-' }} Rp {{ number_format($trx->amount, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-6 text-center text-sm text-zinc-400">Belum ada riwayat transaksi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const idrInput = document.getElementById('idrInput');
    const rates = JSON.parse(idrInput.dataset.rates);
    const symbols = { USD: '$', EUR: '€', JPY: '¥', SGD: 'S$' };
    const currencySelect = document.getElementById('currencySelect');
    const conversionResult = document.getElementById('conversionResult');

    function updateConversion() {
        const amount = parseFloat(idrInput.value) || 0;
        const curr = currencySelect.value;
        const converted = amount * (rates[curr] || 0);
        const decimals = curr === 'JPY' ? 0 : 2;
        conversionResult.textContent = `${symbols[curr]} ${converted.toLocaleString('en-US', {
            minimumFractionDigits: decimals,
            maximumFractionDigits: decimals
        })}`;
    }

    idrInput.addEventListener('input', updateConversion);
    currencySelect.addEventListener('change', updateConversion);
</script>
@endpush