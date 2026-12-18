@extends('layouts.app')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-teal-600">
                Inventory Audit Trail
            </p>
            <h2 class="font-bold text-2xl text-slate-900 leading-tight">
                {{ __('Record Stock Movement') }}
            </h2>
        </div>
        <a
            href="{{ route('stock-movements.index') }}"
            class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-sm font-medium text-slate-700 shadow-sm hover:bg-slate-50 hover:text-slate-900 transition"
        >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            {{ __('Back to Movements') }}
        </a>
    </div>
@endsection

@section('content')
    <div class="py-10">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('error'))
                <div class="flex items-start gap-3 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-sm text-rose-800 shadow-sm">
                    <svg class="w-5 h-5 text-rose-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-sm text-rose-800 shadow-sm">
                    <p class="font-semibold mb-1">Please check your input:</p>
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/60 border border-slate-100 overflow-hidden">
                {{-- Top Accent Banner --}}
                <div class="bg-gradient-to-r from-teal-600 via-sky-600 to-indigo-600 px-6 py-5 sm:px-8 text-white">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-semibold">New Append-Only Entry</h3>
                            <p class="text-sm text-sky-100 mt-0.5">
                                Every recorded movement updates current stock atomically and cannot be altered later.
                            </p>
                        </div>
                        <span class="hidden sm:inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white/15 backdrop-blur border border-white/25">
                            Audit Ready
                        </span>
                    </div>
                </div>

                <form
                    action="{{ route('stock-movements.store') }}"
                    method="POST"
                    class="p-6 sm:p-8 space-y-7"
                >
                    @csrf

                    <input
                        type="hidden"
                        name="idempotency_key"
                        value="{{ old('idempotency_key', $idempotencyKey ?? '') }}"
                    >

                    {{-- Item Selection --}}
                    <div class="space-y-2">
                        <label for="item_id" class="block text-sm font-semibold text-slate-800">
                            Select Item <span class="text-rose-500">*</span>
                        </label>
                        <select
                            name="item_id"
                            id="item_id"
                            required
                            class="block w-full rounded-2xl border-slate-300 bg-slate-50/70 px-4 py-3 text-sm text-slate-900 shadow-sm focus:border-teal-500 focus:bg-white focus:ring-2 focus:ring-teal-500/20 transition"
                        >
                            <option value="">-- Choose an item from inventory --</option>
                            @foreach ($items as $item)
                                <option
                                    value="{{ $item->id }}"
                                    data-stock="{{ $item->current_stock }}"
                                    @selected((string) old('item_id') === (string) $item->id)
                                >
                                    {{ $item->code }} — {{ $item->name }} (Current Stock: {{ $item->current_stock }})
                                </option>
                            @endforeach
                        </select>
                        @error('item_id')
                            <p class="text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Movement Type Radio Cards --}}
                    <div class="space-y-3">
                        <label class="block text-sm font-semibold text-slate-800">
                            Movement Type <span class="text-rose-500">*</span>
                        </label>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            {{-- IN --}}
                            <label class="relative cursor-pointer group">
                                <input
                                    type="radio"
                                    name="type"
                                    value="in"
                                    class="peer sr-only"
                                    required
                                    @checked(old('type', 'in') === 'in')
                                >
                                <div class="p-4 rounded-2xl border-2 border-slate-200 bg-white transition peer-checked:border-emerald-500 peer-checked:bg-emerald-50/60 peer-checked:shadow-md peer-checked:shadow-emerald-100 hover:border-slate-300">
                                    <div class="flex items-center gap-3">
                                        <span class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-lg">
                                            +
                                        </span>
                                        <div>
                                            <p class="text-sm font-bold text-slate-900">Stock In</p>
                                            <p class="text-xs text-slate-500">Add new stock</p>
                                        </div>
                                    </div>
                                </div>
                            </label>

                            {{-- OUT --}}
                            <label class="relative cursor-pointer group">
                                <input
                                    type="radio"
                                    name="type"
                                    value="out"
                                    class="peer sr-only"
                                    @checked(old('type') === 'out')
                                >
                                <div class="p-4 rounded-2xl border-2 border-slate-200 bg-white transition peer-checked:border-rose-500 peer-checked:bg-rose-50/60 peer-checked:shadow-md peer-checked:shadow-rose-100 hover:border-slate-300">
                                    <div class="flex items-center gap-3">
                                        <span class="w-9 h-9 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center font-bold text-lg">
                                            &minus;
                                        </span>
                                        <div>
                                            <p class="text-sm font-bold text-slate-900">Stock Out</p>
                                            <p class="text-xs text-slate-500">Reduce stock</p>
                                        </div>
                                    </div>
                                </div>
                            </label>

                            {{-- ADJUSTMENT --}}
                            <label class="relative cursor-pointer group">
                                <input
                                    type="radio"
                                    name="type"
                                    value="adjustment"
                                    class="peer sr-only"
                                    @checked(old('type') === 'adjustment')
                                >
                                <div class="p-4 rounded-2xl border-2 border-slate-200 bg-white transition peer-checked:border-indigo-500 peer-checked:bg-indigo-50/60 peer-checked:shadow-md peer-checked:shadow-indigo-100 hover:border-slate-300">
                                    <div class="flex items-center gap-3">
                                        <span class="w-9 h-9 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-sm">
                                            &plusmn;
                                        </span>
                                        <div>
                                            <p class="text-sm font-bold text-slate-900">Adjustment</p>
                                            <p class="text-xs text-slate-500">Stock opname</p>
                                        </div>
                                    </div>
                                </div>
                            </label>
                        </div>
                        @error('type')
                            <p class="text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Quantity & Target Stock --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 p-5 rounded-2xl bg-slate-50 border border-slate-200/80">
                        <div class="space-y-2">
                            <label for="quantity" class="block text-sm font-semibold text-slate-800">
                                Quantity / Delta
                            </label>
                            <input
                                type="number"
                                name="quantity"
                                id="quantity"
                                value="{{ old('quantity') }}"
                                step="1"
                                placeholder="e.g. 10 or -2"
                                class="block w-full rounded-xl border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 transition"
                            >
                            <p class="text-xs text-slate-500">
                                Positive number for <span class="font-semibold text-emerald-700">Stock In</span> / <span class="font-semibold text-rose-700">Stock Out</span>, or signed delta for adjustment.
                            </p>
                            @error('quantity')
                                <p class="text-xs font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-2">
                            <label for="target_stock" class="block text-sm font-semibold text-slate-800">
                                Target Stock <span class="text-xs font-normal text-slate-400">(Adjustment only)</span>
                            </label>
                            <input
                                type="number"
                                name="target_stock"
                                id="target_stock"
                                value="{{ old('target_stock') }}"
                                min="0"
                                step="1"
                                placeholder="e.g. 25"
                                class="block w-full rounded-xl border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition"
                            >
                            <p class="text-xs text-slate-500">
                                Optional: fill this to set the exact final stock count directly.
                            </p>
                            @error('target_stock')
                                <p class="text-xs font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Note --}}
                    <div class="space-y-2">
                        <label for="note" class="block text-sm font-semibold text-slate-800">
                            Audit Note <span class="text-xs font-normal text-slate-400">(Recommended)</span>
                        </label>
                        <textarea
                            name="note"
                            id="note"
                            rows="3"
                            placeholder="Example: Restock from supplier invoice #INV-2026-014, or monthly stock opname adjustment..."
                            class="block w-full rounded-2xl border-slate-300 bg-slate-50/70 px-4 py-3 text-sm text-slate-900 shadow-sm focus:border-teal-500 focus:bg-white focus:ring-2 focus:ring-teal-500/20 transition"
                        >{{ old('note') }}</textarea>
                        @error('note')
                            <p class="text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Actions --}}
                    <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3 pt-4 border-t border-slate-100">
                        <p class="text-xs text-slate-400 flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                            Protected with idempotency key &amp; atomic DB lock
                        </p>

                        <div class="flex items-center justify-end gap-3">
                            <a
                                href="{{ route('stock-movements.index') }}"
                                class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-white border border-slate-200 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition"
                            >
                                Cancel
                            </a>
                            <button
                                type="submit"
                                class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl bg-gradient-to-r from-teal-600 to-indigo-600 text-sm font-semibold text-white shadow-lg shadow-teal-500/25 hover:from-teal-700 hover:to-indigo-700 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2 transition"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Save Movement
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection