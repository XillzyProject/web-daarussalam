<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'RA Daarussalam - Admin')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-surface-canvas font-sans text-text-primary antialiased">
    <a href="#konten-utama"
       class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:inline-flex focus:min-h-[44px] focus:items-center focus:rounded-md focus:bg-brand-primary focus:px-4 focus:text-sm focus:font-semibold focus:text-white">
        Langsung ke konten
    </a>

    @php
        $user = auth()->user();
        $isLogin = request()->routeIs('login');

        if ($user) {
            $isAdmin = $user->isAdmin();
            $profil = \App\Models\ProfilSekolah::first();
            $namaSekolah = $profil->nama_sekolah ?? 'RA Daarussalam';

            $idTahunAktif = $isAdmin ? \App\Models\TahunAjaran::where('is_active', true)->value('id') : null;
            $urlKuota = $idTahunAktif ? route('admin.quota.edit', $idTahunAktif) : route('admin.tahun-ajaran.index');

            $ikon = [
                'dasbor' => '<path d="M4 19V11M10 19V5M16 19v-7M20 19H3"/>',
                'pendaftar' => '<path d="M15.5 20v-1.5a3.5 3.5 0 0 0-3.5-3.5H7a3.5 3.5 0 0 0-3.5 3.5V20"/><circle cx="9.5" cy="7.5" r="3.5"/><path d="M17 11.5h4M19 9.5v4"/>',
                'luring' => '<circle cx="9.5" cy="7.5" r="3.5"/><path d="M3.5 20v-1.5A3.5 3.5 0 0 1 7 15h5a3.5 3.5 0 0 1 3.5 3.5V20M18.5 8v6M15.5 11h6"/>',
                'pembayaran' => '<rect x="3" y="6" width="18" height="13" rx="2"/><path d="M3 10.5h18M7 15h3"/>',
                'kalender' => '<rect x="3.5" y="5" width="17" height="15" rx="2"/><path d="M3.5 10h17M8 3.5v3M16 3.5v3"/>',
                'gelombang' => '<path d="M4 8h16M4 8l2-3M4 8l2 3M20 16H4M20 16l-2-3M20 16l-2 3M9 4v4M15 16v4"/>',
                'kuota' => '<path d="M5 7h14M5 12h14M5 17h14"/><circle cx="9" cy="7" r="1.6"/><circle cx="15" cy="12" r="1.6"/><circle cx="8" cy="17" r="1.6"/>',
                'profil' => '<path d="M3.5 20h17M5 20V9.5l7-5 7 5V20M10 20v-5h4v5"/>',
                'kurikulum' => '<path d="M12 6.5S9.5 4.5 4.5 4.5V17c5 0 7.5 2 7.5 2s2.5-2 7.5-2V4.5c-5 0-7.5 2-7.5 2zM12 6.5V19"/>',
                'fasilitas' => '<path d="M4 20V8l5-3.5V20M9 20h11V11l-6-2.5M13 13h3M13 16.5h3M6.5 10.5h0M6.5 14h0"/>',
                'guru' => '<path d="M2.5 9 12 4.5 21.5 9 12 13.5 2.5 9zM6.5 11.5V16c0 1.4 2.5 2.5 5.5 2.5s5.5-1.1 5.5-2.5v-4.5"/>',
                'berita' => '<rect x="3.5" y="5" width="17" height="14" rx="2"/><path d="M7.5 9h5.5M7.5 12.5h9M7.5 16h6"/><path d="M15.5 9h1.5"/>',
                'prestasi' => '<path d="M7.5 4.5h9v4.5a4.5 4.5 0 0 1-9 0V4.5zM7.5 6H5a2 2 0 0 0 2 3.5M16.5 6H19a2 2 0 0 1-2 3.5M12 13.5V17M8.5 20h7M9.5 17h5"/>',
                'keluar' => '<path d="M9.5 4.5H6a1.5 1.5 0 0 0-1.5 1.5v12A1.5 1.5 0 0 0 6 19.5h3.5M14.5 8l4 4-4 4M18.5 12h-9"/>',
                'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
                'tutup' => '<path d="M6 6l12 12M18 6 6 18"/>',
            ];
            $svg = fn (string $key) => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="shrink-0">'.($ikon[$key] ?? '').'</svg>';

            if ($isAdmin) {
                $menu = [
                    ['Utama', [
                        ['Dasbor Statistik', route('admin.dashboard'), request()->routeIs('admin.dashboard'), 'dasbor'],
                    ]],
                    ['Operasional PPDB', [
                        ['Data Pendaftar', route('admin.pendaftaran.index'), request()->routeIs('admin.pendaftaran.index', 'admin.pendaftaran.show', 'admin.pendaftaran.edit'), 'pendaftar'],
                        ['Input Pendaftar Luring', route('admin.pendaftaran.create'), request()->routeIs('admin.pendaftaran.create'), 'luring'],
                        ['Rekap Pembayaran', route('admin.pembayaran.rekap'), request()->routeIs('admin.pembayaran.*'), 'pembayaran'],
                        ['Tahun Ajaran', route('admin.tahun-ajaran.index'), request()->routeIs('admin.tahun-ajaran.*'), 'kalender'],
                        ['Gelombang PPDB', route('admin.gelombang.index'), request()->routeIs('admin.gelombang.*'), 'gelombang'],
                        ['Atur Kuota', $urlKuota, request()->routeIs('admin.quota.*'), 'kuota'],
                    ]],
                    ['Konten Sekolah (6 CMS)', [
                        ['Profil Sekolah', route('admin.profil-sekolah.edit'), request()->routeIs('admin.profil-sekolah.*'), 'profil'],
                        ['Kurikulum & Materi', route('admin.kurikulum-materi.index'), request()->routeIs('admin.kurikulum-materi.*'), 'kurikulum'],
                        ['Fasilitas', route('admin.fasilitas.index'), request()->routeIs('admin.fasilitas.*'), 'fasilitas'],
                        ['Guru', route('admin.guru.index'), request()->routeIs('admin.guru.*'), 'guru'],
                        ['Berita & Agenda', route('admin.berita-agenda.index'), request()->routeIs('admin.berita-agenda.*'), 'berita'],
                        ['Prestasi Siswa', route('admin.prestasi-siswa.index'), request()->routeIs('admin.prestasi-siswa.*'), 'prestasi'],
                    ]],
                ];
            } else {
                // Kepala Sekolah hanya memegang akses baca & pengesahan; seluruh menu tulis Admin TU tidak dirender.
                $menu = [
                    ['Utama', [
                        ['Dasbor Statistik', route('kepsek.dashboard'), request()->routeIs('kepsek.dashboard'), 'dasbor'],
                    ]],
                    ['Operasional PPDB (Baca)', [
                        ['Lihat Data Pendaftar', route('admin.pendaftaran.index'), request()->routeIs('admin.pendaftaran.index', 'admin.pendaftaran.show'), 'pendaftar'],
                        ['Lihat Rekap Pembayaran', route('admin.pembayaran.rekap'), request()->routeIs('admin.pembayaran.*'), 'pembayaran'],
                    ]],
                    ['Ringkasan CMS (Baca)', [
                        ['Profil Sekolah', route('kepsek.cms.profil-sekolah'), request()->routeIs('kepsek.cms.profil-sekolah'), 'profil'],
                        ['Kurikulum & Materi', route('kepsek.cms.kurikulum-materi'), request()->routeIs('kepsek.cms.kurikulum-materi'), 'kurikulum'],
                        ['Fasilitas', route('kepsek.cms.fasilitas'), request()->routeIs('kepsek.cms.fasilitas'), 'fasilitas'],
                        ['Guru', route('kepsek.cms.guru'), request()->routeIs('kepsek.cms.guru'), 'guru'],
                        ['Berita & Agenda', route('kepsek.cms.berita-agenda'), request()->routeIs('kepsek.cms.berita-agenda'), 'berita'],
                        ['Prestasi Siswa', route('kepsek.cms.prestasi-siswa'), request()->routeIs('kepsek.cms.prestasi-siswa'), 'prestasi'],
                    ]],
                ];
            }

            $kelasTautan = 'flex min-h-[44px] items-center gap-3 rounded-md px-3 py-2 text-sm transition-colors motion-reduce:transition-none focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-rose-soft';
            $kelasAktif = 'bg-white font-semibold text-brand-primary';
            $kelasNonaktif = 'text-white hover:bg-brand-hover';
            $pillPeran = $isAdmin ? 'Operator TU' : 'Mode Baca · Akses Pimpinan';
            $labelPeran = $isAdmin ? 'Admin TU · Back-Office' : 'Kepala Sekolah · Mode Baca';
        }
    @endphp

    @if ($isLogin || ! $user)
        @yield('content')
    @else
        <div class="flex min-h-screen">
            {{-- Sidebar kiri tetap (desktop w-64) --}}
            <aside aria-label="Navigasi Back-Office" class="hidden w-64 shrink-0 flex-col justify-between border-r border-brand-hover bg-brand-primary text-white lg:sticky lg:top-0 lg:flex lg:h-screen lg:overflow-y-auto">
                <div class="flex flex-col">
                    <div class="flex items-center gap-3 border-b border-brand-accent/40 px-5 py-5">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-md bg-white" aria-hidden="true">
                            <img src="/assets/images/logo-ra-daarussalam.png" alt="" class="h-9 w-9 object-contain">
                        </span>
                        <span class="flex min-w-0 flex-col">
                            <span class="truncate text-base font-semibold leading-tight text-white">{{ $namaSekolah }}</span>
                            <span class="truncate text-xs font-semibold text-accent-rose-soft">{{ $labelPeran }}</span>
                        </span>
                    </div>

                    <nav class="flex flex-col gap-6 px-3 py-5" aria-label="Menu Utama Back-Office">
                        @foreach ($menu as [$grup, $itemMenu])
                            <div class="flex flex-col gap-1">
                                <p class="px-3 pb-1 text-xs font-semibold uppercase text-accent-rose-soft">{{ $grup }}</p>
                                @foreach ($itemMenu as [$label, $url, $aktif, $ikonKunci])
                                    <a href="{{ $url }}" @if ($aktif) aria-current="page" @endif class="{{ $kelasTautan }} {{ $aktif ? $kelasAktif : $kelasNonaktif }}">
                                        {!! $svg($ikonKunci) !!}
                                        <span class="min-w-0 truncate">{{ $label }}</span>
                                    </a>
                                @endforeach
                            </div>
                        @endforeach
                    </nav>
                </div>

                <div class="border-t border-brand-accent/40 px-5 py-4 text-xs font-semibold tabular-nums text-accent-rose-soft">
                    @if ($profil && ($profil->nsm || $profil->npsn))
                        <p class="break-words">
                            @if ($profil->nsm) NSM {{ $profil->nsm }}@endif
                            @if ($profil->nsm && $profil->npsn) &middot; @endif
                            @if ($profil->npsn) NPSN {{ $profil->npsn }}@endif
                        </p>
                    @else
                        <p>RA Daarussalam</p>
                    @endif
                </div>
            </aside>

            <div class="flex min-w-0 flex-1 flex-col">
                {{-- Top bar --}}
                <header class="sticky top-0 z-30 border-b border-border-default bg-surface-card">
                    <div class="flex h-16 items-center justify-between gap-3 px-4 lg:h-20 lg:gap-6 lg:px-8">
                        <div class="flex min-w-0 items-center gap-3">
                            <button id="admin-drawer-toggle" type="button" aria-label="Buka menu navigasi admin" aria-expanded="false" aria-controls="admin-nav-drawer" class="flex h-11 w-11 min-h-[44px] min-w-[44px] shrink-0 items-center justify-center rounded-md border border-border-default bg-surface-canvas text-brand-primary hover:bg-brand-tint focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary lg:hidden">
                                {!! $svg('menu') !!}
                            </button>
                            <div class="flex min-w-0 flex-col">
                                <span class="truncate text-base font-semibold leading-tight text-text-primary">{{ $namaSekolah }}</span>
                                <span class="truncate text-xs font-semibold text-brand-primary">{{ $isAdmin ? 'Panel Admin TU' : 'Panel Kepala Sekolah' }}</span>
                            </div>
                        </div>

                        <div class="flex shrink-0 items-center gap-2 lg:gap-4">
                            <span class="hidden items-center gap-2 rounded-full border border-accent-rose bg-brand-tint px-3 py-1 text-xs font-semibold text-brand-primary tabular-nums sm:inline-flex">
                                <span class="h-2 w-2 shrink-0 rounded-full bg-brand-primary" aria-hidden="true"></span>
                                {{ $pillPeran }}
                            </span>
                            <span class="hidden text-sm text-text-muted md:inline">{{ $user->nama }}</span>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="inline-flex min-h-[44px] items-center gap-2 rounded-md border border-border-control bg-surface-card px-3 text-sm font-medium text-text-primary transition-colors hover:bg-brand-tint focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary lg:px-4">
                                    {!! $svg('keluar') !!}
                                    <span class="hidden sm:inline">Keluar</span>
                                    <span class="sr-only sm:hidden">Keluar</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </header>

                <main id="konten-utama" tabindex="-1" class="flex-1 outline-none">
                    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
                        {{-- Notifikasi flash dirender satu kali di sini; halaman tidak perlu mengulanginya --}}
                        @if (session('success'))
                            <div role="status" class="mb-6 rounded-lg border border-status-success/30 bg-status-success-bg p-4 text-sm text-status-success">{{ session('success') }}</div>
                        @endif
                        @if (session('warning'))
                            <div role="status" class="mb-6 rounded-lg border border-status-warning/30 bg-status-warning-bg p-4 text-sm text-status-warning">{{ session('warning') }}</div>
                        @endif
                        {{-- Halaman login memakai pesan error inline per kolom --}}
                        @if (session('errors') && ! request()->routeIs('login'))
                            <div role="alert" class="mb-6 rounded-lg border border-status-error/30 bg-status-error-bg p-4 text-sm text-status-error">
                                <ul class="list-disc space-y-1 pl-5">
                                    @foreach (session('errors')->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @yield('content')
                    </div>
                </main>
            </div>
        </div>

        {{-- Drawer navigasi mobile --}}
        <div id="admin-nav-drawer" hidden class="fixed inset-0 z-50 lg:hidden">
            <div id="admin-drawer-backdrop" class="fixed inset-0 bg-text-primary/50" aria-hidden="true"></div>
            <aside aria-label="Menu Navigasi Back-Office Mobile" class="relative z-10 flex h-full w-72 max-w-[85vw] flex-col justify-between overflow-y-auto bg-brand-primary text-white">
                <div class="flex flex-col">
                    <div class="flex items-center justify-between gap-3 border-b border-brand-accent/40 px-4 py-4">
                        <span class="flex min-w-0 flex-col">
                            <span class="truncate text-base font-semibold leading-tight text-white">{{ $namaSekolah }}</span>
                            <span class="truncate text-xs font-semibold text-accent-rose-soft">{{ $user->nama }} &middot; {{ $isAdmin ? 'Admin TU' : 'Kepala Sekolah' }}</span>
                        </span>
                        <button id="admin-drawer-close" type="button" aria-label="Tutup menu navigasi" class="flex h-11 w-11 min-h-[44px] min-w-[44px] shrink-0 items-center justify-center rounded-md text-white hover:bg-brand-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-rose-soft">
                            {!! $svg('tutup') !!}
                        </button>
                    </div>

                    <nav class="flex flex-col gap-5 px-3 py-4" aria-label="Menu Utama Admin Mobile">
                        @foreach ($menu as [$grup, $itemMenu])
                            <div class="flex flex-col gap-1">
                                <p class="px-3 pb-1 text-xs font-semibold uppercase text-accent-rose-soft">{{ $grup }}</p>
                                @foreach ($itemMenu as [$label, $url, $aktif, $ikonKunci])
                                    <a href="{{ $url }}" @if ($aktif) aria-current="page" @endif class="{{ $kelasTautan }} {{ $aktif ? $kelasAktif : $kelasNonaktif }}">
                                        {!! $svg($ikonKunci) !!}
                                        <span class="min-w-0 truncate">{{ $label }}</span>
                                    </a>
                                @endforeach
                            </div>
                        @endforeach
                    </nav>
                </div>

                <div class="border-t border-brand-accent/40 px-4 py-4 text-xs font-semibold tabular-nums text-accent-rose-soft">
                    @if ($profil && ($profil->nsm || $profil->npsn))
                        <p class="break-words">
                            @if ($profil->nsm) NSM {{ $profil->nsm }}@endif
                            @if ($profil->nsm && $profil->npsn) &middot; @endif
                            @if ($profil->npsn) NPSN {{ $profil->npsn }}@endif
                        </p>
                    @else
                        <p>RA Daarussalam</p>
                    @endif
                </div>
            </aside>
        </div>

        <script>
            (function () {
                var openBtn = document.getElementById('admin-drawer-toggle');
                var drawer = document.getElementById('admin-nav-drawer');
                var closeBtn = document.getElementById('admin-drawer-close');
                var backdrop = document.getElementById('admin-drawer-backdrop');
                if (!openBtn || !drawer) return;

                function setOpen(open) {
                    drawer.hidden = !open;
                    openBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
                }

                openBtn.addEventListener('click', function () { setOpen(true); });
                if (closeBtn) closeBtn.addEventListener('click', function () { setOpen(false); });
                if (backdrop) backdrop.addEventListener('click', function () { setOpen(false); });
                document.addEventListener('keydown', function (e) { if (e.key === 'Escape') setOpen(false); });
            })();
        </script>
    @endif
</body>
</html>
