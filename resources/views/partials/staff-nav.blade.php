<a
    href="{{ route('dashboard') }}"
    class="shrink-0 rounded-xl px-3.5 py-2 text-xs font-semibold transition {{ request()->routeIs('dashboard') ? 'bg-teal-50 text-teal-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
>
    Dashboard
</a>
<a
    href="{{ route('items.index') }}"
    class="shrink-0 rounded-xl px-3.5 py-2 text-xs font-semibold transition {{ request()->routeIs('items.*') ? 'bg-teal-50 text-teal-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
>
    Data Barang
</a>
<a
    href="{{ route('stock-movements.index') }}"
    class="shrink-0 rounded-xl px-3.5 py-2 text-xs font-semibold transition {{ request()->routeIs('stock-movements.index', 'stock-movements.create', 'stock-movements.store') ? 'bg-teal-50 text-teal-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
>
    Mutasi Stok
</a>
<a
    href="{{ route('stock-movements.recap') }}"
    class="shrink-0 rounded-xl px-3.5 py-2 text-xs font-semibold transition {{ request()->routeIs('stock-movements.recap') ? 'bg-teal-50 text-teal-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
>
    Record Movement
</a>