@extends('layouts.app')

@section('title', 'Edit Barang - ' . $item->name)

@section('navigation')
    <a
        href="{{ route('dashboard') }}"
        class="rounded-xl px-3.5 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-100 hover:text-slate-900"
    >
        Dashboard
    </a>
    <a
        href="{{ route('items.index') }}"
        class="rounded-xl bg-teal-50 px-3.5 py-2 text-xs font-semibold text-teal-700"
    >
        Data Barang
    </a>
    <a
        href="{{ url('/movements') }}"
        class="rounded-xl px-3.5 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-100 hover:text-slate-900"
    >
        Mutasi Stok
    </a>
@endsection

@section('header')
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <span class="inline-flex items-center rounded-full border border-teal-200 bg-teal-50 px-3 py-0.5 text-xs font-semibold text-teal-700">
                Master Gudang ATK
            </span>
            <h1 class="mt-1.5 text-2xl font-bold tracking-tight text-slate-900">
                Edit Barang: {{ $item->name }}
            </h1>
            <p class="mt-0.5 text-sm text-slate-500">
                Perbarui informasi master barang. Saldo stok tidak dapat diubah langsung dari halaman edit.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a
                href="{{ route('items.show', $item) }}"
                class="inline-flex items-center justify-center rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
            >
                Lihat Detail
            </a>
            <a
                href="{{ route('items.index') }}"
                class="inline-flex items-center justify-center rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
            >
                &larr; Kembali
            </a>
        </div>
    </div>
@endsection

@section('content')
    <div class="mx-auto max-w-2xl space-y-6">
        {{-- Ringkasan Saldo Stok Read-Only --}}
        <div class="flex items-center justify-between gap-4 rounded-3xl border border-slate-200/80 bg-white px-6 py-4 shadow-sm">
            <div>
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">
                    Saldo Stok Saat Ini (Read-Only)
                </div>
                <div class="mt-1 text-xl font-extrabold text-slate-900">
                    {{ number_format($item->current_stock) }}
                    <span class="text-xs font-semibold text-slate-500">{{ $item->unit }}</span>
                </div>
            </div>

            <a
                href="{{ url('/movements') }}"
                class="rounded-xl border border-indigo-200 bg-indigo-50 px-3.5 py-2 text-xs font-semibold text-indigo-700 transition hover:bg-indigo-100"
            >
                Catat Mutasi Stok
            </a>
        </div>

        {{-- Form Edit Master Barang --}}
        <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm sm:p-8">
            <form method="POST" action="{{ route('items.update', $item) }}" class="space-y-6">
                @csrf
                @method('PUT')

                {{-- Kode Barang --}}
                <div>
                    <label for="code" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                        Kode Barang <span class="text-rose-600">*</span>
                    </label>
                    <input
                        type="text"
                        id="code"
                        name="code"
                        value="{{ old('code', $item->code) }}"
                        required
                        class="mt-2 block w-full rounded-2xl border {{ $errors->has('code') ? 'border-rose-300 bg-rose-50/40 text-rose-900 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-200 bg-slate-50/50 text-slate-900 focus:border-teal-500 focus:bg-white focus:ring-teal-500/20' }} px-4 py-3 text-sm font-medium transition focus:outline-none focus:ring-4"
                    >
                    @error('code')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Nama Barang --}}
                <div>
                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                        Nama Barang <span class="text-rose-600">*</span>
                    </label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $item->name) }}"
                        required
                        class="mt-2 block w-full rounded-2xl border {{ $errors->has('name') ? 'border-rose-300 bg-rose-50/40 text-rose-900 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-200 bg-slate-50/50 text-slate-900 focus:border-teal-500 focus:bg-white focus:ring-teal-500/20' }} px-4 py-3 text-sm font-medium transition focus:outline-none focus:ring-4"
                    >
                    @error('name')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Satuan & Stok Minimum --}}
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="unit" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                            Satuan <span class="text-rose-600">*</span>
                        </label>
                        <input
                            type="text"
                            id="unit"
                            name="unit"
                            value="{{ old('unit', $item->unit) }}"
                            required
                            class="mt-2 block w-full rounded-2xl border {{ $errors->has('unit') ? 'border-rose-300 bg-rose-50/40 text-rose-900 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-200 bg-slate-50/50 text-slate-900 focus:border-teal-500 focus:bg-white focus:ring-teal-500/20' }} px-4 py-3 text-sm font-medium transition focus:outline-none focus:ring-4"
                        >
                        @error('unit')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="min_stock" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                            Batas Stok Minimum <span class="text-rose-600">*</span>
                        </label>
                        <input
                            type="number"
                            id="min_stock"
                            name="min_stock"
                            value="{{ old('min_stock', $item->min_stock) }}"
                            min="0"
                            step="1"
                            required
                            class="mt-2 block w-full rounded-2xl border {{ $errors->has('min_stock') ? 'border-rose-300 bg-rose-50/40 text-rose-900 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-200 bg-slate-50/50 text-slate-900 focus:border-teal-500 focus:bg-white focus:ring-teal-500/20' }} px-4 py-3 text-sm font-medium transition focus:outline-none focus:ring-4"
                        >
                        @error('min_stock')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Tombol Aksi --}}
                <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end">
                    <a
                        href="{{ route('items.index') }}"
                        class="inline-flex items-center justify-center rounded-2xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
                    >
                        Batal
                    </a>
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center rounded-2xl bg-gradient-to-r from-teal-600 to-indigo-600 px-6 py-2.5 text-sm font-semibold text-white shadow-md shadow-teal-600/20 transition hover:from-teal-700 hover:to-indigo-700"
                    >
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection