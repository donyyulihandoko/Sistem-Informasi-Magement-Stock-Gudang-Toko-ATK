@extends('layouts.guest')
@section('content')
     <div class="rounded-3xl bg-white/95 backdrop-blur p-8 shadow-xl shadow-slate-900/5 border border-slate-200/80">
        {{-- Header Brand --}}
        <div class="flex items-center gap-3.5 mb-7">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-tr from-teal-600 to-indigo-600 text-white shadow-md shadow-teal-600/20">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
            </div>
            <div>
                <span class="inline-flex items-center rounded-full bg-teal-50 px-2.5 py-0.5 text-xs font-medium text-teal-700 border border-teal-200/70">
                    Toko ATK • Gudang Utama
                </span>
                <h1 class="mt-1 text-xl font-bold tracking-tight text-slate-900">
                    Login Petugas Gudang
                </h1>
            </div>
        </div>

        <p class="text-sm text-slate-500 mb-6 leading-relaxed">
            Masuk dengan akun petugas untuk mencatat barang masuk, barang keluar, dan rekap stok secara teraudit.
        </p>

        {{-- Status Session (misal setelah reset password) --}}
        @if (session('status'))
            <div class="mb-5 rounded-2xl bg-teal-50 border border-teal-200 px-4 py-3 text-sm text-teal-800">
                {{ session('status') }}
            </div>
        @endif

        {{-- Error Umum --}}
        @if ($errors->any())
            <div class="mb-5 rounded-2xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-700">
                Email atau password belum sesuai. Silakan periksa kembali.
            </div>
        @endif

        <form method="POST" action="{{ url('/login') }}" class="space-y-5">
            @csrf

            {{-- Email --}}
            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Email Petugas
                </label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="petugas@tokoatk.local"
                    class="w-full rounded-2xl border border-slate-300 bg-slate-50/60 px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 transition focus:border-teal-600 focus:bg-white focus:outline-none focus:ring-4 focus:ring-teal-500/15"
                >
                @error('email')
                    <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password --}}
            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Password
                </label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="••••••••"
                    class="w-full rounded-2xl border border-slate-300 bg-slate-50/60 px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 transition focus:border-teal-600 focus:bg-white focus:outline-none focus:ring-4 focus:ring-teal-500/15"
                >
                @error('password')
                    <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Remember Me --}}
            <div class="flex items-center justify-between pt-0.5">
                <label class="inline-flex items-center gap-2.5 cursor-pointer select-none">
                    <input
                        type="checkbox"
                        name="remember"
                        class="h-4 w-4 rounded border-slate-300 text-teal-600 focus:ring-teal-500"
                    >
                    <span class="text-sm text-slate-600">Ingat sesi saya</span>
                </label>
            </div>

            {{-- Tombol Submit --}}
            <button
                type="submit"
                class="w-full rounded-2xl bg-gradient-to-r from-teal-600 to-indigo-600 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-teal-600/20 transition hover:from-teal-700 hover:to-indigo-700 focus:outline-none focus:ring-4 focus:ring-teal-500/25 active:scale-[0.99] cursor-pointer"
            >
                Masuk ke Sistem Gudang
            </button>
        </form>

        {{-- Footer Info --}}
        <div class="mt-7 pt-5 border-t border-slate-100 text-center text-xs text-slate-400">
            Setiap aktivitas mutasi stok tercatat otomatis sesuai akun yang login.
        </div>
    </div>
@endsection
