<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pendaftaran - {{ $tahun_ajaran->nama_tahun ?? 'RA Daarussalam' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-surface-canvas font-sans text-text-primary antialiased">
    @php
        $inputCls = 'w-full min-h-[44px] rounded-md border border-border-control bg-surface-card px-3.5 py-2.5 text-sm text-text-primary placeholder:text-text-muted tabular-nums focus:border-brand-primary focus:outline-none focus:ring-2 focus:ring-brand-primary/25 [&.error]:border-status-error [&.error]:focus:border-status-error [&.error]:focus:ring-status-error/25';
        $labelCls = 'mb-1.5 block text-sm font-medium text-text-primary';
        $errCls = 'error-message mt-1.5 hidden text-sm text-status-error [&.visible]:block';
        $btnPrimary = 'inline-flex min-h-[44px] items-center justify-center gap-2 rounded-md bg-brand-primary px-6 py-2.5 text-[15px] font-semibold text-white transition-colors hover:bg-brand-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60';
        $btnSecondary = 'inline-flex min-h-[44px] items-center justify-center gap-2 rounded-md border border-accent-rose bg-brand-tint px-6 py-2.5 text-[15px] font-semibold text-brand-primary transition-colors hover:bg-border-default focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary focus-visible:ring-offset-2';
        $stepHead = 'flex flex-col gap-0.5 border-b border-border-default pb-4';
        $steps = ['Data Anak', 'Data Ayah', 'Data Ibu', 'Alamat & Kontak'];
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
                    <span class="text-xs font-semibold text-text-muted">{{ $tahun_ajaran->nama_tahun ?? 'PPDB' }}
                    @if ($gelombang)
                        &middot; {{ $gelombang->nama_gelombang }}
                    @endif</span>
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

            <!-- Tajuk Halaman Editorial -->
            <header class="flex flex-col gap-2 lg:gap-3">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-accent-rose bg-brand-tint px-3 py-1.5 font-semibold tabular-nums text-brand-primary lg:px-3.5">
                        <span class="h-2 w-2 shrink-0 rounded-full bg-brand-primary" aria-hidden="true"></span>
                        <span class="text-xs font-semibold">PPDB TA {{ $tahun_ajaran->nama_tahun ?? '—' }}
                        @if ($gelombang)
                            &middot; {{ $gelombang->nama_gelombang }}
                        @endif</span>
                    </span>
                </div>
                <h1 class="text-balance text-[32px] font-bold leading-[1.19] tracking-tight text-text-primary lg:text-5xl lg:leading-[1.125]">Formulir Pendaftaran Online</h1>
                <p class="max-w-prose text-pretty text-sm leading-relaxed text-text-muted lg:text-[17px]">
                    Isi data calon peserta didik melalui 4 langkah ringkas tanpa perlu membuat akun.
                </p>
            </header>

            <!-- Banner Info Halus -->
            <aside aria-label="Informasi berkas fisik" class="flex items-start gap-3 rounded-xl border border-accent-rose bg-brand-tint p-3.5 lg:gap-3.5 lg:p-5">
                <svg width="22" height="22" viewBox="0 0 22 22" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" class="mt-0.5 shrink-0 text-brand-primary" aria-hidden="true">
                    <circle cx="11" cy="11" r="8.25" />
                    <path d="M11 10v5M11 7.25v.25" />
                </svg>
                <div class="flex flex-col gap-1">
                    <p class="text-sm font-medium text-text-primary">Tanpa Akun Login &amp; Tanpa Unggah Berkas</p>
                    <p class="text-pretty text-sm leading-relaxed text-text-muted">
                        Berkas fisik berupa fotokopi Akta Kelahiran, Kartu Keluarga (KK), dan 2 lembar pasfoto 4R diserahkan langsung secara tatap muka di ruang TU dan boleh menyusul setelah pendaftaran online.
                    </p>
                </div>
            </aside>

            @if (session('error'))
                <div class="rounded-lg border border-[#F5C2C0] bg-[#FEECEB] p-4 text-sm text-status-error">{{ session('error') }}</div>
            @endif

            @if ($errors->any())
                <div role="alert" class="rounded-lg border border-[#F5C2C0] bg-[#FEECEB] p-4 text-sm text-status-error">
                    <ul class="list-disc space-y-1 pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Connected Stepper 4 Tahap -->
            <nav aria-label="Tahapan pendaftaran" class="flex flex-col gap-3">
                <ol class="relative grid grid-cols-4 gap-1.5 sm:gap-2">
                    <li aria-hidden="true" class="pointer-events-none absolute left-[12.5%] right-[12.5%] top-6 h-0.5 bg-border-default"></li>
                    @foreach ($steps as $i => $label)
                        <li class="relative z-10 flex flex-col items-center gap-1.5 text-center sm:gap-2">
                            <span class="step-dot flex h-11 w-11 min-h-[44px] min-w-[44px] items-center justify-center rounded-full bg-border-default text-[15px] font-semibold tabular-nums text-step-inactive-text ring-4 ring-surface-canvas [&.active]:bg-brand-primary [&.active]:text-white [&.completed]:bg-status-success [&.completed]:text-white [&.active+span]:text-brand-primary" data-step="{{ $i + 1 }}" data-label="{{ $label }}">{{ $i + 1 }}</span>
                            <span class="text-xs font-semibold leading-tight text-step-inactive-text">{{ $label }}</span>
                        </li>
                    @endforeach
                </ol>

                <!-- Legenda Indikator Status Tahap -->
                <div class="flex flex-wrap items-center justify-center gap-4 pt-1 lg:gap-5 lg:pt-2">
                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-text-muted">
                        <span class="inline-block h-3.5 w-3.5 rounded-full bg-brand-primary" aria-hidden="true"></span>
                        <span>Aktif</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-text-muted">
                        <span class="inline-flex h-3.5 w-3.5 items-center justify-center rounded-full bg-status-success text-white" aria-hidden="true">
                            <svg width="9" height="9" viewBox="0 0 9 9" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M1.5 4.7 3.5 6.7l4-4.4" /></svg>
                        </span>
                        <span>Tahap Selesai</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-text-muted">
                        <span class="inline-block h-3.5 w-3.5 rounded-full bg-border-default" aria-hidden="true"></span>
                        <span>Belum Diisi</span>
                    </span>
                </div>
            </nav>

            <!-- Kartu Formulir -->
            <form method="POST" action="{{ route('public.daftar.store') }}" id="registrationForm" novalidate class="flex flex-col gap-6 rounded-xl border border-border-default bg-surface-card p-5 shadow-sm lg:p-8">
                @csrf

                <!-- Step 1: Data Anak -->
                <div class="step hidden flex-col gap-5 [&.active]:flex" data-step="1">
                    <div class="{{ $stepHead }} sm:flex-row sm:items-center sm:justify-between sm:gap-4">
                        <div>
                            <h2 class="text-xl font-semibold leading-tight text-text-primary">Tahap 1: Data Calon Peserta Didik</h2>
                            <p class="mt-0.5 text-sm text-text-muted">Lengkapi identitas anak sesuai Akta Kelahiran dan Kartu Keluarga.</p>
                        </div>
                        <span class="shrink-0 text-xs font-semibold tabular-nums text-brand-primary">Langkah 1 dari 4</span>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-5">
                        <div class="sm:col-span-2">
                            <label for="nama_lengkap" class="{{ $labelCls }}">Nama Lengkap <span class="text-status-error" aria-hidden="true">*</span></label>
                            <input type="text" name="nama_lengkap" id="nama_lengkap" required maxlength="255" placeholder="Masukkan nama lengkap sesuai akta" value="{{ old('nama_lengkap') }}" class="{{ $inputCls }}">
                            <div class="{{ $errCls }}" id="err_nama_lengkap"></div>
                        </div>

                        <div>
                            <label for="nama_panggilan" class="{{ $labelCls }}">Nama Panggilan <span class="text-status-error" aria-hidden="true">*</span></label>
                            <input type="text" name="nama_panggilan" id="nama_panggilan" required maxlength="255" placeholder="Contoh: Aisyah" value="{{ old('nama_panggilan') }}" class="{{ $inputCls }}">
                            <div class="{{ $errCls }}" id="err_nama_panggilan"></div>
                        </div>

                        <div>
                            <label for="nik_anak" class="{{ $labelCls }}">NIK Anak <span class="text-status-error" aria-hidden="true">*</span></label>
                            <input type="text" name="nik_anak" id="nik_anak" required maxlength="16" inputmode="numeric" placeholder="16 digit angka" value="{{ old('nik_anak') }}" class="{{ $inputCls }} font-mono">
                            <p class="mt-1.5 text-sm text-text-muted">Nomor Induk Kependudukan 16 digit</p>
                            <div class="{{ $errCls }}" id="err_nik_anak"></div>
                        </div>

                        <div>
                            <label for="no_akta_lahir" class="{{ $labelCls }}">No. Akta Lahir <span class="text-status-error" aria-hidden="true">*</span></label>
                            <input type="text" name="no_akta_lahir" id="no_akta_lahir" required maxlength="50" placeholder="Contoh: 3201-LU-15062022-0012" value="{{ old('no_akta_lahir') }}" class="{{ $inputCls }}">
                            <div class="{{ $errCls }}" id="err_no_akta_lahir"></div>
                        </div>

                        <div>
                            <label for="tempat_lahir" class="{{ $labelCls }}">Tempat Lahir <span class="text-status-error" aria-hidden="true">*</span></label>
                            <input type="text" name="tempat_lahir" id="tempat_lahir" required maxlength="100" placeholder="Kota/Kabupaten lahir" value="{{ old('tempat_lahir') }}" class="{{ $inputCls }}">
                            <div class="{{ $errCls }}" id="err_tempat_lahir"></div>
                        </div>

                        <div class="sm:col-span-2">
                            <label for="tanggal_lahir" class="{{ $labelCls }}">Tanggal Lahir <span class="text-status-error" aria-hidden="true">*</span></label>
                            <input type="date" name="tanggal_lahir" id="tanggal_lahir" required aria-describedby="hint_tanggal_lahir" value="{{ old('tanggal_lahir') }}" class="{{ $inputCls }}">
                            <p id="hint_tanggal_lahir" class="mt-1.5 text-sm text-text-muted">Syarat usia minimal 4 tahun / 48 bulan per 1 Juli {{ substr($tahun_ajaran->nama_tahun ?? date('Y'), 0, 4) }}, tanpa batas usia maksimal.</p>
                            <div class="{{ $errCls }}" id="err_tanggal_lahir"></div>
                        </div>

                        <div>
                            <label for="jenis_kelamin" class="{{ $labelCls }}">Jenis Kelamin <span class="text-status-error" aria-hidden="true">*</span></label>
                            <select name="jenis_kelamin" id="jenis_kelamin" required class="{{ $inputCls }}">
                                <option value="">-- Pilih --</option>
                                <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                            <div class="{{ $errCls }}" id="err_jenis_kelamin"></div>
                        </div>

                        <div>
                            <label for="ukuran_seragam" class="{{ $labelCls }}">Ukuran Seragam <span class="text-status-error" aria-hidden="true">*</span></label>
                            <select name="ukuran_seragam" id="ukuran_seragam" required class="{{ $inputCls }}">
                                <option value="">-- Pilih --</option>
                                @foreach (['S', 'M', 'L', 'XL', 'XXL'] as $ukuran)
                                    <option value="{{ $ukuran }}" {{ old('ukuran_seragam') == $ukuran ? 'selected' : '' }}>{{ $ukuran }}</option>
                                @endforeach
                            </select>
                            <div class="{{ $errCls }}" id="err_ukuran_seragam"></div>
                        </div>

                        <div>
                            <label for="anak_ke" class="{{ $labelCls }}">Anak Ke- <span class="text-status-error" aria-hidden="true">*</span></label>
                            <input type="number" name="anak_ke" id="anak_ke" required min="1" value="{{ old('anak_ke') }}" class="{{ $inputCls }}">
                            <div class="{{ $errCls }}" id="err_anak_ke"></div>
                        </div>

                        <div>
                            <label for="jumlah_saudara" class="{{ $labelCls }}">Jumlah Saudara <span class="text-status-error" aria-hidden="true">*</span></label>
                            <input type="number" name="jumlah_saudara" id="jumlah_saudara" required min="0" aria-describedby="hint_saudara" value="{{ old('jumlah_saudara') }}" class="{{ $inputCls }}">
                            <p id="hint_saudara" class="mt-1.5 text-sm text-text-muted">Boleh diisi 0 jika anak tunggal.</p>
                            <div class="{{ $errCls }}" id="err_jumlah_saudara"></div>
                        </div>

                        <div class="sm:col-span-2">
                            <label for="kelompok_belajar" class="{{ $labelCls }}">Pilihan Kelompok Belajar <span class="text-status-error" aria-hidden="true">*</span></label>
                            <select name="kelompok_belajar" id="kelompok_belajar" required class="{{ $inputCls }}">
                                <option value="">-- Pilih Kelas --</option>
                                @foreach ($available_classes as $key => $label)
                                    <option value="{{ $key }}" {{ old('kelompok_belajar') == (string) $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            <p class="mt-1.5 text-sm text-text-muted">Usia menjadi panduan rekomendasi awal, namun orang tua bebas memilih Kelompok A atau Kelompok B tanpa dikunci oleh sistem.</p>
                            <div class="{{ $errCls }}" id="err_kelompok_belajar"></div>
                        </div>

                        <div class="sm:col-span-2">
                            <label for="alamat_lengkap" class="{{ $labelCls }}">Alamat Lengkap <span class="text-status-error" aria-hidden="true">*</span></label>
                            <textarea name="alamat_lengkap" id="alamat_lengkap" required rows="3" class="{{ $inputCls }}">{{ old('alamat_lengkap') }}</textarea>
                            <div class="{{ $errCls }}" id="err_alamat_lengkap"></div>
                        </div>
                    </div>

                    <div class="flex flex-col-reverse gap-3 border-t border-border-default pt-5 sm:flex-row sm:items-center sm:justify-between sm:gap-4">
                        <a href="{{ route('public.home') }}" class="{{ $btnSecondary }} w-full sm:w-auto">Kembali</a>
                        <button type="button" class="{{ $btnPrimary }} w-full sm:w-auto" onclick="nextStep(1)">
                            <span>Lanjut ke Langkah 2</span>
                            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3.75 9h10.5M9.75 4.5 14.25 9l-4.5 4.5" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Step 2: Data Ayah -->
                <div class="step hidden flex-col gap-5 [&.active]:flex" data-step="2">
                    <div class="{{ $stepHead }} sm:flex-row sm:items-center sm:justify-between sm:gap-4">
                        <div>
                            <h2 class="text-xl font-semibold leading-tight text-text-primary">Tahap 2: Data Ayah Kandung</h2>
                            <p class="mt-0.5 text-sm text-text-muted">Data ayah sesuai Kartu Keluarga dan KTP.</p>
                        </div>
                        <span class="shrink-0 text-xs font-semibold tabular-nums text-brand-primary">Langkah 2 dari 4</span>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-5">
                        <div>
                            <label for="nik_ayah" class="{{ $labelCls }}">NIK Ayah <span class="text-status-error" aria-hidden="true">*</span></label>
                            <input type="text" name="nik_ayah" id="nik_ayah" required maxlength="16" inputmode="numeric" placeholder="16 digit angka" value="{{ old('nik_ayah') }}" class="{{ $inputCls }} font-mono">
                            <p class="mt-1.5 text-sm text-text-muted">Nomor Induk Kependudukan 16 digit</p>
                            <div class="{{ $errCls }}" id="err_nik_ayah"></div>
                        </div>

                        <div>
                            <label for="nama_ayah" class="{{ $labelCls }}">Nama Ayah <span class="text-status-error" aria-hidden="true">*</span></label>
                            <input type="text" name="nama_ayah" id="nama_ayah" required maxlength="255" value="{{ old('nama_ayah') }}" class="{{ $inputCls }}">
                            <div class="{{ $errCls }}" id="err_nama_ayah"></div>
                        </div>

                        <div>
                            <label for="pekerjaan_ayah" class="{{ $labelCls }}">Pekerjaan Ayah <span class="text-status-error" aria-hidden="true">*</span></label>
                            <input type="text" name="pekerjaan_ayah" id="pekerjaan_ayah" required maxlength="100" value="{{ old('pekerjaan_ayah') }}" class="{{ $inputCls }}">
                            <div class="{{ $errCls }}" id="err_pekerjaan_ayah"></div>
                        </div>

                        <div>
                            <label for="penghasilan_ayah" class="{{ $labelCls }}">Penghasilan Ayah <span class="text-status-error" aria-hidden="true">*</span></label>
                            <select name="penghasilan_ayah" id="penghasilan_ayah" required class="{{ $inputCls }}">
                                <option value="">-- Pilih --</option>
                                <option value="<1jt" {{ old('penghasilan_ayah') == '<1jt' ? 'selected' : '' }}>&lt; 1 Juta</option>
                                <option value="1-2jt" {{ old('penghasilan_ayah') == '1-2jt' ? 'selected' : '' }}>1 - 2 Juta</option>
                                <option value="2-3jt" {{ old('penghasilan_ayah') == '2-3jt' ? 'selected' : '' }}>2 - 3 Juta</option>
                                <option value="3-5jt" {{ old('penghasilan_ayah') == '3-5jt' ? 'selected' : '' }}>3 - 5 Juta</option>
                                <option value=">5jt" {{ old('penghasilan_ayah') == '>5jt' ? 'selected' : '' }}>&gt; 5 Juta</option>
                            </select>
                            <div class="{{ $errCls }}" id="err_penghasilan_ayah"></div>
                        </div>
                    </div>

                    <div class="flex flex-col-reverse gap-3 border-t border-border-default pt-5 sm:flex-row sm:items-center sm:justify-between sm:gap-4">
                        <button type="button" class="{{ $btnSecondary }} w-full sm:w-auto" onclick="prevStep(2)">
                            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M14.25 9H3.75M8.25 4.5 3.75 9l4.5 4.5" />
                            </svg>
                            <span>Kembali</span>
                        </button>
                        <button type="button" class="{{ $btnPrimary }} w-full sm:w-auto" onclick="nextStep(2)">
                            <span>Lanjut ke Langkah 3</span>
                            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3.75 9h10.5M9.75 4.5 14.25 9l-4.5 4.5" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Step 3: Data Ibu -->
                <div class="step hidden flex-col gap-5 [&.active]:flex" data-step="3">
                    <div class="{{ $stepHead }} sm:flex-row sm:items-center sm:justify-between sm:gap-4">
                        <div>
                            <h2 class="text-xl font-semibold leading-tight text-text-primary">Tahap 3: Data Ibu Kandung</h2>
                            <p class="mt-0.5 text-sm text-text-muted">Data ibu sesuai Kartu Keluarga dan KTP.</p>
                        </div>
                        <span class="shrink-0 text-xs font-semibold tabular-nums text-brand-primary">Langkah 3 dari 4</span>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-5">
                        <div>
                            <label for="nik_ibu" class="{{ $labelCls }}">NIK Ibu <span class="text-status-error" aria-hidden="true">*</span></label>
                            <input type="text" name="nik_ibu" id="nik_ibu" required maxlength="16" inputmode="numeric" placeholder="16 digit angka" value="{{ old('nik_ibu') }}" class="{{ $inputCls }} font-mono">
                            <p class="mt-1.5 text-sm text-text-muted">Nomor Induk Kependudukan 16 digit</p>
                            <div class="{{ $errCls }}" id="err_nik_ibu"></div>
                        </div>

                        <div>
                            <label for="nama_ibu" class="{{ $labelCls }}">Nama Ibu <span class="text-status-error" aria-hidden="true">*</span></label>
                            <input type="text" name="nama_ibu" id="nama_ibu" required maxlength="255" value="{{ old('nama_ibu') }}" class="{{ $inputCls }}">
                            <div class="{{ $errCls }}" id="err_nama_ibu"></div>
                        </div>

                        <div>
                            <label for="pekerjaan_ibu" class="{{ $labelCls }}">Pekerjaan Ibu <span class="text-status-error" aria-hidden="true">*</span></label>
                            <input type="text" name="pekerjaan_ibu" id="pekerjaan_ibu" required maxlength="100" value="{{ old('pekerjaan_ibu') }}" class="{{ $inputCls }}">
                            <div class="{{ $errCls }}" id="err_pekerjaan_ibu"></div>
                        </div>

                        <div>
                            <label for="penghasilan_ibu" class="{{ $labelCls }}">Penghasilan Ibu <span class="text-status-error" aria-hidden="true">*</span></label>
                            <select name="penghasilan_ibu" id="penghasilan_ibu" required class="{{ $inputCls }}">
                                <option value="">-- Pilih --</option>
                                <option value="<1jt" {{ old('penghasilan_ibu') == '<1jt' ? 'selected' : '' }}>&lt; 1 Juta</option>
                                <option value="1-2jt" {{ old('penghasilan_ibu') == '1-2jt' ? 'selected' : '' }}>1 - 2 Juta</option>
                                <option value="2-3jt" {{ old('penghasilan_ibu') == '2-3jt' ? 'selected' : '' }}>2 - 3 Juta</option>
                                <option value="3-5jt" {{ old('penghasilan_ibu') == '3-5jt' ? 'selected' : '' }}>3 - 5 Juta</option>
                                <option value=">5jt" {{ old('penghasilan_ibu') == '>5jt' ? 'selected' : '' }}>&gt; 5 Juta</option>
                            </select>
                            <div class="{{ $errCls }}" id="err_penghasilan_ibu"></div>
                        </div>
                    </div>

                    <div class="flex flex-col-reverse gap-3 border-t border-border-default pt-5 sm:flex-row sm:items-center sm:justify-between sm:gap-4">
                        <button type="button" class="{{ $btnSecondary }} w-full sm:w-auto" onclick="prevStep(3)">
                            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M14.25 9H3.75M8.25 4.5 3.75 9l4.5 4.5" />
                            </svg>
                            <span>Kembali</span>
                        </button>
                        <button type="button" class="{{ $btnPrimary }} w-full sm:w-auto" onclick="nextStep(3)">
                            <span>Lanjut ke Langkah 4</span>
                            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3.75 9h10.5M9.75 4.5 14.25 9l-4.5 4.5" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Step 4: Alamat & Kontak -->
                <div class="step hidden flex-col gap-5 [&.active]:flex" data-step="4">
                    <div class="{{ $stepHead }} sm:flex-row sm:items-center sm:justify-between sm:gap-4">
                        <div>
                            <h2 class="text-xl font-semibold leading-tight text-text-primary">Tahap 4: Kontak &amp; Persetujuan</h2>
                            <p class="mt-0.5 text-sm text-text-muted">Kontak orang tua untuk informasi verifikasi dan persetujuan penggunaan data.</p>
                        </div>
                        <span class="shrink-0 text-xs font-semibold tabular-nums text-brand-primary">Langkah 4 dari 4</span>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-5">
                        <div>
                            <label for="no_kk" class="{{ $labelCls }}">No. KK (Kartu Keluarga) <span class="text-status-error" aria-hidden="true">*</span></label>
                            <input type="text" name="no_kk" id="no_kk" required maxlength="16" inputmode="numeric" placeholder="16 digit angka" value="{{ old('no_kk') }}" class="{{ $inputCls }} font-mono">
                            <p class="mt-1.5 text-sm text-text-muted">Nomor Kartu Keluarga 16 digit</p>
                            <div class="{{ $errCls }}" id="err_no_kk"></div>
                        </div>

                        <div>
                            <label for="no_hp_wa" class="{{ $labelCls }}">No. HP / WhatsApp <span class="text-status-error" aria-hidden="true">*</span></label>
                            <input type="tel" name="no_hp_wa" id="no_hp_wa" required maxlength="13" placeholder="08xxxxxxxxxx" aria-describedby="hint_no_hp_wa" value="{{ old('no_hp_wa') }}" class="{{ $inputCls }}">
                            <p id="hint_no_hp_wa" class="mt-1.5 text-sm text-text-muted">Format 08xxxxxxxxxx; format +62, 62, spasi, atau tanda hubung dinormalisasi otomatis.</p>
                            <div class="{{ $errCls }}" id="err_no_hp_wa"></div>
                        </div>

                        <div class="sm:col-span-2">
                            <label for="persetujuan_data" class="flex cursor-pointer items-start gap-3 rounded-xl border border-border-default bg-surface-canvas p-4 transition-colors focus-within:ring-2 focus-within:ring-brand-primary hover:border-brand-primary">
                                <input type="checkbox" name="persetujuan_data" id="persetujuan_data" value="1" required {{ old('persetujuan_data') ? 'checked' : '' }} class="mt-0.5 h-5 w-5 shrink-0 rounded-sm border-border-control text-brand-primary focus:ring-brand-primary">
                                <span class="flex flex-col gap-1">
                                    <span class="text-sm font-medium text-text-primary">Saya menyetujui penggunaan data untuk proses PPDB <span class="text-status-error" aria-hidden="true">*</span></span>
                                    <span class="text-pretty text-sm leading-relaxed text-text-muted">Data calon peserta didik dan orang tua diproses sesuai UU No. 27 Tahun 2022 tentang Pelindungan Data Pribadi dan hanya digunakan untuk keperluan penerimaan murid baru.</span>
                                </span>
                            </label>
                            <div class="{{ $errCls }}" id="err_persetujuan_data"></div>
                        </div>
                    </div>

                    <div class="flex flex-col-reverse gap-3 border-t border-border-default pt-5 sm:flex-row sm:items-center sm:justify-between sm:gap-4">
                        <button type="button" class="{{ $btnSecondary }} w-full sm:w-auto" onclick="prevStep(4)">
                            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M14.25 9H3.75M8.25 4.5 3.75 9l4.5 4.5" />
                            </svg>
                            <span>Kembali</span>
                        </button>
                        <button type="submit" class="{{ $btnPrimary }} w-full sm:w-auto">
                            <span>Kirim Pendaftaran</span>
                            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3.75 9h10.5M9.75 4.5 14.25 9l-4.5 4.5" />
                            </svg>
                        </button>
                    </div>
                </div>
            </form>

            <p class="text-center text-sm">
                <a href="/" class="inline-flex min-h-[44px] items-center font-medium text-brand-primary underline-offset-4 hover:underline">&larr; Kembali ke Beranda</a>
            </p>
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

    <script>
        // Step navigation
        function showStep(step) {
            document.querySelectorAll('.step').forEach(el => el.classList.remove('active'));
            document.querySelectorAll('.step-dot').forEach(el => el.classList.remove('active', 'completed'));

            const targetStep = document.querySelector(`.step[data-step="${step}"]`);
            if (targetStep) targetStep.classList.add('active');

            for (let i = 1; i <= 4; i++) {
                const dot = document.querySelector(`.step-dot[data-step="${i}"]`);
                if (dot) {
                    if (i < step) dot.classList.add('completed');
                    else if (i === step) dot.classList.add('active');
                }
            }
        }

        function validateStep(step) {
            const stepEl = document.querySelector(`.step[data-step="${step}"]`);
            if (!stepEl) return true;

            const inputs = stepEl.querySelectorAll('input[required], select[required], textarea[required]');
            let valid = true;
            let firstInvalid = null;

            inputs.forEach(input => {
                const errorEl = document.getElementById('err_' + input.name);
                const isCheckbox = input.type === 'checkbox';
                const empty = isCheckbox ? !input.checked : !input.value.trim();

                if (empty) {
                    input.classList.add('error');
                    if (errorEl) {
                        errorEl.textContent = isCheckbox ? 'Persetujuan penggunaan data wajib dicentang.' : 'Field ini wajib diisi';
                        errorEl.classList.add('visible');
                    }
                    valid = false;
                    if (!firstInvalid) firstInvalid = input;
                } else {
                    input.classList.remove('error');
                    if (errorEl) errorEl.classList.remove('visible');
                }
            });

            if (firstInvalid) firstInvalid.focus({ preventScroll: true });

            return valid;
        }

        function nextStep(currentStep) {
            if (validateStep(currentStep)) {
                showStep(currentStep + 1);
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        }

        function prevStep(currentStep) {
            showStep(currentStep - 1);
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        // Form submission
        document.getElementById('registrationForm').addEventListener('submit', function(e) {
            let allValid = true;
            let firstInvalidStep = null;

            for (let i = 1; i <= 4; i++) {
                if (!validateStep(i)) {
                    allValid = false;
                    if (!firstInvalidStep) firstInvalidStep = i;
                }
            }

            if (!allValid) {
                e.preventDefault();
                showStep(firstInvalidStep);
            }
        });

        // Real-time validation feedback
        document.querySelectorAll('input[required], select[required], textarea[required]').forEach(input => {
            const clear = function () {
                const errorEl = document.getElementById('err_' + input.name);
                const filled = input.type === 'checkbox' ? input.checked : input.value.trim();
                if (filled) {
                    input.classList.remove('error');
                    if (errorEl) errorEl.classList.remove('visible');
                }
            };
            input.addEventListener('input', clear);
            input.addEventListener('change', clear);
        });

        showStep(1);
    </script>
</body>
</html>
