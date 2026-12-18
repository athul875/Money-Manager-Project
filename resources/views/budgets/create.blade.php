
@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">

    <div class="mb-7">
        <h1 class="text-2xl font-bold tracking-tight text-white">Tambah Anggaran</h1>
        <p class="text-neutral-400 text-sm mt-1 leading-relaxed">Buat batas pengeluaran untuk kategori tertentu.</p>
    </div>

    <div class="card">
        <form action="{{ route('budgets.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label class="form-label">Kategori</label>
                <select name="category" class="form-input w-full" required>
                    <option value="">Pilih kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category }}"
                            {{ old('category') == $category ? 'selected' : '' }}>
                            {{ $category }}
                        </option>
                    @endforeach
                </select>
                @error('category')
                    <p class="text-coral text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="form-label">Batas Anggaran (Rp)</label>
                <input type="number" name="limit_amount"
                       value="{{ old('limit_amount') }}"
                       min="0" step="any"
                       placeholder="Contoh: 1000000"
                       class="form-input w-full" required>
                @error('limit_amount')
                    <p class="text-coral text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="form-label">Bulan Anggaran</label>
                <input type="month" name="month_year"
                       value="{{ old('month_year', $defaultMonth) }}"
                       class="form-input w-full" required>
                @error('month_year')
                    <p class="text-coral text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="form-label">Keterangan (Opsional)</label>
                <textarea name="description" rows="3"
                          class="form-input w-full"
                          placeholder="Tambahkan keterangan...">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-coral text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-3 pt-3">
                <a href="{{ route('budgets.index') }}" class="btn-secondary">
                    Batal
                </a>
                <button type="submit" class="btn-primary">
                    Simpan Anggaran
                </button>
            </div>
        </form>
    </div>

</div>
@endsection