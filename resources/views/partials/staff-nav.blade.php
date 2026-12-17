<a
    href="{{ url('/staff/dashboard') }}"
    class="shrink-0 rounded-xl px-3.5 py-2 text-xs font-semibold transition {{ request()->is('staff/dashboard') ? 'bg-teal-50 text-teal-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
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
    href="{{ url('/movements') }}"
    class="shrink-0 rounded-xl px-3.5 py-2 text-xs font-semibold transition {{ request()->is('movements*') ? 'bg-teal-50 text-teal-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
>
    Mutasi Stok
</a>