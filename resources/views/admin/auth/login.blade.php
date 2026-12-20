@extends('admin.layouts.app')

@section('title', 'Login - RA Daarussalam')

@section('content')
@php
    $profil = \App\Models\ProfilSekolah::first();
    $namaSekolah = $profil->nama_sekolah ?? 'RA Daarussalam';
@endphp
<div class="flex min-h-screen flex-col bg-surface-canvas lg:flex-row">

    {{-- Header ringkas untuk mobile --}}
    <header class="flex flex-col gap-3 bg-brand-primary px-5 py-6 text-white lg:hidden">
        <div class="flex items-center gap-3">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-md bg-white" aria-hidden="true">
                <img src="/assets/images/logo-ra-daarussalam.png" alt="" class="h-9 w-9 object-contain">
            </span>
            <span class="flex flex-col">
                <span class="text-base font-semibold leading-tight text-white">{{ $namaSekolah }}</span>
                <span class="text-xs font-semibold text-accent-rose-soft">Portal Administrasi CMS &amp; PPDB</span>
            </span>
        </div>
        <p class="text-xs font-semibold text-accent-rose-soft">Yayasan Pondok Pesantren Al-Huda &middot; Bojonggede</p>
    </header>

    {{-- Sisi kiri desktop: identitas lembaga (45%) --}}
    <aside aria-label="Identitas Lembaga {{ $namaSekolah }}" class="hidden w-[45%] shrink-0 flex-col justify-between gap-8 bg-brand-primary p-12 text-white lg:flex">
        <div class="flex flex-col gap-8">
            <div class="inline-flex items-center gap-3.5">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-md bg-white" aria-hidden="true">
                    <img src="/assets/images/logo-ra-daarussalam.png" alt="" class="h-10 w-10 object-contain">
                </span>
                <span class="flex flex-col">
                    <span class="text-lg font-semibold leading-tight text-white">{{ $namaSekolah }}</span>
                    <span class="text-xs font-semibold text-accent-rose-soft">Portal Administrasi CMS &amp; PPDB</span>
                </span>
            </div>

            <div class="flex flex-col gap-4 pt-2">
                <p class="text-balance text-4xl font-bold leading-tight tracking-tight text-white">Kelola PPDB dan Konten Sekolah dalam Satu Panel</p>
                <p class="text-base text-accent-rose-soft">RA Daarussalam &middot; Yayasan Pondok Pesantren Al-Huda &middot; Bojonggede</p>
                @if ($profil && ($profil->nsm || $profil->npsn))
                    <p class="font-mono text-[13px] tabular-nums text-accent-rose-soft">
                        @if ($profil->nsm) NSM {{ $profil->nsm }}@endif
                        @if ($profil->nsm && $profil->npsn) &middot; @endif
                        @if ($profil->npsn) NPSN {{ $profil->npsn }}@endif
                    </p>
                @endif
            </div>
        </div>

        <figure class="overflow-hidden rounded-lg border border-accent-rose/40 bg-brand-hover">
            <img src="/assets/images/illustrations/gedung-ra-daarussalam.jpg" alt="Gedung sekolah {{ $namaSekolah }} di Bojonggede, Kabupaten Bogor" class="h-64 w-full object-cover">
            <figcaption class="bg-brand-hover/80 px-4 py-3 text-xs font-semibold text-accent-rose-soft">
                Lingkungan belajar ramah anak &middot; Bojonggede, Kab. Bogor
            </figcaption>
        </figure>
    </aside>

    {{-- Sisi kanan: area form (55%) --}}
    <main class="flex min-h-screen w-full flex-1 flex-col justify-between gap-8 bg-surface-canvas px-5 py-8 lg:w-[55%] lg:justify-center lg:px-12 lg:py-12">
        <div class="mx-auto flex w-full max-w-md flex-col gap-8">
            <header class="flex flex-col gap-2">
                <h1 class="text-2xl font-bold leading-tight tracking-tight text-text-primary lg:text-4xl">Masuk ke Panel Pengelola</h1>
                <p class="text-sm leading-relaxed text-text-muted lg:text-base">Gunakan akun Admin TU atau Kepala Sekolah yang terdaftar.</p>
            </header>

            <form class="flex flex-col gap-5" method="POST" action="{{ route('login') }}" novalidate>
                @csrf

                <div class="flex flex-col gap-2">
                    <label for="email" class="text-sm font-semibold text-text-primary">Alamat Email</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        autocomplete="email"
                        required
                        value="{{ old('email') }}"
                        placeholder="nama@radaarussalam.sch.id"
                        @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                        class="min-h-[44px] w-full rounded-md border bg-surface-card px-4 py-2.5 text-sm text-text-primary placeholder:text-text-muted focus:border-brand-primary focus:outline-none focus:ring-2 focus:ring-brand-primary/25 {{ $errors->has('email') ? 'border-status-error' : 'border-border-control' }}">
                    @error('email')
                        <p id="email-error" role="alert" class="flex items-start gap-1.5 text-sm text-status-error">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="mt-0.5 shrink-0" aria-hidden="true">
                                <circle cx="12" cy="12" r="9" />
                                <path d="M12 8v5M12 16h.01" />
                            </svg>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>

                <div class="flex flex-col gap-2">
                    <label for="password" class="text-sm font-semibold text-text-primary">Kata Sandi</label>
                    <div class="relative flex items-center">
                        <input
                            id="password"
                            name="password"
                            type="password"
                            autocomplete="current-password"
                            required
                            placeholder="Masukkan kata sandi"
                            @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                            class="min-h-[44px] w-full rounded-md border bg-surface-card py-2.5 pl-4 pr-12 text-sm text-text-primary placeholder:text-text-muted focus:border-brand-primary focus:outline-none focus:ring-2 focus:ring-brand-primary/25 {{ $errors->has('password') ? 'border-status-error' : 'border-border-control' }}">
                        <button id="toggle-password-btn" type="button" aria-label="Tampilkan kata sandi" aria-pressed="false" class="absolute right-0 flex min-h-[44px] min-w-[44px] items-center justify-center rounded-md text-text-muted hover:text-brand-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary">
                            <svg id="icon-eye" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                            <svg id="icon-eye-off" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="hidden">
                                <path d="M4 4l16 16M10.6 6.1A9.7 9.7 0 0 1 12 6c6 0 9.5 6 9.5 6a17 17 0 0 1-2.4 3.1M6.3 7.7A16.5 16.5 0 0 0 2.5 12S6 18 12 18c1.4 0 2.7-.3 3.8-.8" />
                                <path d="M9.9 9.9a3 3 0 0 0 4.2 4.2" />
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p id="password-error" role="alert" class="flex items-start gap-1.5 text-sm text-status-error">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="mt-0.5 shrink-0" aria-hidden="true">
                                <circle cx="12" cy="12" r="9" />
                                <path d="M12 8v5M12 16h.01" />
                            </svg>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>

                <div class="flex items-center">
                    <label for="remember" class="inline-flex min-h-[44px] cursor-pointer items-center gap-2.5 select-none">
                        <input id="remember" name="remember" type="checkbox" class="h-5 w-5 shrink-0 rounded-sm border border-border-control accent-brand-primary focus:ring-2 focus:ring-brand-primary">
                        <span class="text-sm text-text-primary">Ingat saya</span>
                    </label>
                </div>

                <button type="submit" class="inline-flex min-h-[48px] w-full items-center justify-center rounded-md bg-brand-primary px-6 py-3 text-[15px] font-semibold text-white transition-colors hover:bg-brand-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary focus-visible:ring-offset-2 motion-reduce:transition-none">
                    Masuk
                </button>
            </form>

            <div class="flex items-center justify-between gap-4 border-t border-border-default pt-4">
                <a href="{{ route('public.home') }}" class="inline-flex min-h-[44px] items-center gap-2 rounded-md text-sm font-semibold text-brand-primary underline underline-offset-4 hover:text-brand-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary">
                    &larr; Kembali ke Portal Publik
                </a>
                <span class="text-xs font-medium text-text-muted">Akses terbatas staf</span>
            </div>
        </div>
    </main>
</div>

<script>
    (function () {
        var input = document.getElementById('password');
        var btn = document.getElementById('toggle-password-btn');
        var eye = document.getElementById('icon-eye');
        var eyeOff = document.getElementById('icon-eye-off');
        if (!input || !btn || !eye || !eyeOff) return;

        btn.addEventListener('click', function () {
            var isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            eye.classList.toggle('hidden', isPassword);
            eyeOff.classList.toggle('hidden', !isPassword);
            btn.setAttribute('aria-pressed', isPassword ? 'true' : 'false');
            btn.setAttribute('aria-label', isPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        });
    })();
</script>
@endsection
