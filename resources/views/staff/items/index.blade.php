@extends('layouts.app')

@section('title', 'Data Barang')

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
                Data Barang
            </h1>
            <p class="mt-0.5 text-sm text-slate-500">
                Klik salah satu kartu barang untuk melihat detail dan riwayat mutasinya.
            </p>
        </div>

        <a
            href="{{ route('items.create') }}"
            class="inline-flex items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-teal-600 to-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-md shadow-teal-600/20 transition hover:from-teal-700 hover:to-indigo-700"
        >
            <span>+ Tambah Barang</span>
        </a>
    </div>
@endsection

@section('content')
    @if (session('success'))
        <div class="mb-6 flex items-center gap-2.5 rounded-2xl border border-teal-200 bg-teal-50 px-4 py-3.5 text-sm font-medium text-teal-800 shadow-sm">
            <svg class="h-5 w-5 shrink-0 text-teal-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="mb-6 flex items-center gap-2.5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3.5 text-sm font-medium text-rose-800 shadow-sm">
            <svg class="h-5 w-5 shrink-0 text-rose-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if ($items->count() > 0)
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($items as $item)
                @php
                    $isLow = $item->current_stock < $item->min_stock;
                @endphp

                <div class="group relative flex flex-col justify-between rounded-3xl border {{ $isLow ? 'border-rose-200/90 bg-rose-50/30 hover:border-rose-300' : 'border-slate-200/80 bg-white hover:border-teal-300' }} p-6 shadow-sm transition hover:-translate-y-0.5 hover:shadow-xl hover:shadow-slate-900/5">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="inline-flex items-center rounded-xl bg-slate-100 px-3 py-1 text-xs font-bold tracking-wide text-slate-700">
                                {{ $item->code }}
                            </span>

                            @if ($isLow)
                                <span class="inline-flex items-center rounded-full bg-rose-100 px-2.5 py-0.5 text-xs font-semibold text-rose-700">
                                    Stok Menipis
                                </span>
                            @else
                                <span class="inline-flex items-center rounded-full bg-teal-50 px-2.5 py-0.5 text-xs font-semibold text-teal-700">
                                    Aman
                                </span>
                            @endif
                        </div>

                        {{-- Link utama membentang ke seluruh card menuju halaman show --}}
                        <h2 class="mt-4 text-lg font-bold text-slate-900 transition group-hover:text-teal-700">
                            <a href="{{ route('items.show', $item) }}" class="focus:outline-none">
                                <span class="absolute inset-0 z-0" aria-hidden="true"></span>
                                {{ $item->name }}
                            </a>
                        </h2>

                        <div class="mt-4 flex items-baseline justify-between rounded-2xl {{ $isLow ? 'bg-rose-100/60' : 'bg-slate-50' }} px-4 py-3">
                            <div>
                                <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Saldo Stok</div>
                                <div class="mt-0.5 text-2xl font-extrabold {{ $isLow ? 'text-rose-700' : 'text-slate-900' }}">
                                    {{ number_format($item->current_stock) }}
                                    <span class="text-xs font-semibold text-slate-500">{{ $item->unit }}</span>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Stok Min</div>
                                <div class="mt-0.5 text-sm font-bold text-slate-700">
                                    {{ number_format($item->min_stock) }} {{ $item->unit }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="relative z-10 mt-5 flex items-center justify-between border-t border-slate-100 pt-4 text-xs">
                        <a
                            href="{{ route('items.show', $item) }}"
                            class="font-semibold text-teal-700 hover:text-teal-800"
                        >
                            Lihat Detail &rarr;
                        </a>

                        <a
                            href="{{ route('items.edit', $item) }}"
                            class="rounded-xl border border-slate-200 bg-white px-3 py-1.5 font-semibold text-slate-700 transition hover:border-indigo-300 hover:bg-indigo-50 hover:text-indigo-700"
                        >
                            Edit
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Paginasi --}}
        @if ($items->hasPages())
            <div class="mt-8 rounded-3xl border border-slate-200/80 bg-white px-5 py-4 shadow-sm">
                {{ $items->links() }}
            </div>
        @endif
    @else
        <div class="rounded-3xl border border-dashed border-slate-300 bg-white p-12 text-center shadow-sm">
            <h2 class="text-lg font-bold text-slate-900">Belum Ada Data Barang</h2>
            <p class="mt-1.5 text-sm text-slate-500">
                Tambahkan barang ATK pertama untuk mulai mencatat stok dan mutasi gudang.
            </p>
            <a
                href="{{ route('items.create') }}"
                class="mt-5 inline-flex items-center gap-2 rounded-2xl bg-gradient-to-r from-teal-600 to-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-md shadow-teal-600/20 transition hover:from-teal-700 hover:to-indigo-700"
            >
                <span>+ Tambah Barang</span>
            </a>
        </div>
    @endif
@endsection