@extends('layouts.app')

@section('title', 'Budgeting')

@section('content')
    <div class="flex sm:flex-row sm:justify-between sm:items-center mb-8">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-white">Anggaran Bulanan</h1>
            <p class="text-sm text-neutral-400 mt-1">Pantau batas pengeluaran bulananmu.</p>
        </div>

        <a href="{{ route('budgets.create') }}" class="btn-primary">
            + Tambah Anggaran
        </a>
    </div>

    <div class="card">
        <form action="{{ route('budgets.index') }}" method="GET"
              class="flex flex-col sm:flex-row items-center justify-self-start gap-4 mb-6">

            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari kategori..." class="form-input">

            <button type="submit" class="btn-secondary">Cari</button>

            @if(request('search'))
                <a href="{{ route('budgets.index') }}" class="text-xs text-neutral-400 hover:text-white transition">
                    Reset
                </a>
            @endif
        </form>

        <div class="overflow-x-auto">
            <table class="table-glass min-w-[1000px]">
                <thead>
                    <tr>
                        <th class="px-4 ">Kategori</th>
                        <th class="px-4 ">Bulan</th>
                        <th class="px-4 text-right">Batas Anggaran</th>
                        <th class="px-4">Terpakai</th>
                        <th class="px-4 text-right">Sisa</th>
                        <th class="px-4 w-16">Progress</th>
                        <th class="px-4 text-right">Aksi</th>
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

                        <td class="text-right px-4 whitespace-nowrap">
                            Rp {{ number_format($budget->limit_amount, 0, ',', '.') }}
                        </td>

                        <td class="px-4 whitespace-nowrap">
                            Rp {{ number_format($budget->spent_amount, 0, ',', '.') }}
                        </td>

                        <td class="text-right px-4 whitespace-nowrap {{ $budget->remaining_amount < 0 ? 'text-orange-400' : 'text-emerald-300' }}">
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

                        <td class="text-right px-4 whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                <a href="{{ route('budgets.edit', $budget->id) }}"
                                    class="px-3 py-1.5 rounded-full bg-white/10 hover:bg-white/20 text-neutral-200 text-xs 
                                        font-medium border border-white/15 transition">
                                    Edit
                                </a>

                                <form action="{{ route('budgets.destroy', $budget->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus anggaran ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn-danger">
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
