@extends('layouts.app')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-teal-600">
                Inventory Summary
            </p>
            <h2 class="font-bold text-2xl text-slate-900 leading-tight">
                {{ __('Item Stock Recap') }}
            </h2>
        </div>
        <a
            href="{{ route('stock-movements.index') }}"
            class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition"
        >
            {{ __('Back to Ledger') }}
        </a>
    </div>
@endsection

@section('content')
    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <form method="GET" class="bg-white rounded-3xl p-5 border border-slate-100 shadow-sm flex flex-wrap items-end gap-4">
                <div>
                    <label for="from" class="block text-xs font-semibold text-slate-600 uppercase">From</label>
                    <input type="date" id="from" name="from" value="{{ request('from') }}" class="mt-1 rounded-xl border-slate-300 text-sm">
                </div>
                <div>
                    <label for="to" class="block text-xs font-semibold text-slate-600 uppercase">To</label>
                    <input type="date" id="to" name="to" value="{{ request('to') }}" class="mt-1 rounded-xl border-slate-300 text-sm">
                </div>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-teal-600 to-indigo-600 text-sm font-semibold text-white">
                    Filter
                </button>
            </form>

            <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/60 border border-slate-100 overflow-hidden">
                <div class="p-4 sm:p-6 overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead>
                            <tr class="bg-slate-900 text-slate-100">
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Item</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold uppercase">In</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold uppercase">Out</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold uppercase">Adj</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold uppercase">Tx</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold uppercase">Current Stock</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($recaps as $row)
                                <tr class="hover:bg-sky-50/50">
                                    <td class="px-4 py-3">
                                        <span class="font-mono text-xs font-semibold px-2 py-0.5 rounded bg-slate-100 mr-1.5">{{ $row->code }}</span>
                                        <span class="font-semibold text-slate-900">{{ $row->name }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-right font-semibold text-emerald-700">+{{ $row->total_in }}</td>
                                    <td class="px-4 py-3 text-right font-semibold text-rose-700">-{{ $row->total_out }}</td>
                                    <td class="px-4 py-3 text-right font-semibold text-indigo-700">
                                        {{ $row->total_adjustment > 0 ? '+' . $row->total_adjustment : $row->total_adjustment }}
                                    </td>
                                    <td class="px-4 py-3 text-right text-slate-600">{{ $row->movement_count }}</td>
                                    <td class="px-4 py-3 text-right">
                                        <span class="px-2.5 py-1 rounded-lg bg-teal-50 text-teal-800 font-bold tabular-nums">
                                            {{ $row->current_stock }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center text-slate-500">No items found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection