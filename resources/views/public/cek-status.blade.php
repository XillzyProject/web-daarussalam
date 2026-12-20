<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Cek Status Pendaftaran - RA Daarussalam</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-surface-canvas font-sans text-text-primary antialiased">
    @php
        $statusMap = [
            'menunggu_verifikasi' => ['label' => 'Menunggu Verifikasi', 'class' => 'bg-status-warning-bg text-status-warning'],
            'terverifikasi' => ['label' => 'Terverifikasi', 'class' => 'bg-status-info-bg text-status-info'],
            'diterima' => ['label' => 'Diterima', 'class' => 'bg-status-success-bg text-status-success'],
            'ditolak' => ['label' => 'Ditolak', 'class' => 'bg-status-error-bg text-status-error'],
        ];
        $berkasMap = [
            'lengkap' => ['label' => 'Lengkap', 'class' => 'bg-status-success-bg text-status-success', 'note' => 'Seluruh berkas fisik telah diterima dan dinyatakan lengkap di ruang TU.'],
            'kurang_berkas' => ['label' => 'Kurang Berkas', 'class' => 'bg-status-warning-bg text-status-warning', 'note' => 'Masih ada berkas fisik yang harus dilengkapi di ruang TU.'],
            'belum_dicek' => ['label' => 'Belum Dicek', 'class' => 'bg-brand-tint text-brand-primary', 'note' => 'Berkas fisik belum diperiksa. Mohon serahkan di ruang TU (boleh menyusul).'],
            'belum_diserahkan' => ['label' => 'Belum Diserahkan', 'class' => 'bg-brand-tint text-brand-primary', 'note' => 'Berkas fisik belum diserahkan. Mohon serahkan di ruang TU (boleh menyusul).'],
        ];
        $bayarMap = [
            'belum_bayar' => ['label' => 'Belum Bayar', 'class' => 'bg-status-warning-bg text-status-warning'],
            'cicilan' => ['label' => 'Cicilan', 'class' => 'bg-brand-tint text-brand-primary'],
            'lunas' => ['label' => 'Lunas', 'class' => 'bg-status-success-bg text-status-success'],
        ];
    @endphp

    <!-- Top Navbar -->
    <header class="sticky top-0 z-40 border-b border-border-default bg-surface-card">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-3 px-4 lg:h-20 lg:gap-6 lg:px-6">
            <a href="{{ route('public.home') }}" class="inline-flex min-h-[44px] items-center gap-2.5 rounded-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary lg:gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-md border border-border-default bg-brand-tint lg:h-11 lg:w-11" aria-hidden="true">
                    <img src="/assets/images/logo-ra-daarussalam.png" alt="" class="h-8 w-8 object-contain lg:h-9 lg:w-9">
                </span>
                <span class="flex flex-col">
                    <span class="text-lg font-semibold leading-tight text-brand-primary">RA Daarussalam</span>
                    <span class="text-xs font-semibold text-text-muted">Yayasan Al-Huda &middot; Bojonggede</span>
                </span>
            </a>

            <a href="{{ route('public.home') }}" class="inline-flex min-h-[44px] items-center gap-1.5 rounded-md px-3 py-2 text-sm font-medium text-brand-primary transition-colors hover:bg-brand-tint focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary lg:gap-2 lg:px-4">
                <svg width="18" height="18" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M10.5 4 5.5 9l5 5M5.75 9H15" />
                </svg>
                <span class="hidden sm:inline">Kembali ke Beranda</span>
                <span class="sm:hidden">Beranda</span>
            </a>
        </div>
    </header>

    <main class="flex-1 px-4 py-6 lg:px-6 lg:py-16">
        <div class="mx-auto flex max-w-3xl flex-col gap-6 lg:gap-8">

            <header class="flex flex-col gap-2 lg:gap-3">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-accent-rose bg-brand-tint px-3 py-1.5 font-semibold text-brand-primary lg:px-3.5">
                        <svg width="16" height="16" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M9 2 3.5 4v4.5c0 3.2 2.3 6 5.5 7 3.2-1 5.5-3.8 5.5-7V4L9 2Z" />
                            <path d="M6.5 9.2 8.3 11l3.2-3.6" />
                        </svg>
                        <span class="text-xs font-semibold">Verifikasi 2 Faktor &middot; Perlindungan Data UU PDP</span>
                    </span>
                </div>
                <h1 class="text-balance text-[32px] font-bold leading-[1.19] tracking-tight text-text-primary lg:text-5xl lg:leading-[1.125]">Hasil Cek Status Pendaftaran</h1>
                <p class="max-w-prose text-pretty text-sm leading-relaxed text-text-muted lg:text-[17px]">
                    Berikut status pendaftaran, kelengkapan berkas fisik, dan rincian pembayaran yang telah disamarkan sesuai UU No. 27 Tahun 2022.
                </p>
            </header>

            @if (session('error'))
                <div class="rounded-lg border border-[#F5C2C0] bg-[#FEECEB] p-4 text-sm text-status-error">{{ session('error') }}</div>
            @endif

            @if (isset($data) && $data['success'])
                @php
                    $d = $data['data'];
                    $status = $statusMap[$d['status_pendaftaran']] ?? ['label' => ucfirst(str_replace('_', ' ', $d['status_pendaftaran'])), 'class' => 'bg-brand-tint text-brand-primary'];
                    $berkas = $berkasMap[$d['status_berkas']] ?? ['label' => ucfirst(str_replace('_', ' ', $d['status_berkas'])), 'class' => 'bg-brand-tint text-brand-primary', 'note' => 'Status berkas fisik dapat ditanyakan di ruang TU.'];
                    $bayarKey = $d['pembayaran']['status'] ?? 'belum_bayar';
                    $bayar = $bayarMap[$bayarKey] ?? ['label' => ucfirst(str_replace('_', ' ', $bayarKey)), 'class' => 'bg-brand-tint text-brand-primary'];
                    $kelas = in_array($d['kelompok_belajar'], ['A', 'B'], true) ? 'Kelompok '.$d['kelompok_belajar'] : $d['kelompok_belajar'];
                @endphp

                <!-- Result Card -->
                <section aria-label="Kartu hasil cek status pendaftaran" class="flex flex-col gap-6 rounded-xl border border-border-default bg-surface-card p-5 shadow-md lg:gap-7 lg:p-8">

                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div class="flex flex-col gap-1.5">
                            <span class="text-xs font-semibold uppercase text-text-muted">Nomor Token Pendaftaran</span>
                            <div class="inline-flex items-center rounded-md border border-accent-rose bg-brand-tint px-4 py-2">
                                <span class="break-all font-mono text-[13px] font-semibold tabular-nums text-brand-primary">{{ $d['no_pendaftaran'] }}</span>
                            </div>
                        </div>

                        <div class="flex flex-col gap-1.5 sm:items-end">
                            <span class="text-xs font-semibold uppercase text-text-muted">Status Pendaftaran</span>
                            <span role="status" class="inline-flex items-center gap-1.5 rounded-full px-3.5 py-1.5 {{ $status['class'] }}">
                                <svg width="16" height="16" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="9" cy="9" r="6.75" />
                                    <path d="M6.2 9.3 8.1 11.2l3.6-4" />
                                </svg>
                                <span class="text-xs font-semibold">{{ $status['label'] }}</span>
                            </span>
                        </div>
                    </div>

                    <dl class="grid grid-cols-2 gap-5 border-y border-border-default py-6 sm:grid-cols-4">
                        <div class="flex flex-col gap-1">
                            <dt class="text-xs font-semibold text-text-muted">Nama Lengkap</dt>
                            <dd class="break-words text-lg font-semibold leading-snug text-text-primary">{{ $d['nama_lengkap'] }}</dd>
                        </div>
                        <div class="flex flex-col gap-1">
                            <dt class="text-xs font-semibold text-text-muted">NIK Anak (Tersamarkan)</dt>
                            <dd class="break-all font-mono text-[13px] font-semibold text-text-primary">{{ $d['nik_anak'] }}</dd>
                        </div>
                        <div class="flex flex-col gap-1">
                            <dt class="text-xs font-semibold text-text-muted">Tahun &amp; Gelombang</dt>
                            <dd class="break-words text-lg font-semibold leading-snug tabular-nums text-text-primary">{{ $d['tahun_ajaran'] ?? '-' }} &middot; {{ $d['gelombang'] ?? '-' }}</dd>
                        </div>
                        <div class="flex flex-col gap-1">
                            <dt class="text-xs font-semibold text-text-muted">Kelompok Belajar</dt>
                            <dd class="text-lg font-semibold leading-snug text-brand-primary">{{ $kelas }}</dd>
                        </div>
                    </dl>

                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:gap-6">
                        <!-- Blok 1: Status Berkas Fisik -->
                        <div class="flex flex-col gap-4 rounded-xl border border-border-default bg-surface-canvas p-5">
                            <div class="flex items-center justify-between gap-2">
                                <h2 class="text-lg font-semibold text-text-primary">Status Berkas Fisik</h2>
                                <span class="inline-flex shrink-0 items-center rounded-full px-3 py-1 text-xs font-semibold {{ $berkas['class'] }}">{{ $berkas['label'] }}</span>
                            </div>

                            <p class="text-pretty text-sm leading-relaxed text-text-muted">{{ $berkas['note'] }}</p>

                            <ul class="flex flex-col gap-2 border-t border-border-default pt-4 text-sm text-text-muted">
                                <li>Fotokopi Akta Kelahiran</li>
                                <li>Fotokopi Kartu Keluarga (KK)</li>
                                <li>Pasfoto close-up 4R (2 lembar)</li>
                            </ul>
                        </div>

                        <!-- Blok 2: Status Pembayaran -->
                        <div class="flex flex-col gap-4 rounded-xl border border-border-default bg-surface-canvas p-5">
                            <div class="flex items-center justify-between gap-2">
                                <h2 class="text-lg font-semibold text-text-primary">Status Pembayaran</h2>
                                <span class="inline-flex shrink-0 items-center rounded-full px-3 py-1 text-xs font-semibold {{ $bayar['class'] }}">{{ $bayar['label'] }}</span>
                            </div>

                            <dl class="flex flex-col gap-2.5 tabular-nums">
                                <div class="flex items-center justify-between gap-2">
                                    <dt class="text-sm text-text-muted">Status Pembayaran</dt>
                                    <dd class="text-sm font-medium text-text-primary">{{ ucfirst(str_replace('_', ' ', $bayarKey)) }}</dd>
                                </div>
                                <div class="flex items-center justify-between gap-2 border-t border-border-default pt-2.5">
                                    <dt class="text-sm font-medium text-text-primary">Nominal Tercatat</dt>
                                    <dd class="text-lg font-semibold text-brand-primary">Rp{{ number_format((int) ($d['pembayaran']['nominal'] ?? 0), 0, ',', '.') }}</dd>
                                </div>
                            </dl>

                            <p class="mt-auto text-sm leading-relaxed text-text-muted">Rincian tagihan dan riwayat pembayaran dapat dilihat pada halaman detail pendaftaran.</p>
                        </div>
                    </div>

                    @if (isset($d['orang_tua']))
                        <div class="rounded-xl border border-border-default bg-surface-canvas p-5">
                            <h2 class="text-lg font-semibold text-text-primary">Informasi Orang Tua <span class="text-sm font-normal text-text-muted">(tersamarkan)</span></h2>
                            <dl class="mt-3 grid grid-cols-1 gap-x-6 gap-y-3 text-sm sm:grid-cols-2">
                                <div class="flex flex-col gap-0.5">
                                    <dt class="text-xs font-semibold text-text-muted">Nama Ayah</dt>
                                    <dd class="break-words font-medium text-text-primary">{{ $d['orang_tua']['nama_ayah'] ?? '-' }}</dd>
                                </div>
                                <div class="flex flex-col gap-0.5">
                                    <dt class="text-xs font-semibold text-text-muted">Nama Ibu</dt>
                                    <dd class="break-words font-medium text-text-primary">{{ $d['orang_tua']['nama_ibu'] ?? '-' }}</dd>
                                </div>
                                <div class="flex flex-col gap-0.5">
                                    <dt class="text-xs font-semibold text-text-muted">No. HP/WA</dt>
                                    <dd class="break-words font-mono text-[13px] font-semibold text-text-primary">{{ $d['orang_tua']['no_hp_wa'] ?? '-' }}</dd>
                                </div>
                                <div class="flex flex-col gap-0.5">
                                    <dt class="text-xs font-semibold text-text-muted">Alamat</dt>
                                    <dd class="break-words font-medium text-text-primary">{{ $d['orang_tua']['alamat'] ?? '-' }}</dd>
                                </div>
                            </dl>
                        </div>
                    @endif

                    <div class="flex flex-col-reverse gap-3 border-t border-border-default pt-6 sm:flex-row sm:flex-wrap sm:items-center sm:justify-between sm:gap-4">
                        <a href="{{ route('public.home') }}#cek-status" class="inline-flex min-h-[44px] items-center justify-center rounded-md border border-accent-rose bg-brand-tint px-5 py-2.5 text-[15px] font-semibold text-brand-primary transition-colors hover:bg-border-default focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary focus-visible:ring-offset-2">
                            Cek Data Lain
                        </a>

                        <a href="{{ route('public.cek-status.token', ['no' => $d['no_pendaftaran']]) }}" class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-md bg-brand-primary px-6 py-2.5 text-[15px] font-semibold text-white transition-colors hover:bg-brand-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary focus-visible:ring-offset-2">
                            <span>Lihat Detail Lengkap</span>
                            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3.75 9h10.5M9.75 4.5 14.25 9l-4.5 4.5" />
                            </svg>
                        </a>
                    </div>
                </section>
            @endif
        </div>
    </main>

    <!-- Footer Ringkas -->
    <footer class="bg-brand-primary px-4 py-6 text-white lg:px-6 lg:py-8">
        <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-3 sm:flex-row">
            <p class="tabular-nums text-sm text-brand-tint">&copy; {{ date('Y') }} RA Daarussalam Bojonggede &middot; Layanan TU WhatsApp: +62 857-1400-6700</p>
            <a href="{{ route('login') }}" class="inline-flex min-h-[44px] items-center gap-1.5 text-sm font-medium text-accent-rose-soft transition-colors hover:text-white">
                <span>Masuk Staf</span>
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M6.5 2.5h-3v11h3M10 5l3 3-3 3M13 8H6.5" />
                </svg>
            </a>
        </div>
    </footer>
</body>
</html>
