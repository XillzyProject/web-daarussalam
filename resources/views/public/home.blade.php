<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $profil_sekolah->nama_sekolah ?? 'RA Daarussalam' }} — PPDB {{ $tahun_ajaran->nama_tahun ?? '' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-surface-canvas font-sans text-text-primary antialiased">
    @php
        $namaSekolah = $profil_sekolah->nama_sekolah ?? 'RA Daarussalam';
        $kuotaA = (int) ($tahun_ajaran->kuota_kelas_a ?? 0);
        $kuotaB = (int) ($tahun_ajaran->kuota_kelas_b ?? 0);
        $sisaA = (int) ($remaining_seats['A'] ?? 0);
        $sisaB = (int) ($remaining_seats['B'] ?? 0);
        $terisi = fn (int $kuota, int $sisa) => max(0, $kuota - $sisa);
        $persen = fn (int $kuota, int $sisa) => $kuota > 0 ? min(100, max(0, round((($kuota - $sisa) / $kuota) * 100))) : 0;
        $tanggal = fn ($value) => $value ? \Illuminate\Support\Carbon::parse($value)->locale('id')->translatedFormat('j F Y') : null;
        $tanggalSingkat = fn ($value) => $value ? \Illuminate\Support\Carbon::parse($value)->locale('id')->translatedFormat('j M Y') : null;
        $materiPerKategori = $kurikulum_materi->groupBy('kategori');
        $labelKategori = [
            'kurikulum' => 'Kurikulum Inti',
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

    <!-- 1. Top Navbar -->
    <header class="sticky top-0 z-40 border-b border-border-default bg-surface-card">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-3 px-4 lg:h-20 lg:gap-6 lg:px-6">
            <a href="{{ route('public.home') }}" class="inline-flex min-h-[44px] items-center gap-2.5 rounded-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary lg:gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-md border border-border-default bg-brand-tint lg:h-11 lg:w-11" aria-hidden="true">
                    <img src="/assets/images/logo-ra-daarussalam.png" alt="" class="h-8 w-8 object-contain lg:h-9 lg:w-9">
                </span>
                <span class="flex flex-col">
                    <span class="text-lg font-semibold leading-tight text-brand-primary">{{ $namaSekolah }}</span>
                    <span class="text-xs font-semibold text-text-muted">Yayasan Al-Huda &middot; Bojonggede</span>
                </span>
            </a>

            <nav aria-label="Navigasi utama" class="hidden items-center gap-1 lg:flex">
                @foreach ($navigasi as [$anchor, $label])
                    <a href="{{ $anchor }}" class="inline-flex min-h-[44px] items-center rounded-md px-3.5 text-sm font-medium text-text-primary transition-colors hover:bg-brand-tint hover:text-brand-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary">{{ $label }}</a>
                @endforeach
                <a href="#cek-status" class="inline-flex min-h-[44px] items-center rounded-md px-3.5 text-sm font-medium text-text-primary transition-colors hover:bg-brand-tint hover:text-brand-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary">Cek Status</a>
            </nav>

            <div class="flex items-center gap-2 lg:gap-3">
                <a href="{{ route('public.daftar.index') }}" class="hidden min-h-[44px] items-center justify-center rounded-md bg-brand-primary px-6 py-2.5 text-[15px] font-semibold text-white transition-colors hover:bg-brand-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary focus-visible:ring-offset-2 sm:inline-flex">
                    Daftar Sekarang
                </a>
                <button id="mobile-menu-toggle" type="button" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="mobile-nav-drawer" class="inline-flex h-11 w-11 min-w-[44px] min-h-[44px] items-center justify-center rounded-md border border-border-default bg-surface-card text-text-primary transition-colors hover:bg-brand-tint hover:text-brand-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary lg:hidden">
                    <svg width="22" height="22" viewBox="0 0 22 22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                        <path d="M3.5 6h15M3.5 11h15M3.5 16h15" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Drawer Navigasi Mobile -->
        <nav id="mobile-nav-drawer" hidden aria-label="Menu navigasi mobile" class="border-t border-border-default bg-surface-card px-4 py-4 lg:hidden">
            <div class="flex flex-col gap-1">
                @foreach ($navigasi as [$anchor, $label])
                    <a href="{{ $anchor }}" class="mobile-nav-link inline-flex min-h-[44px] items-center rounded-md px-3 text-sm font-medium text-text-primary hover:bg-brand-tint hover:text-brand-primary">{{ $label === 'Profil' ? 'Profil Sekolah' : ($label === 'Program' ? 'Kurikulum & Program' : ($label === 'Guru' ? 'Guru & Staf' : $label)) }}</a>
                @endforeach
                <a href="#cek-status" class="mobile-nav-link inline-flex min-h-[44px] items-center rounded-md px-3 text-sm font-medium text-text-primary hover:bg-brand-tint hover:text-brand-primary">Cek Status</a>
                <div class="pt-2">
                    <a href="{{ route('public.daftar.index') }}" class="inline-flex min-h-[44px] w-full items-center justify-center rounded-md bg-brand-primary px-6 py-2.5 text-[15px] font-semibold text-white hover:bg-brand-hover">Daftar Sekarang</a>
                </div>
            </div>
        </nav>
    </header>

    <main id="main" class="flex-1">
        <!-- 2. Split Hero Asimetris -->
        <section class="bg-surface-canvas py-10 lg:py-20">
            <div class="mx-auto grid max-w-6xl grid-cols-1 items-center gap-8 px-4 lg:grid-cols-12 lg:gap-12 lg:px-6">
                <div class="flex flex-col gap-6 lg:col-span-7">
                    <div>
                        <span class="inline-flex items-center gap-2 rounded-full border border-accent-rose bg-brand-tint px-3 py-1.5 font-semibold tabular-nums text-brand-primary lg:px-3.5">
                            <span class="h-2 w-2 shrink-0 rounded-full bg-brand-primary" aria-hidden="true"></span>
                            <span class="text-xs font-semibold">
                                @if ($profil_sekolah?->akreditasi) Akreditasi {{ $profil_sekolah->akreditasi }} &middot; @endif
                                PPDB TA {{ $tahun_ajaran->nama_tahun ?? '—' }}
                                @if ($profil_sekolah?->npsn) &middot; NPSN {{ $profil_sekolah->npsn }}@endif
                            </span>
                        </span>
                    </div>

                    <h1 class="text-balance text-[32px] font-bold leading-[1.19] tracking-tight text-text-primary lg:text-5xl lg:leading-[1.125]">
                        Pendaftaran Murid Baru {{ $namaSekolah }}
                    </h1>

                    <p class="max-w-prose text-pretty text-base leading-relaxed text-text-muted lg:text-[17px]">
                        @if ($profil_sekolah?->visi)
                            {{ $profil_sekolah->visi }}
                        @elseif ($profil_sekolah?->alamat)
                            {{ $profil_sekolah->alamat }}
                        @endif
                    </p>

                    <div class="flex flex-col gap-3 pt-1 sm:flex-row sm:flex-wrap sm:items-center sm:gap-4">
                        <a href="{{ route('public.daftar.index') }}" class="inline-flex min-h-[44px] w-full items-center justify-center gap-2 rounded-md bg-brand-primary px-6 py-3 text-[15px] font-semibold text-white transition-colors hover:bg-brand-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary focus-visible:ring-offset-2 sm:w-auto">
                            <span>Daftar Sekarang</span>
                            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3.75 9h10.5M9.75 4.5 14.25 9l-4.5 4.5" />
                            </svg>
                        </a>
                        <a href="#cek-status" class="inline-flex min-h-[44px] w-full items-center justify-center rounded-md border border-accent-rose bg-brand-tint px-6 py-3 text-[15px] font-semibold text-brand-primary transition-colors hover:bg-border-default focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary focus-visible:ring-offset-2 sm:w-auto">
                            Cek Status
                        </a>
                    </div>

                    @if ($tahun_ajaran)
                        <div class="mt-2 grid grid-cols-1 gap-5 border-t border-border-default pt-6 sm:grid-cols-2 lg:gap-6">
                            @foreach ([['A', 'Kelompok A (4–5 thn)', $sisaA, $kuotaA], ['B', 'Kelompok B (≥5 thn)', $sisaB, $kuotaB]] as [$kelas, $labelKelas, $sisa, $kuota])
                                <div class="flex flex-col gap-2">
                                    <div class="flex items-baseline justify-between gap-2">
                                        <span class="text-sm font-medium text-text-primary">{{ $labelKelas }}</span>
                                        <span class="text-xs font-semibold tabular-nums text-brand-primary">
                                            @if ($kuota > 0)
                                                Terisi {{ $terisi($kuota, $sisa) }}/{{ $kuota }} &middot; Sisa {{ $sisa }}
                                            @else
                                                Kuota belum ditetapkan
                                            @endif
                                        </span>
                                    </div>
                                    <div class="h-2.5 w-full overflow-hidden rounded-full bg-border-default" role="progressbar" aria-valuenow="{{ $terisi($kuota, $sisa) }}" aria-valuemin="0" aria-valuemax="{{ $kuota }}" aria-label="Kuota Kelompok {{ $kelas }} terisi {{ $terisi($kuota, $sisa) }} dari {{ $kuota }}">
                                        <div class="h-full rounded-full {{ $kuota > 0 && $sisa <= 0 ? 'bg-status-error' : 'bg-brand-primary' }}" style="width: {{ $persen($kuota, $sisa) }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="lg:col-span-5">
                    <figure class="overflow-hidden rounded-xl border border-border-default bg-surface-card shadow-sm lg:shadow-md">
                        <img src="/assets/images/illustrations/hero-ra-daarussalam.jpg" alt="Guru RA Daarussalam menyambut peserta didik menuju ruang kelas belajar" width="960" height="720" fetchpriority="high" class="aspect-[4/3] w-full object-cover">
                        <figcaption class="flex items-center justify-between gap-3 border-t border-border-default bg-surface-card px-4 py-3 lg:px-5 lg:py-3.5">
                            <span class="text-sm text-text-muted">Suasana belajar aktif dengan seragam ungu khas RA Daarussalam</span>
                            <span class="shrink-0 text-xs font-semibold tabular-nums text-brand-primary">5 Rombel</span>
                        </figcaption>
                    </figure>
                </div>
            </div>
        </section>

        <!-- 3. Info Strip Kontras Gelap -->
        @if ($tahun_ajaran)
            <section aria-label="Ringkasan informasi PPDB" class="bg-brand-primary py-8 text-white">
                <div class="mx-auto grid max-w-6xl grid-cols-2 gap-6 px-4 lg:grid-cols-4 lg:gap-8 lg:px-6">
                    <div class="flex flex-col gap-1">
                        <span class="text-xs font-semibold uppercase text-accent-rose-soft">Tahun Ajaran</span>
                        <span class="text-lg font-semibold tabular-nums text-white lg:text-xl">{{ $tahun_ajaran->nama_tahun }}</span>
                        <span class="text-sm text-brand-tint">Usia minimal 48 bulan per 1 Juli</span>
                    </div>
                    <div class="flex flex-col gap-1">
                        <span class="text-xs font-semibold uppercase text-accent-rose-soft">Gelombang Aktif</span>
                        <span class="text-lg font-semibold text-white lg:text-xl">{{ $gelombang->nama_gelombang ?? 'Belum dibuka' }}</span>
                        <span class="text-sm text-brand-tint">
                            @if ($gelombang)
                                {{ $tanggalSingkat($gelombang->tanggal_mulai) }}&ndash;{{ $tanggalSingkat($gelombang->tanggal_selesai) }}
                            @else
                                Daftar online tanpa akun login
                            @endif
                        </span>
                    </div>
                    <div class="flex flex-col gap-1">
                        <span class="text-xs font-semibold uppercase text-accent-rose-soft">Total Biaya Masuk</span>
                        <span class="text-lg font-semibold tabular-nums text-white lg:text-xl">Rp{{ number_format((int) $tahun_ajaran->total_biaya, 0, ',', '.') }}</span>
                        <span class="text-sm tabular-nums text-brand-tint">Min. awal Rp100.000 &middot; maks. 3 cicilan</span>
                    </div>
                    <div class="flex flex-col gap-1">
                        <span class="text-xs font-semibold uppercase text-accent-rose-soft">Kontak TU</span>
                        <span class="text-lg font-semibold tabular-nums text-white lg:text-xl">
                            @if ($profil_sekolah?->no_telepon)
                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $profil_sekolah->no_telepon) }}" class="hover:underline">{{ $profil_sekolah->no_telepon }}</a>
                            @else
                                -
                            @endif
                        </span>
                        <span class="text-sm text-brand-tint">Layanan tatap muka &amp; WhatsApp</span>
                    </div>
                </div>
            </section>
        @endif

        <!-- Flash message -->
        @if (session('error') || session('success'))
            <div class="mx-auto max-w-6xl px-4 pt-8 lg:px-6">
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

        <!-- 4. Section Profil Sekolah -->
        <section id="profil" class="scroll-mt-24 border-b border-border-default bg-surface-card py-12 lg:py-20">
            <div class="mx-auto grid max-w-6xl grid-cols-1 items-center gap-8 px-4 lg:grid-cols-12 lg:gap-12 lg:px-6">
                <div class="lg:col-span-5">
                    <div class="overflow-hidden rounded-xl border border-border-default">
                        <img src="/assets/images/illustrations/gedung-ra-daarussalam.jpg" alt="Gedung sekolah RA Daarussalam di Bojonggede, Kabupaten Bogor" width="960" height="720" loading="lazy" class="aspect-[4/3] w-full object-cover">
                    </div>
                </div>

                <div class="flex flex-col gap-5 lg:col-span-7">
                    <div>
                        <span class="text-xs font-semibold uppercase text-brand-primary">Profil Lembaga</span>
                        <h2 class="mt-1 text-2xl font-bold leading-tight tracking-tight text-text-primary lg:text-3xl">Tentang {{ $namaSekolah }}</h2>
                    </div>

                    @if ($profil_sekolah?->sejarah)
                        <p class="max-w-prose text-pretty text-base leading-relaxed text-text-muted">{{ $profil_sekolah->sejarah }}</p>
                    @endif

                    <div class="grid grid-cols-1 gap-5 pt-1 sm:grid-cols-2 sm:gap-6">
                        <div>
                            <h3 class="mb-1.5 text-lg font-semibold text-text-primary">Visi Sekolah</h3>
                            <p class="text-pretty text-sm leading-relaxed text-text-muted">
                                {{ $profil_sekolah?->visi ?? 'Membentuk generasi anak usia dini yang beriman, berakhlak mulia, ceria, dan mandiri.' }}
                            </p>
                        </div>
                        <div>
                            <h3 class="mb-1.5 text-lg font-semibold text-text-primary">Misi &amp; Jam Belajar</h3>
                            @if ($profil_sekolah?->misi)
                                @php($butirMisi = preg_split('/\s*\d+\.\s*/', trim($profil_sekolah->misi), -1, PREG_SPLIT_NO_EMPTY))
                                @if (count($butirMisi) > 1)
                                    <ol class="list-decimal space-y-1 pl-4 text-sm leading-relaxed text-text-muted">
                                        @foreach ($butirMisi as $butir)
                                            <li>{{ $butir }}</li>
                                        @endforeach
                                    </ol>
                                @else
                                    <p class="text-pretty text-sm leading-relaxed text-text-muted">{{ $profil_sekolah->misi }}</p>
                                @endif
                            @else
                                <p class="text-pretty text-sm leading-relaxed text-text-muted">Menyelenggarakan pembelajaran aktif dan pembiasaan ibadah harian.</p>
                            @endif
                            @if ($profil_sekolah?->jam_operasional)
                                <p class="mt-2 text-sm text-text-muted">Jam belajar: <strong class="font-semibold tabular-nums text-text-primary">{{ $profil_sekolah->jam_operasional }}</strong></p>
                            @endif
                        </div>
                    </div>

                    @if ($profil_sekolah)
                        <div class="flex flex-wrap items-center gap-x-8 gap-y-2 border-t border-border-default pt-4 tabular-nums">
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-semibold text-text-muted">NSM</span>
                                <span class="font-mono text-[13px] font-semibold text-brand-primary">{{ $profil_sekolah->nsm ?? '-' }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-semibold text-text-muted">NPSN</span>
                                <span class="font-mono text-[13px] font-semibold text-brand-primary">{{ $profil_sekolah->npsn ?? '-' }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-semibold text-text-muted">Status</span>
                                <span class="text-sm font-medium text-brand-primary">{{ $profil_sekolah->akreditasi ? 'Terakreditasi '.$profil_sekolah->akreditasi : '-' }}</span>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </section>

        <!-- 5. Section Pita Cek Status Pendaftaran -->
        <section id="cek-status" class="scroll-mt-24 border-b border-border-default bg-brand-tint py-12 lg:py-16">
            <div class="mx-auto grid max-w-6xl grid-cols-1 items-center gap-8 px-4 lg:grid-cols-12 lg:gap-10 lg:px-6">
                <div class="flex flex-col gap-3 lg:col-span-5">
                    <span class="text-xs font-semibold uppercase text-brand-primary">Verifikasi 2 Faktor UU PDP</span>
                    <h2 class="text-2xl font-bold leading-tight tracking-tight text-text-primary lg:text-3xl">Cek Status Pendaftaran</h2>
                    <p class="text-pretty text-base leading-relaxed text-text-muted">
                        Pantau status verifikasi dan kelengkapan berkas fisik susulan tanpa perlu login. Data pribadi anak dilindungi sesuai UU No. 27 Tahun 2022.
                    </p>
                </div>

                <div class="lg:col-span-7">
                    <form method="POST" action="{{ route('public.cek-status.store') }}" class="flex flex-col gap-4 rounded-xl border border-border-default bg-surface-card p-5 shadow-sm lg:p-6">
                        @csrf

                        @if ($errors->any())
                            <div role="alert" class="rounded-lg border border-[#F5C2C0] bg-[#FEECEB] p-4 text-sm text-status-error">
                                <ul class="list-disc space-y-1 pl-5">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="grid grid-cols-1 items-end gap-4 md:grid-cols-12">
                            <div class="min-w-0 md:col-span-5">
                                <label for="nik_anak" class="mb-1.5 block text-sm font-medium text-text-primary">NIK Anak <span class="text-xs text-text-muted">(16 digit)</span> <span class="text-status-error" aria-hidden="true">*</span></label>
                                <input type="text" name="nik_anak" id="nik_anak" required maxlength="16" inputmode="numeric" placeholder="16 digit angka" autocomplete="off" value="{{ old('nik_anak') }}" class="min-h-[44px] w-full rounded-md border border-border-control bg-surface-card px-3.5 py-2.5 text-sm tabular-nums text-text-primary placeholder:text-text-muted focus:border-brand-primary focus:outline-none focus:ring-2 focus:ring-brand-primary/25" @error('nik_anak') aria-invalid="true" aria-describedby="err_nik_anak" @enderror>
                                @error('nik_anak')
                                    <p id="err_nik_anak" class="mt-1 text-sm text-status-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="min-w-0 md:col-span-4">
                                <label for="no_hp_wa_last4" class="mb-1.5 block text-sm font-medium text-text-primary">4 Digit Terakhir No. HP/WA <span class="text-status-error" aria-hidden="true">*</span></label>
                                <input type="tel" name="no_hp_wa_last4" id="no_hp_wa_last4" required maxlength="4" minlength="4" inputmode="numeric" placeholder="Contoh: 7890" autocomplete="off" value="{{ old('no_hp_wa_last4') }}" class="min-h-[44px] w-full rounded-md border border-border-control bg-surface-card px-3.5 py-2.5 text-sm tabular-nums text-text-primary placeholder:text-text-muted focus:border-brand-primary focus:outline-none focus:ring-2 focus:ring-brand-primary/25" @error('no_hp_wa_last4') aria-invalid="true" aria-describedby="err_no_hp_wa_last4" @enderror>
                                @error('no_hp_wa_last4')
                                    <p id="err_no_hp_wa_last4" class="mt-1 text-sm text-status-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="md:col-span-3">
                                <button type="submit" class="inline-flex min-h-[44px] w-full items-center justify-center rounded-md bg-brand-primary px-5 py-2.5 text-[15px] font-semibold text-white transition-colors hover:bg-brand-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary focus-visible:ring-offset-2">Cek Status</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </section>

        <!-- 6A. Kurikulum & Program -->
        @if ($kurikulum_materi->count())
            <section id="program" class="scroll-mt-24 border-b border-border-default bg-surface-card py-12 lg:py-20">
                <div class="mx-auto max-w-6xl px-4 lg:px-6">
                    <div class="mb-8 max-w-2xl lg:mb-12">
                        <span class="text-xs font-semibold uppercase text-brand-primary">Kurikulum &amp; Program</span>
                        <h2 class="mt-1 text-2xl font-bold leading-tight tracking-tight text-text-primary lg:text-3xl">Belajar Aktif, Santun, dan Menyenangkan</h2>
                    </div>

                    @if ($kategoriAktif->count() === 1)
                        @php($kategoriTunggal = $kategoriAktif->keys()->first())
                        <ul class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                            @foreach ($materiPerKategori[$kategoriTunggal] as $km)
                                <li class="flex flex-col gap-2 rounded-xl border border-border-default bg-surface-canvas p-5">
                                    <span class="text-xs font-semibold uppercase text-brand-primary">{{ $kategoriAktif[$kategoriTunggal] }}</span>
                                    <span class="text-lg font-semibold text-text-primary">{{ $km->judul }}</span>
                                    @if ($km->jadwal_atau_usia)
                                        <span class="font-mono text-[13px] font-semibold tabular-nums text-brand-accent">{{ $km->jadwal_atau_usia }}</span>
                                    @endif
                                    @if ($km->deskripsi)
                                        <span class="text-sm leading-relaxed text-text-muted">{{ $km->deskripsi }}</span>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="grid grid-cols-1 gap-8 md:grid-cols-3 lg:gap-10">
                            @foreach ($kategoriAktif as $kategori => $label)
                                <div class="flex flex-col gap-3 border-t-2 pt-4 {{ $loop->first ? 'border-brand-primary' : ($loop->index === 1 ? 'border-accent-rose' : 'border-brand-accent') }}">
                                    <h3 class="text-lg font-semibold text-text-primary">{{ $label }}</h3>
                                    @if ($kategori === 'ekstrakurikuler')
                                        @if ($materiPerKategori[$kategori]->first()->deskripsi)
                                            <p class="text-pretty text-sm text-text-muted">{{ $materiPerKategori[$kategori]->first()->deskripsi }}</p>
                                        @endif
                                        <div class="flex flex-wrap gap-2 pt-1">
                                            @foreach ($materiPerKategori[$kategori] as $km)
                                                <span class="inline-flex items-center rounded-full bg-brand-tint px-3 py-1 text-xs font-semibold text-brand-primary">{{ $km->judul }}</span>
                                            @endforeach
                                        </div>
                                    @else
                                        <dl class="flex flex-col divide-y divide-border-default">
                                            @foreach ($materiPerKategori[$kategori] as $km)
                                                <div class="py-3 first:pt-0 last:pb-0">
                                                    <dt class="text-sm font-semibold text-text-primary">{{ $km->judul }}</dt>
                                                    @if ($km->jadwal_atau_usia)
                                                        <dd class="mt-0.5 font-mono text-xs font-semibold tabular-nums text-text-muted">{{ $km->jadwal_atau_usia }}</dd>
                                                    @endif
                                                    @if ($km->deskripsi)
                                                        <dd class="mt-1 text-pretty text-sm leading-relaxed text-text-muted">{{ $km->deskripsi }}</dd>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </dl>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </section>
        @endif

        <!-- 6B. Fasilitas -->
        @if ($fasilitas->count())
            <section id="fasilitas" class="scroll-mt-24 border-b border-border-default bg-surface-canvas py-12 lg:py-20">
                <div class="mx-auto max-w-6xl px-4 lg:px-6">
                    <div class="mb-8 flex flex-col justify-between gap-4 md:mb-10 md:flex-row md:items-end">
                        <div>
                            <span class="text-xs font-semibold uppercase text-brand-primary">Fasilitas Sekolah</span>
                            <h2 class="mt-1 text-2xl font-bold leading-tight tracking-tight text-text-primary lg:text-3xl">Lingkungan Belajar Aman &amp; Terawat</h2>
                        </div>
                        <p class="max-w-md text-pretty text-sm leading-relaxed text-text-muted">Setiap ruang dirancang dengan skala anak usia dini agar nyaman untuk belajar, beribadah, dan bermain.</p>
                    </div>

                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 md:gap-8">
                        @foreach ($fasilitas as $f)
                            <figure class="flex flex-col gap-3">
                                <div class="overflow-hidden rounded-xl border border-border-default bg-surface-card">
                                    @if ($f->foto_path)
                                        <img src="{{ asset($f->foto_path) }}" alt="{{ $f->nama_fasilitas }}" loading="lazy" class="aspect-[4/3] w-full object-cover">
                                    @else
                                        <div class="flex aspect-[4/3] w-full items-center justify-center bg-brand-tint px-6 text-center text-sm font-semibold text-brand-primary">{{ $f->nama_fasilitas }}</div>
                                    @endif
                                </div>
                                <figcaption class="flex flex-col gap-1.5">
                                    <div class="flex items-center justify-between gap-3">
                                        <span class="text-lg font-semibold text-text-primary">{{ $f->nama_fasilitas }}</span>
                                        @if ($f->kondisi)
                                            <span class="inline-flex shrink-0 items-center rounded-full bg-brand-tint px-2.5 py-1 text-xs font-semibold text-brand-primary">{{ ucfirst($f->kondisi) }}</span>
                                        @endif
                                    </div>
                                    @if ($f->deskripsi)
                                        <span class="text-pretty text-sm leading-relaxed text-text-muted">{{ $f->deskripsi }}</span>
                                    @endif
                                </figcaption>
                            </figure>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <!-- 6C. Guru & Tenaga Pendidik -->
        @if ($guru->count())
            <section id="guru" class="scroll-mt-24 border-b border-border-default bg-surface-card py-12 lg:py-20">
                <div class="mx-auto max-w-6xl px-4 lg:px-6">
                    <div class="mb-8 max-w-2xl lg:mb-10">
                        <span class="text-xs font-semibold uppercase text-brand-primary">Guru &amp; Tenaga Pendidik</span>
                        <h2 class="mt-1 text-2xl font-bold leading-tight tracking-tight text-text-primary lg:text-3xl">Pendamping Hangat Putra-Putri Anda</h2>
                    </div>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-3 md:gap-6">
                        @foreach ($guru as $g)
                            <article class="flex flex-col items-center gap-4 rounded-xl border border-border-default bg-surface-canvas p-5 text-center md:p-6">
                                <div class="h-28 w-28 shrink-0 overflow-hidden rounded-full border-2 border-accent-rose bg-brand-tint">
                                    @if ($g->foto_path)
                                        <img src="{{ asset($g->foto_path) }}" alt="Foto {{ $g->nama_lengkap }}" loading="lazy" class="h-full w-full object-cover">
                                    @else
                                        <span aria-hidden="true" class="flex h-full w-full items-center justify-center text-3xl font-bold text-brand-primary">{{ Str::upper(Str::substr($g->nama_lengkap, 0, 1)) }}</span>
                                    @endif
                                </div>
                                <div class="flex flex-col items-center gap-2">
                                    <h3 class="text-lg font-semibold text-text-primary">{{ $g->nama_lengkap }}</h3>
                                    @if ($g->jabatan)
                                        <span class="inline-flex items-center rounded-full bg-brand-tint px-3 py-1 text-xs font-semibold text-brand-primary">{{ $g->jabatan }}</span>
                                    @endif
                                    @if ($g->pendidikan_terakhir || $g->tugas_kelas)
                                        <p class="pt-1 text-pretty text-sm text-text-muted">{{ trim(($g->pendidikan_terakhir ? 'Pendidikan '.$g->pendidikan_terakhir.'. ' : '').($g->tugas_kelas ?? '')) }}</p>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <!-- 6D. Berita & Agenda -->
        @if ($berita_agenda->count())
            <section id="berita" class="scroll-mt-24 border-b border-border-default bg-surface-canvas py-12 lg:py-20">
                <div class="mx-auto max-w-6xl px-4 lg:px-6">
                    <div class="mb-8 flex flex-col justify-between gap-4 md:mb-10 md:flex-row md:items-end">
                        <div>
                            <span class="text-xs font-semibold uppercase text-brand-primary">Berita &amp; Agenda</span>
                            <h2 class="mt-1 text-2xl font-bold leading-tight tracking-tight text-text-primary lg:text-3xl">Kabar Terbaru &amp; Kegiatan Sekolah</h2>
                        </div>
                        @if ($tahun_ajaran)
                            <span class="tabular-nums text-sm font-medium text-text-muted">Tahun Ajaran {{ $tahun_ajaran->nama_tahun }}</span>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 gap-8 md:grid-cols-2">
                        @foreach ($berita_agenda as $ba)
                            <article class="flex flex-col gap-3">
                                @if ($ba->gambar_path)
                                    <div class="overflow-hidden rounded-xl border border-border-default bg-surface-card">
                                        <img src="{{ asset($ba->gambar_path) }}" alt="{{ $ba->judul }}" loading="lazy" class="aspect-[16/10] w-full object-cover">
                                    </div>
                                @endif
                                <div class="flex items-center gap-3 pt-1">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $ba->jenis === 'agenda' ? 'bg-brand-tint text-brand-primary' : 'bg-accent-rose-soft text-text-primary' }}">{{ ucfirst($ba->jenis) }}</span>
                                    @if ($ba->tanggal_kegiatan)
                                        <time datetime="{{ $ba->tanggal_kegiatan->toDateString() }}" class="tabular-nums text-sm text-text-muted">{{ $ba->tanggal_kegiatan->translatedFormat('j F Y') }}</time>
                                    @endif
                                </div>
                                <h3 class="text-lg font-semibold leading-snug text-text-primary">{{ $ba->judul }}</h3>
                                @if ($ba->ringkasan || $ba->isi_konten)
                                    <p class="text-pretty text-sm leading-relaxed text-text-muted">{{ $ba->ringkasan ?: Str::limit(strip_tags($ba->isi_konten), 160) }}</p>
                                @endif
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <!-- 6E. Prestasi Siswa -->
        @if ($prestasi_siswa->count())
            <section id="prestasi" class="scroll-mt-24 bg-surface-card py-12 lg:py-20">
                <div class="mx-auto max-w-6xl px-4 lg:px-6">
                    <div class="mb-8 max-w-2xl lg:mb-10">
                        <span class="text-xs font-semibold uppercase text-brand-primary">Prestasi Siswa</span>
                        <h2 class="mt-1 text-2xl font-bold leading-tight tracking-tight text-text-primary lg:text-3xl">Jejak Karya &amp; Pencapaian Anak</h2>
                    </div>

                    <ul class="divide-y divide-border-default border-y border-border-default">
                        @foreach ($prestasi_siswa as $ps)
                            <li class="grid grid-cols-1 items-center gap-2 py-4 md:grid-cols-12 md:gap-3 md:py-5">
                                <span class="font-mono text-[13px] font-semibold tabular-nums text-brand-primary md:col-span-2">{{ $ps->tahun }}</span>
                                <div class="md:col-span-6">
                                    <p class="text-lg font-semibold leading-snug text-text-primary">{{ $ps->nama_kegiatan }}</p>
                                    @if ($ps->nama_peraih)
                                        <p class="mt-0.5 text-sm text-text-muted">{{ $ps->nama_peraih }}</p>
                                    @endif
                                </div>
                                <span class="text-sm text-text-muted md:col-span-2">{{ $ps->tingkat }}</span>
                                <div class="md:col-span-2 md:text-right">
                                    <span class="inline-flex items-center rounded-full bg-brand-tint px-3 py-1 text-xs font-semibold text-brand-primary">{{ $ps->peringkat }}</span>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </section>
        @endif
    </main>

    <!-- 7. Footer Kontras Gelap -->
    <footer class="bg-brand-primary pb-8 pt-10 text-white lg:pt-14">
        <div class="mx-auto grid max-w-6xl grid-cols-1 gap-10 px-4 pb-10 lg:grid-cols-3 lg:px-6">
            <div class="flex flex-col gap-3">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-md bg-white/95" aria-hidden="true">
                        <img src="/assets/images/logo-ra-daarussalam.png" alt="" class="h-8 w-8 object-contain">
                    </span>
                    <span class="text-lg font-semibold text-white">{{ $namaSekolah }}</span>
                </div>
                <p class="text-pretty text-sm leading-relaxed text-brand-tint">
                    {{ $profil_sekolah?->alamat ?? 'Yayasan Pondok Pesantren Al-Huda, Bojonggede, Kabupaten Bogor, Jawa Barat.' }}
                </p>
            </div>

            <div class="flex flex-col gap-2.5">
                <h3 class="mb-1 text-lg font-semibold text-white">Kontak &amp; Layanan TU</h3>
                <p class="text-sm tabular-nums text-brand-tint">
                    WhatsApp: @if ($profil_sekolah?->no_telepon)<a href="tel:{{ preg_replace('/[^0-9+]/', '', $profil_sekolah->no_telepon) }}" class="hover:text-white hover:underline">{{ $profil_sekolah->no_telepon }}</a>@else -@endif
                </p>
                <p class="break-words text-sm text-brand-tint">
                    Email: @if ($profil_sekolah?->email)<a href="mailto:{{ $profil_sekolah->email }}" class="hover:text-white hover:underline">{{ $profil_sekolah->email }}</a>@else -@endif
                </p>
                @if ($profil_sekolah?->jam_operasional)
                    <p class="text-sm tabular-nums text-brand-tint">Jam Layanan: {{ $profil_sekolah->jam_operasional }}</p>
                @endif
            </div>

            <nav class="flex flex-col gap-1" aria-label="Navigasi footer">
                <h3 class="mb-1 text-lg font-semibold text-white">Tautan Cepat</h3>
                <a href="#profil" class="inline-flex min-h-[44px] items-center text-sm text-brand-tint transition-colors hover:text-white">Profil Sekolah</a>
                <a href="#program" class="inline-flex min-h-[44px] items-center text-sm text-brand-tint transition-colors hover:text-white">Kurikulum &amp; Program</a>
                <a href="#cek-status" class="inline-flex min-h-[44px] items-center text-sm text-brand-tint transition-colors hover:text-white">Cek Status Pendaftaran</a>
                <a href="{{ route('login') }}" class="inline-flex min-h-[44px] items-center gap-1.5 text-sm font-medium text-accent-rose-soft transition-colors hover:text-white">
                    <span>Masuk Staf</span>
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6.5 2.5h-3v11h3M10 5l3 3-3 3M13 8H6.5" />
                    </svg>
                </a>
            </nav>
        </div>

        <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-3 border-t border-white/20 px-4 pt-6 text-center sm:flex-row sm:text-left lg:px-6">
            <p class="tabular-nums text-sm text-brand-tint">
                &copy; {{ date('Y') }} {{ $namaSekolah }} Bojonggede
                @if ($profil_sekolah?->nsm)
                    &middot; NSM {{ $profil_sekolah->nsm }}
                @endif
                @if ($profil_sekolah?->npsn)
                    &middot; NPSN {{ $profil_sekolah->npsn }}
                @endif
            </p>
            <p class="text-sm text-brand-tint">Sistem Informasi CMS &amp; PPDB/SPMB</p>
        </div>
    </footer>

    <script>
        (function () {
            var btn = document.getElementById('mobile-menu-toggle');
            var drawer = document.getElementById('mobile-nav-drawer');
            if (!btn || !drawer) return;
            btn.addEventListener('click', function () {
                var isOpen = !drawer.hidden;
                drawer.hidden = isOpen;
                btn.setAttribute('aria-expanded', String(!isOpen));
            });
            drawer.querySelectorAll('a').forEach(function (link) {
                link.addEventListener('click', function () {
                    drawer.hidden = true;
                    btn.setAttribute('aria-expanded', 'false');
                });
            });
        })();
    </script>
</body>
</html>
