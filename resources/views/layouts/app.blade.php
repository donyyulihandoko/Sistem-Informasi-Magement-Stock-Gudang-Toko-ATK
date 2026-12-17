<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Stok Gudang ATK</title>

    @if (file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-50 via-teal-50/30 to-indigo-50/50 text-slate-800 antialiased flex flex-col">

    {{-- Top Navigation --}}
    <header class="sticky top-0 z-30 border-b border-slate-200/80 bg-white/85 backdrop-blur-md">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3.5 sm:px-6 lg:px-8">
            <div class="flex items-center gap-6">
                <a href="{{ url('/dashboard') }}" class="flex items-center gap-3 shrink-0">
                    <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-gradient-to-tr from-teal-600 to-indigo-600 text-white shadow-md shadow-teal-600/20">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                    <div>
                        <div class="text-sm font-bold tracking-tight text-slate-900">Gudang ATK</div>
                        <div class="text-[11px] font-medium text-slate-500">Sistem Stok Teraudit</div>
                    </div>
                </a>

                @hasSection('navigation')
                    <nav class="hidden md:flex items-center gap-1.5">
                        @yield('navigation')
                    </nav>
                @endif
            </div>

            <div class="flex items-center gap-3 sm:gap-4">
                @auth
                    <div class="hidden sm:block text-right">
                        <div class="text-sm font-semibold text-slate-800 leading-tight">
                            {{ auth()->user()->name }}
                        </div>
                        <div class="text-[11px] font-medium text-teal-700 capitalize">
                            {{ auth()->user()->role ?? 'Petugas' }}
                        </div>
                    </div>

                    <form method="POST" action="{{ url('/logout') }}">
                        @csrf
                        <button
                            type="submit"
                            class="inline-flex items-center gap-1.5 rounded-2xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-sm transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-700 cursor-pointer"
                        >
                            <span>Keluar</span>
                        </button>
                    </form>
                @endauth
            </div>
        </div>

        @hasSection('navigation')
            <div class="border-t border-slate-100 px-4 py-2 md:hidden overflow-x-auto">
                <nav class="flex items-center gap-2">
                    @yield('navigation')
                </nav>
            </div>
        @endif
    </header>

    {{-- Optional Page Header --}}
    @hasSection('header')
        <div class="border-b border-slate-200/60 bg-white/60">
            <div class="mx-auto max-w-7xl px-4 py-5 sm:px-6 lg:px-8">
                @yield('header')
            </div>
        </div>
    @endif

    {{-- Main Workspace --}}
    <main class="flex-1">
        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            @yield('content')
        </div>
    </main>

    {{-- Footer --}}
    <footer class="border-t border-slate-200/70 bg-white/75 py-5 text-center text-xs text-slate-500">
        © {{ date('Y') }} Sistem Stok Gudang Toko ATK • Semua mutasi tercatat per akun petugas
    </footer>

</body>
</html>