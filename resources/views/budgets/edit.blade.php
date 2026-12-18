@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto space-y-6">

        <div>
            <h1 class="text-2xl font-bold text-white">Edit Anggaran</h1>
            <p class="text-neutral-400 text-sm mt-1 leading-relaxed">Perbarui informasi anggaran '<span>{{ $budget->category }}</span>'.</p>
        </div>

        <div class="card">
            <form action="{{ route('budgets.update', $budget->id) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label class="form-label">Kategori</label>
                    <select name="category" class="form-input w-full" required>
                        @foreach($categories as $category)
                            <option value="{{ $category }}" {{ old('category', $budget->category) == $category ? 'selected' : '' }}>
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
                    <input type="number" name="limit_amount" value="{{ old('limit_amount', $budget->limit_amount) }}"
                        min="0" step="any" class="form-input w-full" required>
                    @error('limit_amount')
                        <p class="text-coral text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="form-label">Bulan Anggaran</label>
                    <input type="month" name="month_year" value="{{ old('month_year', $budget->month_year) }}"
                        class="form-input w-full" required>
                    @error('month_year')
                        <p class="text-coral text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="form-label">Keterangan (Opsional)</label>
                    <textarea name="description" rows="3" class="form-input w-full"
                        placeholder="Tambahkan keterangan...">{{ old('description', $budget->description) }}</textarea>
                    @error('description')
                        <p class="text-coral text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end gap-3 pt-3">
                    <a href="{{ route('budgets.index') }}" class="btn-secondary">
                        Batal
                    </a>
                    <button type="submit" class="btn-primary">
                        Update Anggaran
                    </button>
                </div>
            </form>
        </div>

    </div>
@endsection