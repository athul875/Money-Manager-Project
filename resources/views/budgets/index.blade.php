
@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-white">Anggaran</h1>
            <p class="text-sm text-zinc-400 mt-1">Pantau batas pengeluaran bulananmu.</p>
        </div>

        <a href="{{ route('budgets.create') }}" class="btn-primary">
            + Tambah Anggaran
        </a>
    </div>

    <div class="card overflow-hidden">
        <form action="{{ route('budgets.index') }}" method="GET"
              class="flex flex-col sm:flex-row gap-3 mb-6">

            <input type="text" name="search"
                   value="{{ request('search') }}"
                   placeholder="Cari kategori..."
                   class="form-input flex-1">

            <button type="submit" class="btn-primary">Cari</button>

            <a href="{{ route('budgets.index') }}" class="btn-secondary">
                Reset
            </a>
        </form>

        <div class="overflow-x-auto">
            <table class="table-glass min-w-[1000px]">
                <thead>
                    <tr>
                        <th class="px-4 text-left">Kategori</th>
                        <th class="px-4 text-left">Bulan</th>
                        <th class="px-4 text-left">Batas Anggaran</th>
                        <th class="px-4 text-left">Terpakai</th>
                        <th class="px-4 text-left">Sisa</th>
                        <th class="px-4 text-left">Progress</th>
                        <th class="px-4 text-left">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($budgets as $budget)
                    <tr>
                        <td class="px-4">
                            <div class="font-semibold text-white">
                                {{ $budget->category }}
                            </div>

                            <div class="text-xs text-zinc-400 mt-1">
                                @if($budget->description)
                                    {{ $budget->description }}
                                @else
                                    @switch($budget->category)
                                        @case('Makan & Minum')
                                            Batas makan harian & jajan
                                            @break
                                        @case('Belanja')
                                            Kebutuhan rumah & perlengkapan
                                            @break
                                        @case('Transportasi')
                                            BBM & transportasi harian
                                            @break
                                        @case('Tagihan')
                                            Listrik, air & internet
                                            @break
                                        @default
                                            Anggaran bulanan
                                    @endswitch
                                @endif
                            </div>
                        </td>

                        <td class="px-4 whitespace-nowrap">
                            {{ \Carbon\Carbon::createFromFormat('Y-m', $budget->month_year)->translatedFormat('F Y') }}
                        </td>

                        <td class="px-4 whitespace-nowrap">
                            Rp {{ number_format($budget->limit_amount, 0, ',', '.') }}
                        </td>

                        <td class="px-4 whitespace-nowrap">
                            Rp {{ number_format($budget->spent_amount, 0, ',', '.') }}
                        </td>

                        <td class="px-4 whitespace-nowrap {{ $budget->remaining_amount < 0 ? 'text-orange-400' : 'text-emerald-300' }}">
                            Rp {{ number_format($budget->remaining_amount, 0, ',', '.') }}
                        </td>

                        <td class="px-4 min-w-[220px]">
                            <div class="text-xs text-white mb-2">
                                {{ $budget->percentage }}%
                            </div>

                            <div class="w-full h-2.5 rounded-full bg-zinc-700 overflow-hidden">
                                <div
                                    class="h-full rounded-full {{ $budget->percentage >= 100 ? 'bg-orange-400' : 'bg-emerald-400' }}"
                                    style="width: {{ min($budget->percentage, 100) }}%">
                                </div>
                            </div>
                        </td>

                        <td class="px-4 whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                <a href="{{ route('budgets.edit', $budget->id) }}"
                                   class="text-emerald-300 hover:text-emerald-200">
                                    Edit
                                </a>

                                <form action="{{ route('budgets.destroy', $budget->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus anggaran ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="text-orange-300 hover:text-orange-200">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-8 text-zinc-400">
                            Belum ada data anggaran.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
