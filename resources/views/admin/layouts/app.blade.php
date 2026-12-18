<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'RA Daarussalam - Admin')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface-canvas text-text-primary font-sans min-h-screen antialiased">
    <a href="#konten-utama"
       class="absolute left-4 top-4 z-50 inline-flex min-h-[44px] -translate-y-20 items-center rounded-md bg-brand-primary px-4 text-sm font-semibold text-white transition-transform focus:translate-y-0 motion-reduce:transition-none">
        Langsung ke konten
    </a>
    @if (auth()->check())
        @php
            $isAdmin = auth()->user()->isAdmin();
            $tautanNav = [
                ['Dasbor', $isAdmin ? url('/admin/dashboard') : url('/kepsek/dashboard'), request()->routeIs('admin.dashboard', 'kepsek.dashboard')],
                ['Pendaftaran', route('admin.pendaftaran.index'), request()->routeIs('admin.pendaftaran.*')],
                ['Rekap Pembayaran', route('admin.pembayaran.rekap'), request()->routeIs('admin.pembayaran.*')],
            ];
            $kelasLink = 'inline-flex min-h-[44px] items-center rounded-md px-3 text-sm font-medium transition-colors';
            $kelasLinkAktif = 'bg-brand-tint text-brand-primary';
            $kelasLinkNonaktif = 'text-text-muted hover:bg-brand-tint hover:text-brand-primary';
            $pillPeran = 'inline-flex items-center rounded-full border border-accent-rose bg-brand-tint px-2.5 py-1 text-xs font-medium text-brand-primary';
        @endphp
        <header class="border-b border-border-default bg-surface-card">
            {{-- Layar lebar: navigasi selalu tampil --}}
            <div class="mx-auto hidden max-w-7xl flex-wrap items-center justify-between gap-x-3 gap-y-1 px-6 py-2 lg:flex lg:px-8">
                <div class="flex flex-wrap items-center gap-x-4 gap-y-2">
                    <a href="{{ route($isAdmin ? 'admin.dashboard' : 'kepsek.dashboard') }}" class="flex min-h-[44px] items-center gap-2 text-lg font-bold text-brand-primary">
                        <img src="/assets/images/logo-ra-daarussalam.png" alt="" class="h-8 w-8 rounded object-contain">
                        RA Daarussalam
                    </a>
                    <span class="{{ $pillPeran }}">{{ $isAdmin ? 'Operator TU' : 'Kepala Sekolah' }}</span>
                    <nav class="ml-2 flex flex-wrap items-center gap-1" aria-label="Menu utama">
                        @foreach ($tautanNav as [$label, $url, $aktif])
                            <a href="{{ $url }}" @if ($aktif) aria-current="page" @endif class="{{ $kelasLink }} {{ $aktif ? $kelasLinkAktif : $kelasLinkNonaktif }}">{{ $label }}</a>
                        @endforeach
                    </nav>
                </div>
                <div class="flex items-center gap-1 border-l border-border-default pl-3">
                    <span class="pr-2 text-sm text-text-muted">{{ auth()->user()->nama }}</span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="{{ $kelasLink }} text-brand-primary hover:bg-brand-tint">Keluar</button>
                    </form>
                </div>
            </div>

            {{-- Layar kecil: menu lipat native, tanpa JavaScript --}}
            <details class="group lg:hidden">
                <summary class="flex min-h-[44px] cursor-pointer list-none items-center justify-between gap-3 px-4 py-2 group-open:border-b group-open:border-border-default sm:px-6 [&::-webkit-details-marker]:hidden">
                    <span class="flex items-center gap-2 text-lg font-bold text-brand-primary">
                        <img src="/assets/images/logo-ra-daarussalam.png" alt="" class="h-8 w-8 rounded object-contain">
                        RA Daarussalam
                    </span>
                    <span class="inline-flex min-h-[44px] items-center gap-2 rounded-md px-3 text-sm font-semibold text-brand-primary group-open:bg-brand-tint">
                        Menu
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-4 w-4 transition-transform duration-150 group-open:rotate-180 motion-reduce:transition-none" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                        </svg>
                    </span>
                </summary>
                <div class="px-4 pb-4 pt-2 sm:px-6">
                    <nav class="grid gap-1" aria-label="Menu utama">
                        @foreach ($tautanNav as [$label, $url, $aktif])
                            <a href="{{ $url }}" @if ($aktif) aria-current="page" @endif class="{{ $kelasLink }} {{ $aktif ? $kelasLinkAktif : $kelasLinkNonaktif }}">{{ $label }}</a>
                        @endforeach
                    </nav>
                    <div class="mt-3 flex flex-wrap items-center justify-between gap-3 border-t border-border-default pt-3">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="{{ $pillPeran }}">{{ $isAdmin ? 'Operator TU' : 'Kepala Sekolah' }}</span>
                            <span class="text-sm text-text-muted">{{ auth()->user()->nama }}</span>
                        </div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="{{ $kelasLink }} text-brand-primary hover:bg-brand-tint">Keluar</button>
                        </form>
                    </div>
                </div>
            </details>
        </header>
    @endif

    {{-- Notifikasi flash dirender satu kali di sini; halaman tidak perlu mengulanginya --}}
    <main id="konten-utama" tabindex="-1" class="mx-auto max-w-7xl px-4 py-8 outline-none sm:px-6 lg:px-8">
        @if (session('success'))
            <div role="status" class="mb-6 rounded-lg border border-[#BFE3CC] bg-[#EAF6EE] p-4 text-sm text-[#1F6A3F]">{{ session('success') }}</div>
        @endif
        @if (session('warning'))
            <div role="status" class="mb-6 rounded-lg border border-[#F0D9A8] bg-[#FDF4E3] p-4 text-sm text-[#7D5000]">{{ session('warning') }}</div>
        @endif
        {{-- Halaman login memakai pesan error inline per kolom --}}
        @if (session('errors') && ! request()->routeIs('login'))
            <div role="alert" class="mb-6 rounded-lg border border-[#F5C2C0] bg-[#FEECEB] p-4 text-sm text-[#B42318]">
                <ul class="list-disc space-y-1 pl-5">
                    @foreach (session('errors')->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
