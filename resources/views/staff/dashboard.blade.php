@extends('layouts.app')

@section('title', 'Dashboard Staf')

@section('navigation')
    <a
        href="{{ route('dashboard') }}"
        class="rounded-xl bg-teal-50 px-3.5 py-2 text-xs font-semibold text-teal-700"
    >
        Dashboard
    </a>
    <a
        href="{{ route('items.index') }}"
        class="rounded-xl px-3.5 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-100 hover:text-slate-900"
    >
        Data Barang
    </a>
    <a
        href="{{ route('stock-movements.index') }}"
        class="rounded-xl px-3.5 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-100 hover:text-slate-900"
    >
        Mutasi Stok
    </a>
@endsection

@section('header')
    <div>
        <span class="inline-flex items-center rounded-full border border-teal-200 bg-teal-50 px-3 py-0.5 text-xs font-semibold text-teal-700">
            Workspace Staf Gudang
        </span>
        <h1 class="mt-1.5 text-2xl font-bold tracking-tight text-slate-900">
            Halo, {{ auth()->user()->name ?? 'Petugas' }}
        </h1>
        <p class="mt-0.5 text-sm text-slate-500">
            Pilih menu utama untuk mengelola barang ATK atau mencatat mutasi stok harian.
        </p>
    </div>
@endsection

@section('content')
    <div class="grid gap-6 md:grid-cols-2">
        {{-- Menu Utama 1: Data Barang --}}
        <a
            href="{{ route('items.index') }}"
            class="group flex flex-col justify-between rounded-3xl border border-slate-200/80 bg-white p-8 shadow-sm transition hover:-translate-y-0.5 hover:border-teal-300 hover:shadow-xl hover:shadow-teal-900/5"
        >
            <div>
                <div class="flex h-13 w-13 items-center justify-center rounded-2xl bg-teal-50 text-teal-600 transition group-hover:bg-gradient-to-tr group-hover:from-teal-600 group-hover:to-indigo-600 group-hover:text-white">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </div>

                <h2 class="mt-5 text-xl font-bold text-slate-900 group-hover:text-teal-700 transition">
                    Data Barang
                </h2>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">
                    Lihat daftar barang ATK (kode, nama, satuan, dan batas minimum), tambah barang baru, atau ubah data master tanpa mengubah saldo stok langsung.
                </p>
            </div>

            <div class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-teal-700">
                <span>Kelola Data Barang</span>
                <svg class="h-4 w-4 transition group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                </svg>
            </div>
        </a>

        {{-- Menu Utama 2: Mutasi Stok --}}
        <a
            href="{{ route('stock-movements.index') }}"
            class="group flex flex-col justify-between rounded-3xl border border-slate-200/80 bg-white p-8 shadow-sm transition hover:-translate-y-0.5 hover:border-indigo-300 hover:shadow-xl hover:shadow-indigo-900/5"
        >
            <div>
                <div class="flex h-13 w-13 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600 transition group-hover:bg-gradient-to-tr group-hover:from-teal-600 group-hover:to-indigo-600 group-hover:text-white">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                    </svg>
                </div>

                <h2 class="mt-5 text-xl font-bold text-slate-900 group-hover:text-indigo-700 transition">
                    Mutasi Stok
                </h2>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">
                    Catat barang masuk, barang keluar, maupun koreksi stok secara permanen dengan validasi anti stok minus dan rekam jejak petugas.
                </p>
            </div>

            <div class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-indigo-700">
                <span>Catat Mutasi Stok</span>
                <svg class="h-4 w-4 transition group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                </svg>
            </div>
        </a>
    </div>
@endsection