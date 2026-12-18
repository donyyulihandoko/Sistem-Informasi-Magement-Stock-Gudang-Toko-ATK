@extends('layouts.app')



@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-teal-600">
                Inventory Audit Trail
            </p>
            <h2 class="font-bold text-2xl text-slate-900 leading-tight">
                {{ __('Stock Movements') }}
            </h2>
        </div>
        <a
            href="{{ route('stock-movements.create') }}"
            class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-teal-600 to-indigo-600 text-sm font-semibold text-white shadow-lg shadow-teal-500/25 hover:from-teal-700 hover:to-indigo-700 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2 transition"
        >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            {{ __('Record Movement') }}
        </a>
    </div>
@endsection

@section('content')
    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="flex items-start gap-3 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-sm text-emerald-900 shadow-sm">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="flex items-start gap-3 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-sm text-rose-900 shadow-sm">
                    <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="font-medium">{{ session('error') }}</span>
                </div>
            @endif

            {{-- Summary Strip --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="rounded-2xl bg-white border border-slate-100 p-4 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Logged Entries</p>
                        <p class="text-2xl font-bold text-slate-900 mt-1">{{ $movements->total() }}</p>
                    </div>
                    <span class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-sm">
                        #
                    </span>
                </div>

                <div class="rounded-2xl bg-white border border-slate-100 p-4 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Current Page</p>
                        <p class="text-2xl font-bold text-slate-900 mt-1">
                            {{ $movements->currentPage() }} <span class="text-sm font-normal text-slate-400">/ {{ $movements->lastPage() }}</span>
                        </p>
                    </div>
                    <span class="w-10 h-10 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center font-bold text-xs">
                        PG
                    </span>
                </div>

                <div class="rounded-2xl bg-white border border-slate-100 p-4 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Ledger Policy</p>
                        <p class="text-sm font-bold text-slate-800 mt-1.5">Append-Only Immutable</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-sky-100 text-sky-800">
                        Locked
                    </span>
                </div>
            </div>

            <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/60 border border-slate-100 overflow-hidden">
                {{-- Top Accent Banner --}}
                <div class="bg-gradient-to-r from-teal-600 via-sky-600 to-indigo-600 px-6 py-4 sm:px-8 text-white flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <div>
                        <h3 class="text-base font-semibold">Movement Ledger</h3>
                        <p class="text-xs text-sky-100">
                            Chronological snapshot of before and after stock balances per transaction.
                        </p>
                    </div>
                    <span class="inline-flex items-center self-start sm:self-auto px-3 py-1 rounded-full text-xs font-semibold bg-white/15 border border-white/25">
                        {{ $movements->count() }} shown
                    </span>
                </div>

                <div class="p-4 sm:p-6 overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead>
                            <tr class="bg-slate-900 text-slate-100">
                                <th class="px-4 py-3.5 text-left text-xs font-semibold uppercase tracking-wider rounded-tl-xl">Date</th>
                                <th class="px-4 py-3.5 text-left text-xs font-semibold uppercase tracking-wider">Item</th>
                                <th class="px-4 py-3.5 text-left text-xs font-semibold uppercase tracking-wider">Type</th>
                                <th class="px-4 py-3.5 text-right text-xs font-semibold uppercase tracking-wider">Qty</th>
                                <th class="px-4 py-3.5 text-right text-xs font-semibold uppercase tracking-wider">Before</th>
                                <th class="px-4 py-3.5 text-right text-xs font-semibold uppercase tracking-wider">After</th>
                                <th class="px-4 py-3.5 text-left text-xs font-semibold uppercase tracking-wider">By</th>
                                <th class="px-4 py-3.5 text-left text-xs font-semibold uppercase tracking-wider rounded-tr-xl">Note</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse ($movements as $movement)
                                <tr class="hover:bg-sky-50/50 transition">
                                    <td class="px-4 py-3.5 whitespace-nowrap text-slate-600 font-mono text-xs">
                                        {{ $movement->created_at?->format('Y-m-d H:i') }}
                                    </td>
                                    <td class="px-4 py-3.5 whitespace-nowrap">
                                        <span class="font-mono text-xs font-semibold px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 mr-1.5">
                                            {{ $movement->item?->code }}
                                        </span>
                                        <span class="font-semibold text-slate-900">
                                            {{ $movement->item?->name }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3.5 whitespace-nowrap">
                                        <span @class([
                                            'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold uppercase tracking-wide',
                                            'bg-emerald-100 text-emerald-800 ring-1 ring-emerald-200' => $movement->type === 'in',
                                            'bg-rose-100 text-rose-800 ring-1 ring-rose-200' => $movement->type === 'out',
                                            'bg-indigo-100 text-indigo-800 ring-1 ring-indigo-200' => $movement->type === 'adjustment',
                                        ])>
                                            <span @class([
                                                'w-1.5 h-1.5 rounded-full',
                                                'bg-emerald-600' => $movement->type === 'in',
                                                'bg-rose-600' => $movement->type === 'out',
                                                'bg-indigo-600' => $movement->type === 'adjustment',
                                            ])></span>
                                            {{ $movement->type }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3.5 whitespace-nowrap text-right font-bold">
                                        @if ($movement->type === 'in')
                                            <span class="text-emerald-700">+{{ $movement->quantity }}</span>
                                        @elseif ($movement->type === 'out')
                                            <span class="text-rose-700">-{{ $movement->quantity }}</span>
                                        @else
                                            <span class="text-indigo-700">
                                                {{ $movement->quantity > 0 ? '+' . $movement->quantity : $movement->quantity }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3.5 whitespace-nowrap text-right text-slate-500 tabular-nums">
                                        {{ $movement->before_stock }}
                                    </td>
                                    <td class="px-4 py-3.5 whitespace-nowrap text-right font-bold text-slate-900 tabular-nums">
                                        <span class="px-2 py-0.5 rounded-lg bg-teal-50 text-teal-800">
                                            {{ $movement->after_stock }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3.5 whitespace-nowrap text-slate-700 font-medium">
                                        {{ $movement->user?->name ?? '-' }}
                                    </td>
                                    <td class="px-4 py-3.5 text-slate-600 max-w-xs truncate" title="{{ $movement->note }}">
                                        {{ $movement->note ?: '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-12 text-center">
                                        <p class="text-sm font-semibold text-slate-700">No stock movements recorded yet.</p>
                                        <p class="text-xs text-slate-400 mt-1">Click "Record Movement" above to create the first audit entry.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    @if ($movements->hasPages())
                        <div class="mt-5 pt-4 border-t border-slate-100">
                            {{ $movements->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection