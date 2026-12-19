<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $profil_sekolah->nama_sekolah ?? 'RA Daarussalam' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface-canvas text-text-primary antialiased">
    @php
        $namaSekolah = $profil_sekolah->nama_sekolah ?? 'RA Daarussalam';
        $kuotaA = (int) ($tahun_ajaran->kuota_kelas_a ?? 0);
        $kuotaB = (int) ($tahun_ajaran->kuota_kelas_b ?? 0);
        $sisaA = (int) ($remaining_seats['A'] ?? 0);
        $sisaB = (int) ($remaining_seats['B'] ?? 0);
        $terisi = fn (int $kuota, int $sisa) => max(0, $kuota - $sisa);
        $persen = fn (int $kuota, int $sisa) => $kuota > 0 ? min(100, max(0, round((($kuota - $sisa) / $kuota) * 100))) : 0;
        $tanggal = fn ($value) => $value ? \Illuminate\Support\Carbon::parse($value)->locale('id')->translatedFormat('j M Y') : null;
        $materiPerKategori = $kurikulum_materi->groupBy('kategori');
        $labelKategori = [
            'kurikulum' => 'Kurikulum',
            'program_harian' => 'Program Harian',
            'ekstrakurikuler' => 'Ekstrakurikuler',
        ];
        $kategoriAktif = collect($labelKategori)->filter(fn ($label, $kategori) => $materiPerKategori->get($kategori)?->isNotEmpty());
        $navigasi = [
            ['#profil', 'Profil'],
            ['#program', 'Program'],
            ['#fasilitas', 'Fasilitas'],
            ['#guru', 'Guru'],
        ];
    @endphp

    <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-md focus:bg-surface-card focus:px-4 focus:py-2 focus:font-semibold focus:text-brand-primary focus:shadow-lg">Lompat ke konten</a>

    <header class="sticky top-0 z-40 border-b border-white/15 bg-brand-primary text-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-3 px-4 py-2.5">
            <a href="{{ route('public.home') }}" class="flex min-h-[44px] items-center gap-3 rounded-md">
                <img src="/assets/images/logo-ra-daarussalam.png" alt="Logo {{ $namaSekolah }}" class="h-10 w-10 rounded-md bg-white object-contain p-1">
                <span class="text-lg font-semibold leading-tight">{{ $namaSekolah }}</span>
            </a>

            <nav class="hidden items-center gap-0.5 text-sm font-medium lg:flex" aria-label="Navigasi utama">
                @foreach ($navigasi as [$anchor, $label])
                    <a href="{{ $anchor }}" class="inline-flex min-h-[44px] items-center rounded-md px-3 hover:bg-brand-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">{{ $label }}</a>
                @endforeach
                <span class="mx-1.5 h-5 w-px bg-white/25" aria-hidden="true"></span>
                <a href="#cek-status" class="inline-flex min-h-[44px] items-center rounded-md px-3 hover:bg-brand-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">Cek Status</a>
                <a href="{{ route('public.daftar.index') }}" class="ml-1 inline-flex min-h-[44px] items-center rounded-md bg-white px-4 font-semibold text-brand-primary hover:bg-brand-tint focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">Daftar</a>
            </nav>

            <details class="relative lg:hidden">
                <summary class="flex min-h-[44px] min-w-[44px] cursor-pointer list-none items-center justify-center gap-2 rounded-md border border-white/25 px-3 text-sm font-semibold hover:bg-brand-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white [&::-webkit-details-marker]:hidden">
                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" aria-hidden="true">
                        <path d="M2.5 5h13M2.5 9h13M2.5 13h13" />
                    </svg>
                    Menu
                </summary>
                <nav class="absolute right-0 z-50 mt-2 w-60 rounded-lg border border-border-default bg-surface-card p-2 text-text-primary shadow-lg" aria-label="Navigasi mobile">
                    @foreach ($navigasi as [$anchor, $label])
                        <a href="{{ $anchor }}" class="flex min-h-[44px] items-center rounded-md px-3 text-sm font-medium hover:bg-brand-tint">{{ $label }}</a>
                    @endforeach
                    <a href="#cek-status" class="flex min-h-[44px] items-center rounded-md px-3 text-sm font-medium hover:bg-brand-tint">Cek Status</a>
                    <a href="{{ route('public.daftar.index') }}" class="mt-1 flex min-h-[44px] items-center justify-center rounded-md bg-brand-primary px-3 text-sm font-semibold text-white hover:bg-brand-hover">Daftar</a>
                </nav>
            </details>
        </div>
    </header>

    <section class="bg-gradient-to-b from-brand-tint to-surface-canvas">
        <div class="mx-auto grid max-w-6xl items-center gap-10 px-4 pb-12 pt-8 sm:pt-12 lg:grid-cols-[1.05fr_1fr] lg:gap-12">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    @if ($profil_sekolah?->akreditasi)
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-accent-rose bg-surface-card px-3 py-1 text-xs font-semibold text-brand-primary">
                            <svg width="12" height="12" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M6 1.5 7.4 4.3l3.1.4-2.3 2.2.6 3.1L6 8.5 3.2 10l.6-3.1L1.5 4.7l3.1-.4L6 1.5Z" />
                            </svg>
                            Akreditasi {{ $profil_sekolah->akreditasi }}
                        </span>
                    @endif
                    @if ($tahun_ajaran)
                        <span class="inline-flex items-center rounded-full bg-brand-primary px-3 py-1 text-xs font-semibold text-white">PPDB {{ $tahun_ajaran->nama_tahun }}</span>
                    @endif
                    @if ($profil_sekolah?->npsn)
                        <span class="inline-flex items-center rounded-full border border-border-default bg-surface-card px-3 py-1 font-mono text-xs font-medium text-text-muted">NPSN {{ $profil_sekolah->npsn }}</span>
                    @endif
                </div>

                <h1 class="mt-4 text-4xl font-bold leading-[1.08] tracking-tight text-brand-primary sm:text-5xl">
                    Pendaftaran Murid Baru
                </h1>
                <p class="mt-3 text-lg font-semibold text-brand-primary">{{ $namaSekolah }}@if ($tahun_ajaran) &middot; PPDB {{ $tahun_ajaran->nama_tahun }}@endif</p>
                <p class="mt-2 max-w-xl text-base leading-relaxed text-text-muted">
                    @if ($profil_sekolah?->visi)
                        {{ $profil_sekolah->visi }}
                    @elseif ($profil_sekolah?->alamat)
                        {{ $profil_sekolah->alamat }}
                    @endif
                </p>

                @if ($tahun_ajaran)
                    <p class="mt-4 flex flex-wrap items-center gap-2 text-sm text-text-muted">
                        <span class="inline-flex h-2 w-2 rounded-full {{ $gelombang ? 'bg-status-success' : 'bg-status-warning' }}" aria-hidden="true"></span>
                        @if ($gelombang)
                            {{ $gelombang->nama_gelombang }} dibuka {{ $tanggal($gelombang->tanggal_mulai) }}&ndash;{{ $tanggal($gelombang->tanggal_selesai) }}
                        @else
                            Belum ada gelombang dibuka
                        @endif
                    </p>
                @endif

                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('public.daftar.index') }}" class="inline-flex min-h-[44px] items-center rounded-md bg-brand-primary px-6 py-2 font-semibold text-white shadow-sm hover:bg-brand-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary focus-visible:ring-offset-2">Daftar Sekarang</a>
                    <a href="#cek-status" class="inline-flex min-h-[44px] items-center rounded-md border border-accent-rose bg-brand-tint px-4 py-2 font-semibold text-brand-primary hover:bg-[#E8DDE2] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary focus-visible:ring-offset-2">Cek Status</a>
                </div>

                @if ($tahun_ajaran)
                    <div class="mt-8 rounded-xl border border-border-default bg-surface-card p-4 shadow-sm">
                        <div class="flex items-baseline justify-between gap-3">
                            <p class="text-xs font-semibold uppercase tracking-wide text-text-muted">Kuota kursi</p>
                            <p class="text-xs font-medium text-text-muted">TA {{ $tahun_ajaran->nama_tahun }}</p>
                        </div>
                        <dl class="mt-3 grid grid-cols-2 gap-x-4 gap-y-4">
                            @foreach ([['A', $sisaA, $kuotaA], ['B', $sisaB, $kuotaB]] as [$kelas, $sisa, $kuota])
                                <div class="min-w-0 border-l border-border-default pl-4 first:border-l-0 first:pl-0">
                                    <dt class="text-sm font-medium text-text-muted">Terisi Kelas {{ $kelas }}</dt>
                                    <dd class="mt-1 flex flex-wrap items-baseline gap-x-1.5 tabular-nums">
                                        <span class="text-3xl font-bold leading-none text-brand-primary">{{ $terisi($kuota, $sisa) }}</span>
                                        @if ($kuota > 0)
                                            <span class="text-sm font-medium text-text-muted">dari {{ $kuota }}</span>
                                            <span class="ml-auto rounded-full bg-brand-tint px-2 py-0.5 text-xs font-semibold text-brand-primary">sisa {{ $sisa }}</span>
                                        @endif
                                    </dd>
                                    @if ($kuota > 0)
                                        <div class="mt-2 h-2 overflow-hidden rounded-full bg-brand-primary/10 ring-1 ring-inset ring-brand-primary/10" role="img" aria-label="Kursi Kelas {{ $kelas }} terisi {{ $persen($kuota, $sisa) }} persen, sisa {{ $sisa }}">
                                            <div class="h-full rounded-full {{ $sisa <= 0 ? 'bg-status-error' : 'bg-brand-accent' }}" style="width: {{ $persen($kuota, $sisa) }}%"></div>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </dl>
                    </div>
                @endif
            </div>

            <figure class="m-0">
                <img src="/assets/images/illustrations/hero-ra-daarussalam.jpg" alt="Guru RA Daarussalam menyambut peserta didik menuju ruang kelas belajar" width="960" height="644" fetchpriority="high" class="w-full rounded-xl border border-border-default object-cover shadow-sm" style="aspect-ratio: 960 / 644;">
            </figure>
        </div>
    </section>

    @if ($tahun_ajaran)
        <section class="bg-brand-primary text-white" aria-label="Ringkasan PPDB">
            <div class="mx-auto grid max-w-6xl gap-6 px-4 py-6 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-white/60">Tahun ajaran</p>
                    <p class="mt-1 font-semibold tabular-nums">{{ $tahun_ajaran->nama_tahun }}</p>
                </div>
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-white/60">Gelombang berlangsung</p>
                    <p class="mt-1 font-semibold">{{ $gelombang->nama_gelombang ?? 'Belum dibuka' }}</p>
                </div>
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-white/60">Total biaya pendidikan</p>
                    <p class="mt-1 font-semibold tabular-nums">Rp{{ number_format((int) $tahun_ajaran->total_biaya, 0, ',', '.') }}</p>
                </div>
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-white/60">Telepon kantor TU</p>
                    <p class="mt-1 font-semibold">@if ($profil_sekolah?->no_telepon)<a href="tel:{{ preg_replace('/[^0-9+]/', '', $profil_sekolah->no_telepon) }}" class="tabular-nums hover:underline">{{ $profil_sekolah->no_telepon }}</a>@else '-'@endif</p>
                </div>
            </div>
        </section>
    @endif

    <main id="main">
        @if (session('error') || session('success'))
            <div class="mx-auto max-w-6xl px-4 pt-8">
                @if (session('error'))
                    <div class="rounded-lg border border-[#F5C2C0] bg-[#FEECEB] p-4 text-sm text-status-error">{{ session('error') }}</div>
                @endif
                @if (session('success'))
                    <div class="rounded-lg border border-[#B7DFC4] bg-[#EAF6EE] p-4 text-sm text-status-success">
                        <p class="text-base font-semibold">{{ session('success') }}</p>
                        <p class="mt-1">Simpan nomor pendaftaran Anda untuk cek status.</p>
                        <h3 class="mt-4 font-semibold">Instruksi Pembayaran</h3>
                        <ul class="mt-1 list-disc space-y-1 pl-5">
                            <li>Pembayaran dilakukan di kantor TU RA Daarussalam setelah verifikasi berkas.</li>
                            <li>Biaya total Rp1.300.000, dapat diangsur maksimal 3 kali.</li>
                            <li>Angsuran pertama minimal Rp100.000.</li>
                        </ul>
                        <h3 class="mt-4 font-semibold">Panduan Unggah Dokumen</h3>
                        <ul class="mt-1 list-disc space-y-1 pl-5">
                            <li>Kartu Keluarga (KK), Akta Kelahiran, KTP Ayah dan Ibu.</li>
                            <li>Berkas diserahkan atau diunggah saat verifikasi di kantor TU.</li>
                        </ul>
                    </div>
                @endif
            </div>
        @endif

        <section id="profil" class="scroll-mt-24 bg-surface-canvas">
            <div class="mx-auto max-w-6xl px-4 py-12 sm:py-16">
                <div class="grid items-start gap-8 lg:grid-cols-[1fr_1.15fr] lg:gap-12">
                    <figure class="m-0">
                        <img src="/assets/images/illustrations/gedung-ra-daarussalam.jpg" alt="Gedung RA Daarussalam" width="960" height="640" loading="lazy" class="w-full rounded-xl border border-border-default object-cover" style="aspect-ratio: 3 / 2;">
                    </figure>
                    <div>
                        <h2 class="text-2xl font-bold tracking-tight text-brand-primary sm:text-3xl">Tentang {{ $namaSekolah }}</h2>
                        @if ($profil_sekolah?->sejarah)
                            <p class="mt-3 max-w-[70ch] text-sm leading-relaxed text-text-muted">{{ $profil_sekolah->sejarah }}</p>
                        @endif

                        @if ($profil_sekolah?->misi)
                            @php($butirMisi = preg_split('/\s*\d+\.\s*/', trim($profil_sekolah->misi), -1, PREG_SPLIT_NO_EMPTY))
                            <div class="mt-6">
                                <h3 class="text-sm font-semibold text-text-primary">Misi</h3>
                                @if (count($butirMisi) > 1)
                                    <ol class="mt-2 max-w-[70ch] list-decimal space-y-1 pl-5 text-sm leading-relaxed text-text-muted">
                                        @foreach ($butirMisi as $butir)
                                            <li>{{ $butir }}</li>
                                        @endforeach
                                    </ol>
                                @else
                                    <p class="mt-2 max-w-[70ch] whitespace-pre-line text-sm leading-relaxed text-text-muted">{{ $profil_sekolah->misi }}</p>
                                @endif
                            </div>
                        @endif

                        @if ($profil_sekolah)
                            <dl class="mt-6 grid gap-x-6 gap-y-3 border-t border-border-default pt-5 text-sm sm:grid-cols-2">
                                <div class="flex justify-between gap-3 sm:block">
                                    <dt class="text-text-muted">NPSN</dt>
                                    <dd class="font-medium tabular-nums sm:mt-0.5">{{ $profil_sekolah->npsn ?? '-' }}</dd>
                                </div>
                                <div class="flex justify-between gap-3 sm:block">
                                    <dt class="text-text-muted">NSM</dt>
                                    <dd class="font-medium tabular-nums sm:mt-0.5">{{ $profil_sekolah->nsm ?? '-' }}</dd>
                                </div>
                                <div class="flex justify-between gap-3 sm:block">
                                    <dt class="text-text-muted">Akreditasi</dt>
                                    <dd class="font-medium sm:mt-0.5">{{ $profil_sekolah->akreditasi ?? '-' }}</dd>
                                </div>
                                <div class="flex justify-between gap-3 sm:block">
                                    <dt class="text-text-muted">Jam operasional</dt>
                                    <dd class="font-medium sm:mt-0.5">{{ $profil_sekolah->jam_operasional ?? '-' }}</dd>
                                </div>
                                <div class="flex justify-between gap-3 sm:col-span-2 sm:block">
                                    <dt class="text-text-muted">Alamat</dt>
                                    <dd class="text-right font-medium sm:mt-0.5 sm:text-left">{{ $profil_sekolah->alamat ?? '-' }}</dd>
                                </div>
                            </dl>
                        @else
                            <p class="mt-4 text-sm text-text-muted">Data profil sekolah belum tersedia.</p>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        <section id="cek-status" class="scroll-mt-24 bg-brand-tint">
            <div class="mx-auto grid max-w-6xl gap-8 px-4 py-12 sm:py-16 lg:grid-cols-[0.9fr_1.1fr] lg:items-center lg:gap-12">
                <div>
                    <h2 class="text-2xl font-bold tracking-tight text-brand-primary sm:text-3xl">Cek Status Pendaftaran</h2>
                    <p class="mt-3 max-w-[46ch] text-sm leading-relaxed text-text-muted">Pantau progres berkas dan pembayaran anak Anda kapan saja tanpa membuat akun.</p>
                    <ul class="mt-5 space-y-2.5 text-sm text-text-primary">
                        <li class="flex gap-2.5">
                            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="mt-0.5 shrink-0 text-brand-accent" aria-hidden="true">
                                <path d="M3.5 9.5 7 13l7.5-8" />
                            </svg>
                            <span>Verifikasi dua faktor: NIK Anak 16 digit dan 4 digit terakhir No. HP/WA yang terdaftar.</span>
                        </li>
                        <li class="flex gap-2.5">
                            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="mt-0.5 shrink-0 text-brand-accent" aria-hidden="true">
                                <path d="M3.5 9.5 7 13l7.5-8" />
                            </svg>
                            <span>Data pribadi ditampilkan tersamarkan sesuai UU PDP.</span>
                        </li>
                        <li class="flex gap-2.5">
                            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="mt-0.5 shrink-0 text-brand-accent" aria-hidden="true">
                                <path d="M3.5 9.5 7 13l7.5-8" />
                            </svg>
                            <span>Hasil menampilkan token, status berkas, dan sisa tagihan.</span>
                        </li>
                    </ul>
                </div>

                <div class="rounded-xl border border-border-default bg-surface-card p-5 shadow-md sm:p-6">
                    @if ($errors->any())
                        <div role="alert" class="mb-5 rounded-lg border border-[#F5C2C0] bg-[#FEECEB] p-4 text-sm text-status-error">
                            <ul class="list-disc space-y-1 pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('public.cek-status.store') }}" class="grid gap-4 sm:grid-cols-[minmax(0,1.6fr)_minmax(0,1fr)_auto] sm:items-start">
                        @csrf

                        <div class="min-w-0">
                            <label for="nik_anak" class="block text-sm font-medium">NIK Anak <span class="text-status-error" aria-hidden="true">*</span></label>
                            <input type="text" name="nik_anak" id="nik_anak" required maxlength="16" inputmode="numeric" placeholder="16 digit angka" autocomplete="off" value="{{ old('nik_anak') }}" class="mt-1.5 block min-h-[44px] w-full rounded-md border border-border-control bg-white px-3 py-2 font-mono text-base tabular-nums focus:border-brand-primary focus:outline-none focus:ring-2 focus:ring-brand-primary" @error('nik_anak') aria-invalid="true" @enderror>
                            <p class="mt-1 text-xs text-text-muted">Nomor Induk Kependudukan 16 digit</p>
                            @error('nik_anak')
                                <p class="mt-1 text-xs text-status-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="min-w-0">
                            <label for="no_hp_wa_last4" class="block text-sm font-medium">4 Digit Terakhir No. HP <span class="text-status-error" aria-hidden="true">*</span></label>
                            <input type="text" name="no_hp_wa_last4" id="no_hp_wa_last4" required maxlength="4" minlength="4" inputmode="numeric" placeholder="Contoh: 7890" autocomplete="off" value="{{ old('no_hp_wa_last4') }}" class="mt-1.5 block min-h-[44px] w-full rounded-md border border-border-control bg-white px-3 py-2 font-mono text-base tabular-nums focus:border-brand-primary focus:outline-none focus:ring-2 focus:ring-brand-primary" @error('no_hp_wa_last4') aria-invalid="true" @enderror>
                            <p class="mt-1 text-xs text-text-muted">4 digit terakhir nomor HP/WA yang terdaftar</p>
                            @error('no_hp_wa_last4')
                                <p class="mt-1 text-xs text-status-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex flex-col">
                            <span class="hidden h-[26px] sm:block" aria-hidden="true"></span>
                            <button type="submit" class="inline-flex min-h-[44px] w-full items-center justify-center rounded-md bg-brand-primary px-6 py-2 font-semibold text-white hover:bg-brand-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary focus-visible:ring-offset-2 sm:w-auto">Cek Status</button>
                        </div>
                    </form>
                </div>
            </div>
        </section>

        @if ($kurikulum_materi->count())
            <section id="program" class="scroll-mt-24 bg-surface-card">
                <div class="mx-auto max-w-6xl px-4 py-12 sm:py-16">
                    <h2 class="text-2xl font-bold tracking-tight text-brand-primary sm:text-3xl">Kurikulum &amp; Program</h2>
                    <p class="mt-2 max-w-[62ch] text-sm leading-relaxed text-text-muted">Rangkaian pembelajaran, pembiasaan harian, dan kegiatan pengembangan minat anak.</p>

                    @if ($kategoriAktif->count() === 1)
                        @php($kategoriTunggal = $kategoriAktif->keys()->first())
                        <ul class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                            @foreach ($materiPerKategori[$kategoriTunggal] as $km)
                                <li class="flex flex-col rounded-xl border border-border-default bg-surface-canvas p-5">
                                    <p class="text-xs font-semibold uppercase tracking-wide text-brand-accent">{{ $kategoriAktif[$kategoriTunggal] }}</p>
                                    <p class="mt-2 font-semibold text-text-primary">{{ $km->judul }}</p>
                                    @if ($km->jadwal_atau_usia)
                                        <p class="mt-1 font-mono text-xs tabular-nums text-text-muted">{{ $km->jadwal_atau_usia }}</p>
                                    @endif
                                    @if ($km->deskripsi)
                                        <p class="mt-2 text-sm leading-relaxed text-text-muted">{{ $km->deskripsi }}</p>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="mt-8 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                            @foreach ($kategoriAktif as $kategori => $label)
                                <div class="rounded-xl border border-border-default bg-surface-canvas p-5">
                                    <h3 class="text-sm font-semibold uppercase tracking-wide text-brand-accent">{{ $label }}</h3>
                                    <dl class="mt-3 divide-y divide-border-default">
                                        @foreach ($materiPerKategori[$kategori] as $km)
                                            <div class="py-3 first:pt-0 last:pb-0">
                                                <dt class="font-medium text-text-primary">{{ $km->judul }}</dt>
                                                @if ($km->jadwal_atau_usia)
                                                    <dd class="mt-0.5 font-mono text-xs tabular-nums text-text-muted">{{ $km->jadwal_atau_usia }}</dd>
                                                @endif
                                                @if ($km->deskripsi)
                                                    <dd class="mt-1 text-sm leading-relaxed text-text-muted">{{ $km->deskripsi }}</dd>
                                                @endif
                                            </div>
                                        @endforeach
                                    </dl>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </section>
        @endif

        @if ($fasilitas->count())
            <section id="fasilitas" class="scroll-mt-24 bg-surface-canvas">
                <div class="mx-auto max-w-6xl px-4 py-12 sm:py-16">
                    <h2 class="text-2xl font-bold tracking-tight text-brand-primary sm:text-3xl">Fasilitas</h2>
                    <p class="mt-2 max-w-[62ch] text-sm leading-relaxed text-text-muted">Ruang belajar dan area bermain yang aman, bersih, dan ramah anak.</p>
                    <div class="mt-8 grid gap-6 sm:grid-cols-2">
                        @foreach ($fasilitas as $f)
                            <article class="overflow-hidden rounded-xl border border-border-default bg-surface-card">
                                <div class="aspect-[4/3] w-full bg-brand-tint">
                                    @if ($f->foto_path)
                                        <img src="{{ asset($f->foto_path) }}" alt="{{ $f->nama_fasilitas }}" loading="lazy" class="h-full w-full object-cover">
                                    @else
                                        <div class="flex h-full items-center justify-center px-6 text-center text-sm font-semibold text-brand-primary">{{ $f->nama_fasilitas }}</div>
                                    @endif
                                </div>
                                <div class="p-5">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <h3 class="font-semibold text-text-primary">{{ $f->nama_fasilitas }}</h3>
                                        @if ($f->kondisi)
                                            <span class="rounded-full bg-brand-tint px-2.5 py-0.5 text-xs font-semibold text-brand-primary">{{ ucfirst($f->kondisi) }}</span>
                                        @endif
                                    </div>
                                    @if ($f->deskripsi)
                                        <p class="mt-1.5 text-sm leading-relaxed text-text-muted">{{ $f->deskripsi }}</p>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        @if ($guru->count())
            <section id="guru" class="scroll-mt-24 bg-surface-card">
                <div class="mx-auto max-w-6xl px-4 py-12 sm:py-16">
                    <h2 class="text-2xl font-bold tracking-tight text-brand-primary sm:text-3xl">Guru &amp; Tenaga Pendidik</h2>
                    <p class="mt-2 max-w-[62ch] text-sm leading-relaxed text-text-muted">Pendidik yang mendampingi tumbuh kembang anak setiap hari di RA Daarussalam.</p>
                    <ul class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($guru as $g)
                            <li class="rounded-xl border border-border-default bg-surface-canvas p-5">
                                <div class="flex items-center gap-4">
                                    @if ($g->foto_path)
                                        <img src="{{ asset($g->foto_path) }}" alt="Foto {{ $g->nama_lengkap }}" loading="lazy" class="h-16 w-16 shrink-0 rounded-full object-cover">
                                    @else
                                        <span aria-hidden="true" class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full bg-brand-tint text-2xl font-bold text-brand-primary ring-1 ring-inset ring-brand-accent/30">
                                            {{ Str::upper(Str::substr($g->nama_lengkap, 0, 1)) }}
                                        </span>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="font-semibold leading-snug text-text-primary">{{ $g->nama_lengkap }}</p>
                                        <div class="mt-1.5 flex flex-wrap gap-1.5">
                                            @if ($g->jabatan)
                                                <span class="rounded-full bg-brand-primary px-2.5 py-0.5 text-xs font-semibold text-white">{{ $g->jabatan }}</span>
                                            @endif
                                            @if ($g->pendidikan_terakhir)
                                                <span class="rounded-full border border-border-default bg-surface-card px-2.5 py-0.5 text-xs font-medium text-text-muted">{{ $g->pendidikan_terakhir }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @if ($g->tugas_kelas)
                                    <p class="mt-4 text-sm leading-relaxed text-text-muted">{{ $g->tugas_kelas }}</p>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            </section>
        @endif

        @if ($berita_agenda->count())
            <section id="berita" class="scroll-mt-24 bg-surface-canvas">
                <div class="mx-auto max-w-6xl px-4 py-12 sm:py-16">
                    <h2 class="text-2xl font-bold tracking-tight text-brand-primary sm:text-3xl">Berita &amp; Agenda</h2>
                    <p class="mt-2 max-w-[62ch] text-sm leading-relaxed text-text-muted">Kabar terbaru kegiatan belajar dan agenda sekolah.</p>
                    <div class="mt-8 grid gap-6 md:grid-cols-2">
                        @foreach ($berita_agenda as $ba)
                            <article class="flex flex-col overflow-hidden rounded-xl border border-border-default bg-surface-card">
                                @if ($ba->gambar_path)
                                    <div class="aspect-[16/10] w-full bg-brand-tint">
                                        <img src="{{ asset($ba->gambar_path) }}" alt="{{ $ba->judul }}" loading="lazy" class="h-full w-full object-cover">
                                    </div>
                                @endif
                                <div class="flex flex-1 flex-col p-5">
                                    <p class="flex items-center gap-2 text-xs font-semibold text-brand-accent">
                                        <span class="uppercase tracking-wide">{{ ucfirst($ba->jenis) }}</span>
                                        @if ($ba->tanggal_kegiatan)
                                            <span class="h-1 w-1 rounded-full bg-accent-rose" aria-hidden="true"></span>
                                            <time datetime="{{ $ba->tanggal_kegiatan->toDateString() }}" class="tabular-nums text-text-muted">{{ $ba->tanggal_kegiatan->translatedFormat('j M Y') }}</time>
                                        @endif
                                    </p>
                                    <h3 class="mt-2 font-semibold leading-snug text-text-primary">{{ $ba->judul }}</h3>
                                    @if ($ba->ringkasan)
                                        <p class="mt-1.5 text-sm leading-relaxed text-text-muted">{{ $ba->ringkasan }}</p>
                                    @elseif ($ba->isi_konten)
                                        <p class="mt-1.5 text-sm leading-relaxed text-text-muted">{{ Str::limit(strip_tags($ba->isi_konten), 160) }}</p>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        @if ($prestasi_siswa->count())
            <section id="prestasi" class="scroll-mt-24 bg-surface-card">
                <div class="mx-auto max-w-6xl px-4 py-12 sm:py-16">
                    <h2 class="text-2xl font-bold tracking-tight text-brand-primary sm:text-3xl">Prestasi Siswa</h2>
                    <p class="mt-2 max-w-[62ch] text-sm leading-relaxed text-text-muted">Capaian peserta didik pada lomba dan kegiatan tingkat kecamatan hingga nasional.</p>
                    <ul class="mt-8 divide-y divide-border-default border-y border-border-default">
                        @foreach ($prestasi_siswa as $ps)
                            <li class="flex flex-wrap items-center gap-x-5 gap-y-2 py-5">
                                <span class="w-14 shrink-0 font-mono text-sm tabular-nums text-text-muted">{{ $ps->tahun }}</span>
                                <div class="min-w-0 flex-1">
                                    <p class="font-semibold text-text-primary">{{ $ps->nama_kegiatan }}</p>
                                    <p class="mt-0.5 text-sm text-text-muted">{{ $ps->nama_peraih }} &middot; {{ $ps->tingkat }}</p>
                                </div>
                                <span class="rounded-full bg-brand-tint px-3 py-1 text-xs font-semibold text-brand-primary">{{ $ps->peringkat }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </section>
        @endif
    </main>

    <footer class="bg-brand-primary text-white">
        <div class="mx-auto grid max-w-6xl gap-10 px-4 py-12 sm:grid-cols-2 lg:grid-cols-[1.4fr_1fr_1fr]">
            <div>
                <div class="flex items-center gap-3">
                    <img src="/assets/images/logo-ra-daarussalam.png" alt="Logo {{ $namaSekolah }}" class="h-11 w-11 rounded-md bg-white object-contain p-1">
                    <p class="text-lg font-semibold leading-tight">{{ $namaSekolah }}</p>
                </div>
                <p class="mt-4 max-w-sm text-sm leading-relaxed text-white/75">
                    {{ $profil_sekolah?->visi ?? 'Raudhatul Athfal di bawah naungan Yayasan Pondok Pesantren Al-Huda, Bojonggede, Kabupaten Bogor.' }}
                </p>
                <p class="mt-3 max-w-sm text-sm leading-relaxed text-white/60">{{ $profil_sekolah->alamat ?? 'Bojonggede, Kab. Bogor, Jawa Barat' }}</p>
            </div>

            <div class="text-sm">
                <p class="font-semibold">Kontak &amp; Jam Layanan</p>
                <ul class="mt-3 space-y-1.5 text-white/80">
                    <li>
                        @if ($profil_sekolah?->no_telepon)
                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $profil_sekolah->no_telepon) }}" class="tabular-nums hover:text-white hover:underline">{{ $profil_sekolah->no_telepon }}</a>
                        @else
                            -
                        @endif
                    </li>
                    <li>
                        @if ($profil_sekolah?->email)
                            <a href="mailto:{{ $profil_sekolah->email }}" class="break-words hover:text-white hover:underline">{{ $profil_sekolah->email }}</a>
                        @else
                            -
                        @endif
                    </li>
                    @if ($profil_sekolah?->jam_operasional)
                        <li class="text-white/60">{{ $profil_sekolah->jam_operasional }}</li>
                    @endif
                </ul>
            </div>

            <nav class="flex flex-col text-sm" aria-label="Navigasi footer">
                <p class="font-semibold">Tautan Cepat</p>
                <div class="mt-2 flex flex-col">
                    @foreach ($navigasi as [$anchor, $label])
                        <a href="{{ $anchor }}" class="inline-flex min-h-[44px] items-center text-white/85 hover:text-white hover:underline">{{ $label }}</a>
                    @endforeach
                    <a href="{{ route('public.daftar.index') }}" class="inline-flex min-h-[44px] items-center text-white/85 hover:text-white hover:underline">Formulir Pendaftaran</a>
                    <a href="#cek-status" class="inline-flex min-h-[44px] items-center text-white/85 hover:text-white hover:underline">Cek Status Pendaftaran</a>
                    <a href="{{ route('login') }}" class="inline-flex min-h-[44px] items-center text-white/60 hover:text-white hover:underline">Masuk staf (Admin TU / Kepala Sekolah)</a>
                </div>
            </nav>
        </div>

        <div class="border-t border-white/15">
            <div class="mx-auto flex max-w-6xl flex-col gap-1 px-4 py-4 text-xs text-white/60 sm:flex-row sm:items-center sm:justify-between">
                <p>&copy; {{ date('Y') }} {{ $namaSekolah }} &middot; Yayasan Pondok Pesantren Al-Huda</p>
                <p>Cek status memakai NIK Anak &amp; 4 digit terakhir No. HP/WA.</p>
            </div>
        </div>
    </footer>
</body>
</html>
