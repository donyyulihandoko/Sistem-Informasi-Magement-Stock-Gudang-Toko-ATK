@extends('layouts.app')

@section('title', 'Detail Barang - ' . $item->name)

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
                Detail Master Barang
            </span>
            <h1 class="mt-1.5 text-2xl font-bold tracking-tight text-slate-900">
                {{ $item->name }}
            </h1>
            <p class="mt-0.5 text-sm text-slate-500">
                Kode Barang: <span class="font-semibold text-slate-700">{{ $item->code }}</span> &bull; Satuan: <span class="font-semibold text-slate-700">{{ $item->unit }}</span>
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a
                href="{{ route('items.index') }}"
                class="inline-flex items-center justify-center rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
            >
                &larr; Kembali
            </a>

            <a
                href="{{ route('items.edit', $item) }}"
                class="inline-flex items-center justify-center rounded-2xl bg-gradient-to-r from-teal-600 to-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-md shadow-teal-600/20 transition hover:from-teal-700 hover:to-indigo-700"
            >
                Edit Barang
            </a>
        </div>
    </div>
@endsection

@section('content')
    @php
        $isLow = $item->current_stock < $item->min_stock;
        $movements = $item->relationLoaded('stockMovements')
            ? $item->stockMovements
            : $item->stockMovements()->with('user')->latest()->take(20)->get();
    @endphp

    <div class="space-y-6">
        {{-- Ringkasan Stok & Master Data --}}
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm">
                <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Kode Barang</div>
                <div class="mt-2 text-xl font-extrabold text-slate-900">{{ $item->code }}</div>
                <div class="mt-1 text-xs text-slate-500">Kode unik barang ATK</div>
            </div>

            <div class="rounded-3xl border {{ $isLow ? 'border-rose-200 bg-rose-50/40' : 'border-slate-200/80 bg-white' }} p-6 shadow-sm">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Saldo Stok</span>
                    @if ($isLow)
                        <span class="rounded-full bg-rose-100 px-2.5 py-0.5 text-[11px] font-semibold text-rose-700">
                            Stok Menipis
                        </span>
                    @else
                        <span class="rounded-full bg-teal-50 px-2.5 py-0.5 text-[11px] font-semibold text-teal-700">
                            Aman
                        </span>
                    @endif
                </div>
                <div class="mt-2 text-2xl font-extrabold {{ $isLow ? 'text-rose-700' : 'text-slate-900' }}">
                    {{ number_format($item->current_stock) }}
                    <span class="text-sm font-semibold text-slate-500">{{ $item->unit }}</span>
                </div>
                <div class="mt-1 text-xs text-slate-500">Diubah hanya lewat mutasi stok</div>
            </div>

            <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm">
                <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Stok Minimum</div>
                <div class="mt-2 text-2xl font-extrabold text-slate-900">
                    {{ number_format($item->min_stock) }}
                    <span class="text-sm font-semibold text-slate-500">{{ $item->unit }}</span>
                </div>
                <div class="mt-1 text-xs text-slate-500">Batas peringatan stok rendah</div>
            </div>

            <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm">
                <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Satuan</div>
                <div class="mt-2 text-xl font-extrabold text-slate-900">{{ $item->unit }}</div>
                <div class="mt-1 text-xs text-slate-500">Satuan hitung di gudang</div>
            </div>
        </div>

        {{-- Riwayat Mutasi Stok --}}
        <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm">
            <div class="flex flex-col justify-between gap-3 border-b border-slate-100 pb-4 sm:flex-row sm:items-center">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Riwayat Mutasi Stok</h2>
                    <p class="text-xs text-slate-500">
                        Catatan mutasi tersimpan permanen (append-only) untuk audit keluar-masuk barang.
                    </p>
                </div>

                <a
                    href="{{ url('/movements') }}"
                    class="inline-flex items-center justify-center rounded-2xl border border-indigo-200 bg-indigo-50 px-4 py-2 text-xs font-semibold text-indigo-700 transition hover:bg-indigo-100"
                >
                    + Catat Mutasi
                </a>
            </div>

            @if ($movements->count() > 0)
                <div class="mt-4 overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="border-b border-slate-100 text-xs font-semibold uppercase tracking-wider text-slate-400">
                                <th class="px-3 py-3">Waktu</th>
                                <th class="px-3 py-3">Jenis</th>
                                <th class="px-3 py-3 text-right">Jumlah</th>
                                <th class="px-3 py-3">Petugas</th>
                                <th class="px-3 py-3">Catatan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($movements as $movement)
                                @php
                                    $type = $movement->type ?? '-';
                                    $isPositive = in_array($type, ['in', 'adjustment_in']);
                                    $qty = (int) ($movement->quantity ?? 0);
                                @endphp
                                <tr class="hover:bg-slate-50/70">
                                    <td class="whitespace-nowrap px-3 py-3.5 text-xs text-slate-600">
                                        {{ optional($movement->created_at)->format('d M Y H:i') ?? '-' }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-3.5">
                                        <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $isPositive ? 'bg-teal-50 text-teal-700' : 'bg-rose-50 text-rose-700' }}">
                                            {{ $type }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-3.5 text-right font-bold {{ $isPositive ? 'text-teal-700' : 'text-rose-700' }}">
                                        {{ $isPositive ? '+' : '-' }}{{ number_format(abs($qty)) }} {{ $item->unit }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-3.5 text-xs text-slate-700">
                                        {{ $movement->user->name ?? 'Petugas' }}
                                    </td>
                                    <td class="px-3 py-3.5 text-xs text-slate-500">
                                        {{ $movement->note ?? '-' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="py-10 text-center">
                    <p class="text-sm font-medium text-slate-600">Belum ada riwayat mutasi untuk barang ini.</p>
                    <p class="mt-1 text-xs text-slate-400">Saldo stok dapat ditambahkan melalui menu Mutasi Stok.</p>
                </div>
            @endif
        </div>
    </div>
@endsection