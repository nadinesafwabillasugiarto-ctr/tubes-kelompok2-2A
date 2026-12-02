@extends('layouts.app')

@section('title', 'Masuk - Bank Sampah Digital (SDG 12)')

@section('content')
<div class="max-w-md mx-auto bg-white rounded-xl border border-slate-200 shadow-sm p-6">
    <h1 class="text-xl font-bold text-slate-800 mb-1">Masuk Akun</h1>
    <p class="text-sm text-slate-500 mb-5">
        Gunakan akun terdaftar pada database seeder untuk masuk ke sistem.
    </p>

    <form method="POST" action="{{ route('login.submit') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none">
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password</label>
            <input type="password" name="password" id="password" required
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-600 focus:outline-none">
        </div>

        <div class="flex items-center justify-between text-sm">
            <label class="inline-flex items-center gap-2 text-slate-600">
                <input type="checkbox" name="remember" class="rounded border-slate-300 text-emerald-700 focus:ring-emerald-600">
                Ingat saya
            </label>
            <a href="{{ route('dashboard') }}" class="text-emerald-700 hover:underline">Kembali ke Dashboard</a>
        </div>

        <button type="submit"
                class="w-full rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white font-medium py-2.5 text-sm transition">
            Masuk
        </button>
    </form>

    <div class="mt-6 pt-4 border-t border-slate-100 text-xs text-slate-500 space-y-1">
        <p class="font-semibold text-slate-600">Contoh akun seeder (password: <code class="bg-slate-100 px-1 py-0.5 rounded">password</code>):</p>
        <p>Inez Eriana: <code class="bg-slate-100 px-1 py-0.5 rounded">inez.eriana@example.com</code></p>
        <p>Nadine Safwabilla: <code class="bg-slate-100 px-1 py-0.5 rounded">nadine.safwabilla@example.com</code></p>
        <p>Titania Putri: <code class="bg-slate-100 px-1 py-0.5 rounded">titania.putri@example.com</code></p>
    </div>
</div>
@endsection