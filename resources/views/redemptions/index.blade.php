@extends('layouts.app')

@section('title', 'Penukaran Poin - Bank Sampah Digital')

@section('content')
<div class="space-y-6">
    @if (session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            <p class="font-semibold mb-1">Terjadi kesalahan input:</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
        <h1 class="text-xl font-bold text-slate-800">Penukaran Poin &amp; Katalog Kebutuhan Pokok</h1>
        <p class="text-sm text-slate-600 mt-1">
            Tukarkan saldo poin nasabah dengan kebutuhan pokok tersedia dan kelola stok katalog hadiah.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Form Transaksi Penukaran Poin -->
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
            <h2 class="text-lg font-bold text-slate-800 mb-4">Form Penukaran Poin</h2>
            <form action="{{ route('redemptions.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="user_id" class="block text-sm font-medium text-slate-700 mb-1">Nasabah</label>
                    <select id="user_id" name="user_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option value="">-- Pilih Nasabah --</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }} (Saldo: {{ number_format($user->points_balance ?? 0) }} poin)
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="reward_item_id" class="block text-sm font-medium text-slate-700 mb-1">Item Hadiah / Sembako</label>
                    <select id="reward_item_id" name="reward_item_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option value="">-- Pilih Barang --</option>
                        @foreach ($rewardItems as $item)
                            <option value="{{ $item->id }}" {{ old('reward_item_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->name }} — {{ number_format($item->points_required) }} poin (Stok: {{ $item->stock }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="quantity" class="block text-sm font-medium text-slate-700 mb-1">Jumlah Tukar</label>
                    <input id="quantity" type="number" name="quantity" min="1" value="{{ old('quantity', 1) }}" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>

                <button type="submit"
                        class="w-full bg-emerald-700 hover:bg-emerald-800 text-white font-semibold py-2.5 px-4 rounded-lg text-sm transition">
                    Proses Penukaran Poin
                </button>
            </form>
        </div>

        <!-- Form Tambah Item Katalog Hadiah -->
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
            <h2 class="text-lg font-bold text-slate-800 mb-4">Tambah Item Katalog Hadiah</h2>
            <form action="{{ route('reward-items.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nama Barang</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Telur Ayam 1 Kg" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="points_required" class="block text-sm font-medium text-slate-700 mb-1">Harga (Poin)</label>
                        <input id="points_required" type="number" name="points_required" min="1" value="{{ old('points_required') }}" placeholder="180" required
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label for="stock" class="block text-sm font-medium text-slate-700 mb-1">Stok Awal</label>
                        <input id="stock" type="number" name="stock" min="0" value="{{ old('stock', 0) }}" placeholder="10" required
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-slate-700 mb-1">Deskripsi (Opsional)</label>
                    <input id="description" type="text" name="description" value="{{ old('description') }}" placeholder="Keterangan singkat barang"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>

                <button type="submit"
                        class="w-full bg-slate-800 hover:bg-slate-900 text-white font-semibold py-2.5 px-4 rounded-lg text-sm transition">
                    Simpan ke Katalog
                </button>
            </form>
        </div>
    </div>

    <!-- Tabel Katalog Hadiah & Update Stok -->
    <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm overflow-x-auto">
        <h2 class="text-lg font-bold text-slate-800 mb-4">Daftar Katalog Hadiah</h2>
        <table class="w-full text-sm text-left border-collapse">
            <thead>
                <tr class="border-b border-slate-200 text-slate-500 uppercase text-xs">
                    <th class="py-2.5 px-3">Nama Barang</th>
                    <th class="py-2.5 px-3">Poin Dibutuhkan</th>
                    <th class="py-2.5 px-3">Stok</th>
                    <th class="py-2.5 px-3">Deskripsi</th>
                    <th class="py-2.5 px-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($rewardItems as $item)
                    <tr>
                        <td class="py-3 px-3 font-medium text-slate-800">{{ $item->name }}</td>
                        <td class="py-3 px-3">{{ number_format($item->points_required) }} poin</td>
                        <td class="py-3 px-3">
                            <span class="px-2 py-0.5 rounded text-xs font-semibold {{ $item->stock > 0 ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                {{ $item->stock }} unit
                            </span>
                        </td>
                        <td class="py-3 px-3 text-slate-600">{{ $item->description ?? '-' }}</td>
                        <td class="py-3 px-3 text-right">
                            <form action="{{ route('reward-items.destroy', $item) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Hapus item {{ $item->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-medium text-rose-600 hover:underline">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-4 text-center text-slate-500">Belum ada data item hadiah.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Riwayat Transaksi Penukaran Poin -->
    <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm overflow-x-auto">
        <h2 class="text-lg font-bold text-slate-800 mb-4">Riwayat Penukaran Poin</h2>
        <table class="w-full text-sm text-left border-collapse">
            <thead>
                <tr class="border-b border-slate-200 text-slate-500 uppercase text-xs">
                    <th class="py-2.5 px-3">Waktu</th>
                    <th class="py-2.5 px-3">Nasabah</th>
                    <th class="py-2.5 px-3">Barang</th>
                    <th class="py-2.5 px-3">Jumlah</th>
                    <th class="py-2.5 px-3">Total Poin</th>
                    <th class="py-2.5 px-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($redemptions as $redemption)
                    <tr>
                        <td class="py-3 px-3 text-slate-500">{{ $redemption->created_at?->format('d M Y H:i') ?? '-' }}</td>
                        <td class="py-3 px-3 font-medium text-slate-800">{{ $redemption->user?->name ?? '-' }}</td>
                        <td class="py-3 px-3">{{ $redemption->rewardItem?->name ?? '-' }}</td>
                        <td class="py-3 px-3">{{ $redemption->quantity }}</td>
                        <td class="py-3 px-3 font-semibold text-amber-700">-{{ number_format($redemption->total_points ?? $redemption->total_points_used ?? 0) }} poin</td>
                        <td class="py-3 px-3">
                            <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800 capitalize">
                                {{ $redemption->status }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-4 text-center text-slate-500">Belum ada riwayat penukaran poin.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection