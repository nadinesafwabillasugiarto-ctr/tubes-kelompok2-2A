@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto py-8 px-4 space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Daftar Setoran Sampah</h1>
            <p class="text-sm text-slate-500">Riwayat setoran sampah nasabah dan perolehan poin</p>
        </div>
        <a href="{{ route('deposits.create') }}"
           class="px-4 py-2 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-medium">
            + Catat Setoran
        </a>
    </div>

    <form method="GET" action="{{ route('deposits.index') }}"
          class="bg-white rounded-xl border border-slate-200 shadow-sm p-4 grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
        <div>
            <label for="user_id" class="block text-xs font-medium text-slate-600 mb-1">Nasabah</label>
            <select id="user_id" name="user_id"
                    class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                <option value="">-- Semua Nasabah --</option>
                @foreach ($users ?? [] as $user)
                    <option value="{{ $user->id }}" @selected((string) request('user_id') === (string) $user->id)>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="waste_category_id" class="block text-xs font-medium text-slate-600 mb-1">Kategori Sampah</label>
            <select id="waste_category_id" name="waste_category_id"
                    class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                <option value="">-- Semua Kategori --</option>
                @foreach ($wasteCategories ?? [] as $category)
                    <option value="{{ $category->id }}" @selected((string) request('waste_category_id') === (string) $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex items-center gap-2 md:col-span-2">
            <button type="submit"
                    class="px-4 py-2 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-medium">
                Terapkan Filter
            </button>
            <a href="{{ route('deposits.index') }}"
               class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-50 text-sm font-medium">
                Reset
            </a>
        </div>
    </form>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-slate-200 bg-slate-50 text-xs uppercase text-slate-600">
                    <th class="py-3 px-4">#</th>
                    <th class="py-3 px-4">Tanggal</th>
                    <th class="py-3 px-4">Nasabah</th>
                    <th class="py-3 px-4">Kategori Sampah</th>
                    <th class="py-3 px-4">Berat (kg)</th>
                    <th class="py-3 px-4">Poin Diperoleh</th>
                    <th class="py-3 px-4">Catatan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                @forelse ($deposits as $index => $deposit)
                    <tr>
                        <td class="py-3 px-4">{{ $index + 1 }}</td>
                        <td class="py-3 px-4">{{ $deposit->created_at?->format('d M Y H:i') }}</td>
                        <td class="py-3 px-4">{{ $deposit->user->name ?? 'Nasabah #' . $deposit->user_id }}</td>
                        <td class="py-3 px-4">{{ $deposit->wasteCategory->name ?? 'Kategori #' . $deposit->waste_category_id }}</td>
                        <td class="py-3 px-4">{{ number_format($deposit->weight_kg, 2) }}</td>
                        <td class="py-3 px-4 font-semibold text-emerald-700">+{{ number_format($deposit->points_earned) }}</td>
                        <td class="py-3 px-4 text-slate-500">{{ $deposit->notes ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-6 px-4 text-center text-slate-500">
                            Belum ada data setoran sampah yang tercatat.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection