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
    @if (auth()->check())
    <nav class="bg-surface-card border-b border-border-default">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap justify-between items-center gap-3 min-h-16 py-2">
                <div class="flex flex-wrap items-center gap-x-4 gap-y-2">
                    <a href="{{ route(auth()->user()->isAdmin() ? 'admin.dashboard' : 'kepsek.dashboard') }}" class="flex items-center gap-2 text-lg font-bold text-brand-primary">
                        <img src="/assets/images/logo-ra-daarussalam.png" alt="" class="h-8 w-8 rounded object-contain">
                        RA Daarussalam
                    </a>
                    <span class="px-2.5 py-1 text-xs font-medium rounded-full bg-brand-tint text-brand-primary border border-accent-rose">
                        {{ auth()->user()->isAdmin() ? 'Operator TU' : 'Kepala Sekolah' }}
                    </span>

                    @php
                        $dasborAktif = request()->routeIs('admin.dashboard', 'kepsek.dashboard');
                        $tautanNav = 'px-3 py-2 rounded-md hover:bg-brand-tint hover:text-brand-primary';
                        $tautanAktif = 'px-3 py-2 rounded-md bg-brand-tint font-semibold text-brand-primary';
                    @endphp
                    <nav class="sm:ml-4 flex flex-wrap items-center gap-1 text-sm font-medium text-text-muted">
                        <a href="{{ auth()->user()->isAdmin() ? url('/admin/dashboard') : url('/kepsek/dashboard') }}" @if ($dasborAktif) aria-current="page" @endif class="{{ $dasborAktif ? $tautanAktif : $tautanNav }}">Dasbor</a>
                        <a href="{{ route('admin.pendaftaran.index') }}" @if (request()->routeIs('admin.pendaftaran.*')) aria-current="page" @endif class="{{ request()->routeIs('admin.pendaftaran.*') ? $tautanAktif : $tautanNav }}">Pendaftaran</a>
                        <a href="{{ route('admin.pembayaran.rekap') }}" @if (request()->routeIs('admin.pembayaran.*')) aria-current="page" @endif class="{{ request()->routeIs('admin.pembayaran.*') ? $tautanAktif : $tautanNav }}">Rekap Pembayaran</a>
                    </nav>
                </div>
                <div class="flex items-center gap-1 border-l border-border-default pl-3">
                    <span class="pr-2 text-sm text-text-muted">{{ auth()->user()->nama }}</span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="min-h-[44px] px-3 text-sm font-medium text-brand-primary rounded-md hover:bg-brand-tint">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>
    @endif

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if (session('errors'))
            <div role="alert" class="mb-4 p-4 bg-[#FEECEB] border border-[#F5C2C0] rounded-lg">
                <ul class="text-sm text-[#B42318] list-disc pl-5">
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
