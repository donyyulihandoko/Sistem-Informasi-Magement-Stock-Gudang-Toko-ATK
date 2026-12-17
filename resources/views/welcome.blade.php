<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stok Gudang Toko ATK - Sistem Pencatatan Teraudit</title>

    {{-- Pakai Vite jika aktif, fallback ke CDN Tailwind bila npm/Vite belum jalan --}}
    @if (file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-50 via-teal-50/40 to-indigo-50/60 text-slate-800 antialiased flex flex-col">

    {{-- Navbar --}}
    <header class="sticky top-0 z-30 border-b border-slate-200/70 bg-white/80 backdrop-blur-md">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4">
            <a href="{{ url('/') }}" class="flex items-center gap-3">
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

            <nav class="flex items-center gap-3">
                @auth
                    <a
                        href="{{ url('/dashboard') }}"
                        class="inline-flex items-center gap-2 rounded-2xl bg-gradient-to-r from-teal-600 to-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-md shadow-teal-600/20 transition hover:from-teal-700 hover:to-indigo-700"
                    >
                        <span>Dashboard</span>
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </a>
                @else
                    <a
                        href="{{ route('login') }}"
                        class="inline-flex items-center gap-2 rounded-2xl bg-gradient-to-r from-teal-600 to-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-md shadow-teal-600/20 transition hover:from-teal-700 hover:to-indigo-700"
                    >
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                        </svg>
                        <span>Login Petugas</span>
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    {{-- Hero Section --}}
    <main class="flex-1">
        <section class="mx-auto max-w-6xl px-6 py-16 md:py-24">
            <div class="grid items-center gap-12 lg:grid-cols-12">
                {{-- Kolom Kiri: Copy & CTA --}}
                <div class="lg:col-span-7">
                    <span class="inline-flex items-center gap-2 rounded-full border border-teal-200 bg-teal-50 px-3.5 py-1 text-xs font-semibold text-teal-700">
                        <span class="h-2 w-2 rounded-full bg-teal-500"></span>
                        Toko Alat Tulis • Satu Gudang Terpusat
                    </span>

                    <h1 class="mt-5 text-4xl font-extrabold tracking-tight text-slate-900 sm:text-5xl leading-[1.15]">
                        Saldo Stok Selalu
                        <span class="bg-gradient-to-r from-teal-600 to-indigo-600 bg-clip-text text-transparent">
                            Akurat &amp; Bisa Ditelusuri
                        </span>
                    </h1>

                    <p class="mt-5 max-w-2xl text-base leading-relaxed text-slate-600 sm:text-lg">
                        Gantikan pencatatan Excel manual dengan buku besar mutasi permanen. Setiap barang masuk, keluar, dan koreksi tercatat jelas atas nama petugas—tanpa takut angka selisih atau stok tiba-tiba minus.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-4">
                        @auth
                            <a
                                href="{{ url('/dashboard') }}"
                                class="inline-flex items-center gap-2.5 rounded-2xl bg-gradient-to-r from-teal-600 to-indigo-600 px-7 py-3.5 text-sm font-semibold text-white shadow-lg shadow-teal-600/25 transition hover:from-teal-700 hover:to-indigo-700 active:scale-[0.98]"
                            >
                                <span>Buka Dashboard Gudang</span>
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                </svg>
                            </a>
                        @else
                            <a
                                href="{{ route('login') }}"
                                class="inline-flex items-center gap-2.5 rounded-2xl bg-gradient-to-r from-teal-600 to-indigo-600 px-7 py-3.5 text-sm font-semibold text-white shadow-lg shadow-teal-600/25 transition hover:from-teal-700 hover:to-indigo-700 active:scale-[0.98]"
                            >
                                <span>Masuk ke Sistem</span>
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                </svg>
                            </a>
                        @endauth

                        <a
                            href="#fitur"
                            class="inline-flex items-center gap-2 rounded-2xl border border-slate-200 bg-white px-6 py-3.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-teal-300 hover:text-teal-700"
                        >
                            Lihat Fitur Utama
                        </a>
                    </div>
                </div>

                {{-- Kolom Kanan: Preview Ringkasan Visual --}}
                <div class="lg:col-span-5">
                    <div class="rounded-3xl border border-slate-200/80 bg-white/95 p-6 shadow-xl shadow-slate-900/5 backdrop-blur">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                            <div>
                                <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Ringkasan Hari Ini</div>
                                <div class="mt-0.5 text-base font-bold text-slate-900">Pantauan Gudang ATK</div>
                            </div>
                            <span class="rounded-full bg-teal-50 px-3 py-1 text-xs font-semibold text-teal-700">Live Ledger</span>
                        </div>

                        <div class="mt-5 space-y-3">
                            <div class="flex items-center justify-between rounded-2xl bg-slate-50 px-4 py-3.5">
                                <div>
                                    <div class="text-sm font-semibold text-slate-800">Pulpen Gel Hitam</div>
                                    <div class="text-xs text-slate-500">Kode: ATK-001 • Min: 20 pcs</div>
                                </div>
                                <span class="rounded-xl bg-teal-100 px-3 py-1 text-xs font-bold text-teal-800">84 pcs</span>
                            </div>

                            <div class="flex items-center justify-between rounded-2xl bg-rose-50/80 px-4 py-3.5 border border-rose-100">
                                <div>
                                    <div class="text-sm font-semibold text-slate-800">Kertas HVS A4 80gsm</div>
                                    <div class="text-xs text-rose-600">Di bawah stok minimum (Min: 15 rim)</div>
                                </div>
                                <span class="rounded-xl bg-rose-100 px-3 py-1 text-xs font-bold text-rose-700">6 rim</span>
                            </div>

                            <div class="flex items-center justify-between rounded-2xl bg-slate-50 px-4 py-3.5">
                                <div>
                                    <div class="text-sm font-semibold text-slate-800">Buku Tulis 58 Lembar</div>
                                    <div class="text-xs text-slate-500">Kode: ATK-014 • Min: 30 pak</div>
                                </div>
                                <span class="rounded-xl bg-indigo-100 px-3 py-1 text-xs font-bold text-indigo-800">52 pak</span>
                            </div>
                        </div>

                        <div class="mt-5 flex items-center gap-2 rounded-2xl bg-slate-900 px-4 py-3 text-xs text-slate-200">
                            <svg class="h-4 w-4 shrink-0 text-teal-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                            <span>Setiap mutasi terkunci permanen &amp; anti dobel-klik.</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Feature Highlights --}}
        <section id="fitur" class="mx-auto max-w-6xl px-6 pb-20">
            <div class="grid gap-6 md:grid-cols-3">
                <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm transition hover:shadow-md">
                    <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-2xl bg-teal-50 text-teal-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900">Anti Stok Minus</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Transaksi keluar yang melebihi saldo otomatis ditolak. Barang di bawah stok minimum langsung ditandai jelas.
                    </p>
                </div>

                <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm transition hover:shadow-md">
                    <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900">Audit Trail Permanen</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Tidak ada fitur edit atau hapus riwayat. Salah input dikoreksi lewat transaksi baru lengkap dengan nama petugas.
                    </p>
                </div>

                <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm transition hover:shadow-md">
                    <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-2xl bg-sky-50 text-sky-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900">Rekap Bulanan Instan</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Saldo awal, total masuk, total keluar, dan saldo akhir per barang dihitung otomatis dan selalu klop antar bulan.
                    </p>
                </div>
            </div>
        </section>
    </main>

    {{-- Footer --}}
    <footer class="border-t border-slate-200/70 bg-white/70 py-6 text-center text-xs text-slate-500">
        &copy; {{ date('Y') }} Sistem Stok Gudang Toko ATK. Khusus penggunaan internal petugas gudang.
    </footer>

</body>
</html>