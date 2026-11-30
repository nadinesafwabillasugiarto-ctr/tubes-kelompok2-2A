@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto py-8 px-4 space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Catat Setoran Sampah</h1>
            <p class="text-sm text-slate-500">Input setoran sampah nasabah untuk menghitung poin otomatis</p>
        </div>
        <a href="{{ route('deposits.index') }}" class="text-sm text-slate-600 hover:underline">
            Kembali ke Daftar
        </a>
    </div>

    @if ($errors->any())
        <div class="p-4 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('deposits.store') }}" method="POST"
          class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-4">
        @csrf

        <div>
            <label for="user_id" class="block text-sm font-medium text-slate-700 mb-1">Nasabah</label>
            <select id="user_id" name="user_id" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="">-- Pilih Nasabah --</option>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}" @selected(old('user_id') == $user->id)>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="waste_category_id" class="block text-sm font-medium text-slate-700 mb-1">Kategori Sampah</label>
            <select id="waste_category_id" name="waste_category_id" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="">-- Pilih Kategori Sampah --</option>
                @foreach ($wasteCategories as $category)
                    <option value="{{ $category->id }}" @selected(old('waste_category_id') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="weight_kg" class="block text-sm font-medium text-slate-700 mb-1">Berat (kg)</label>
            <input type="number" step="0.01" min="0.01" id="weight_kg" name="weight_kg"
                   value="{{ old('weight_kg') }}" required
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>

        <div>
            <label for="notes" class="block text-sm font-medium text-slate-700 mb-1">Catatan (Opsional)</label>
            <textarea id="notes" name="notes" rows="3"
                      class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('notes') }}</textarea>
        </div>

        <div class="pt-2 flex justify-end gap-3">
            <a href="{{ route('deposits.index') }}"
               class="px-4 py-2 rounded-lg border border-slate-300 text-sm text-slate-700">
                Batal
            </a>
            <button type="submit"
                    class="px-4 py-2 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-medium">
                Simpan Setoran
            </button>
        </div>
    </form>
</div>
@endsection