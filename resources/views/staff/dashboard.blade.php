@extends('layouts.app')

@section('title', 'Dashboard Staf')

@section('header')
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">
            Dashboard Staf
        </h1>
        <p class="mt-0.5 text-sm text-slate-500">
            Halaman test login petugas gudang.
        </p>
    </div>
@endsection

@section('content')
    <div class="rounded-3xl border border-slate-200/80 bg-white p-8 shadow-sm">
        <span class="inline-flex items-center rounded-full border border-teal-200 bg-teal-50 px-3 py-0.5 text-xs font-semibold text-teal-700">
            Login Berhasil
        </span>

        <h2 class="mt-4 text-xl font-bold text-slate-900">
            Halo, {{ auth()->user()->name ?? 'Petugas' }}
        </h2>
        <p class="mt-2 text-sm text-slate-600">
            Anda sudah berhasil masuk ke sistem Stok Gudang Toko ATK. Fitur barang, mutasi masuk/keluar, dan rekap akan kita pasang bertahap setelah ini.
        </p>
    </div>
@endsection