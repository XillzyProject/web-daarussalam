<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pendaftaran {{ $no_pendaftaran }} - RA Daarussalam</title>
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
            'lengkap' => ['label' => 'Lengkap', 'class' => 'bg-status-success-bg text-status-success'],
            'kurang_berkas' => ['label' => 'Kurang Berkas', 'class' => 'bg-status-warning-bg text-status-warning'],
            'belum_dicek' => ['label' => 'Belum Dicek', 'class' => 'bg-brand-tint text-brand-primary'],
            'belum_diserahkan' => ['label' => 'Belum Diserahkan', 'class' => 'bg-brand-tint text-brand-primary'],
        ];
        $bayarMap = [
            'belum_bayar' => ['label' => 'Belum Bayar', 'class' => 'bg-status-warning-bg text-status-warning'],
            'cicilan' => ['label' => 'Cicilan', 'class' => 'bg-brand-tint text-brand-primary'],
            'lunas' => ['label' => 'Lunas', 'class' => 'bg-status-success-bg text-status-success'],
        ];
        $status = $statusMap[$status_pendaftaran] ?? ['label' => ucfirst(str_replace('_', ' ', $status_pendaftaran)), 'class' => 'bg-brand-tint text-brand-primary'];
        $berkas = $berkasMap[$status_berkas] ?? ['label' => ucfirst(str_replace('_', ' ', $status_berkas)), 'class' => 'bg-brand-tint text-brand-primary'];
        $bayarKey = $pembayaran['status'] ?? 'belum_bayar';
        $bayar = $bayarMap[$bayarKey] ?? ['label' => ucfirst(str_replace('_', ' ', $bayarKey)), 'class' => 'bg-brand-tint text-brand-primary'];
        $kelas = in_array($kelompok_belajar, ['A', 'B'], true) ? 'Kelompok '.$kelompok_belajar : $kelompok_belajar;
        $rows = [
            'Nama Panggilan' => $nama_panggilan,
            'No. Akta Lahir' => $no_akta_lahir,
            'Tempat Lahir' => $tempat_lahir,
            'Tanggal Lahir' => $tanggal_lahir,
            'Jenis Kelamin' => $jenis_kelamin,
            'Anak Ke' => $anak_ke,
            'Jumlah Saudara' => $jumlah_saudara,
            'Ukuran Seragam' => $ukuran_seragam,
            'Alamat' => $alamat_lengkap,
            'Jalur Daftar' => ucfirst($jalur_daftar),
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
                        <span class="text-xs font-semibold">Detail Pendaftaran &middot; Data Tersamarkan UU PDP</span>
                    </span>
                </div>
                <h1 class="text-balance text-[32px] font-bold leading-[1.19] tracking-tight text-text-primary lg:text-5xl lg:leading-[1.125]">Detail Pendaftaran</h1>
                <p class="max-w-prose text-pretty text-sm leading-relaxed text-text-muted lg:text-[17px]">
                    Data lengkap pendaftar dan pembayaran. NIK, nomor KK, nomor HP/WA, dan alamat ditampilkan tersamarkan sesuai UU No. 27 Tahun 2022.
                </p>
            </header>

            @if (session('error'))
                <div class="rounded-lg border border-[#F5C2C0] bg-[#FEECEB] p-4 text-sm text-status-error">{{ session('error') }}</div>
            @endif

            <section aria-label="Kartu detail pendaftaran" class="flex flex-col gap-6 rounded-xl border border-border-default bg-surface-card p-5 shadow-md lg:gap-7 lg:p-8">

                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="flex flex-col gap-1.5">
                        <span class="text-xs font-semibold uppercase text-text-muted">Nomor Token Pendaftaran</span>
                        <div class="inline-flex items-center rounded-md border border-accent-rose bg-brand-tint px-4 py-2">
                            <span class="break-all font-mono text-[13px] font-semibold tabular-nums text-brand-primary">{{ $no_pendaftaran }}</span>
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
                        <dd class="break-words text-lg font-semibold leading-snug text-text-primary">{{ $nama_lengkap }}</dd>
                    </div>
                    <div class="flex flex-col gap-1">
                        <dt class="text-xs font-semibold text-text-muted">NIK Anak (Tersamarkan)</dt>
                        <dd class="break-all font-mono text-[13px] font-semibold text-text-primary">{{ $nik_anak }}</dd>
                    </div>
                    <div class="flex flex-col gap-1">
                        <dt class="text-xs font-semibold text-text-muted">Tahun &amp; Gelombang</dt>
                        <dd class="break-words text-lg font-semibold leading-snug tabular-nums text-text-primary">{{ $tahun_ajaran ?? '-' }} &middot; {{ $gelombang ?? '-' }}</dd>
                    </div>
                    <div class="flex flex-col gap-1">
                        <dt class="text-xs font-semibold text-text-muted">Kelompok Belajar</dt>
                        <dd class="text-lg font-semibold leading-snug text-brand-primary">{{ $kelas }}</dd>
                    </div>
                </dl>

                <div class="flex flex-col gap-3">
                    <h2 class="text-lg font-semibold text-text-primary">Data Calon Peserta Didik</h2>
                    <dl class="divide-y divide-border-default text-sm">
                        @foreach ($rows as $label => $value)
                            <div class="flex justify-between gap-4 py-2.5">
                                <dt class="shrink-0 text-text-muted">{{ $label }}</dt>
                                <dd class="min-w-0 break-words text-right font-medium text-text-primary">{{ $value }}</dd>
                            </div>
                        @endforeach
                        <div class="flex justify-between gap-4 py-2.5">
                            <dt class="shrink-0 text-text-muted">Status Berkas</dt>
                            <dd class="min-w-0 text-right">
                                <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold {{ $berkas['class'] }}">{{ $berkas['label'] }}</span>
                            </dd>
                        </div>
                    </dl>
                </div>

                <div class="rounded-xl border border-border-default bg-surface-canvas p-5">
                    <h2 class="text-lg font-semibold text-text-primary">Data Orang Tua <span class="text-sm font-normal text-text-muted">(tersamarkan)</span></h2>
                    <dl class="mt-3 grid grid-cols-1 gap-x-6 gap-y-3 text-sm sm:grid-cols-2">
                        @foreach ([
                            'No. KK' => ['value' => $orang_tua['no_kk'], 'mono' => true],
                            'Nama Ayah' => ['value' => $orang_tua['nama_ayah'], 'mono' => false],
                            'NIK Ayah' => ['value' => $orang_tua['nik_ayah'], 'mono' => true],
                            'Pekerjaan Ayah' => ['value' => $orang_tua['pekerjaan_ayah'], 'mono' => false],
                            'Penghasilan Ayah' => ['value' => $orang_tua['penghasilan_ayah'], 'mono' => false],
                            'Nama Ibu' => ['value' => $orang_tua['nama_ibu'], 'mono' => false],
                            'NIK Ibu' => ['value' => $orang_tua['nik_ibu'], 'mono' => true],
                            'Pekerjaan Ibu' => ['value' => $orang_tua['pekerjaan_ibu'], 'mono' => false],
                            'Penghasilan Ibu' => ['value' => $orang_tua['penghasilan_ibu'], 'mono' => false],
                            'No. HP/WA' => ['value' => $orang_tua['no_hp_wa'], 'mono' => true],
                            'Alamat Orang Tua' => ['value' => $orang_tua['alamat_ortu'], 'mono' => false],
                        ] as $label => $item)
                            <div class="flex flex-col gap-0.5">
                                <dt class="text-xs font-semibold text-text-muted">{{ $label }}</dt>
                                <dd class="break-words font-medium text-text-primary {{ $item['mono'] ? 'font-mono text-[13px] font-semibold' : '' }}">{{ $item['value'] ?? '-' }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>

                <div class="rounded-xl border border-border-default bg-surface-canvas p-5">
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="text-lg font-semibold text-text-primary">Pembayaran</h2>
                        <span class="inline-flex shrink-0 items-center rounded-full px-3 py-1 text-xs font-semibold {{ $bayar['class'] }}">{{ $bayar['label'] }}</span>
                    </div>
                    <dl class="mt-3 flex flex-col gap-2.5 text-sm tabular-nums">
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-text-muted">Status</dt>
                            <dd class="font-medium text-text-primary">{{ ucfirst(str_replace('_', ' ', $bayarKey)) }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-text-muted">Nominal</dt>
                            <dd class="font-medium text-text-primary">Rp{{ number_format((int) ($pembayaran['nominal'] ?? 0), 0, ',', '.') }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-text-muted">Tanggal Bayar</dt>
                            <dd class="font-medium text-text-primary">{{ $pembayaran['tanggal_bayar'] ?? '-' }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-border-default pt-6 sm:flex-row sm:flex-wrap sm:items-center sm:justify-between sm:gap-4">
                    <a href="{{ route('public.home') }}#cek-status" class="inline-flex min-h-[44px] items-center justify-center rounded-md border border-accent-rose bg-brand-tint px-5 py-2.5 text-[15px] font-semibold text-brand-primary transition-colors hover:bg-border-default focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary focus-visible:ring-offset-2">
                        Cek Status Pendaftaran Lain
                    </a>

                    <a href="{{ route('public.home') }}" class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-md bg-brand-primary px-6 py-2.5 text-[15px] font-semibold text-white transition-colors hover:bg-brand-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary focus-visible:ring-offset-2">
                        <span>Kembali ke Beranda</span>
                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3.75 9h10.5M9.75 4.5 14.25 9l-4.5 4.5" />
                        </svg>
                    </a>
                </div>
            </section>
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
