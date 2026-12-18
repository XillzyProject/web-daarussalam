<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pendaftaran - {{ $tahun_ajaran->nama_tahun ?? 'RA Daarussalam' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @php
        $labelCls = 'block text-sm font-medium';
        $inputCls = 'mt-1.5 block min-h-[44px] w-full rounded-md border border-border-control bg-white px-3 py-2 text-base focus:border-brand-primary focus:outline-none focus:ring-2 focus:ring-brand-primary [&.error]:border-status-error';
        $errCls = 'error-message mt-1 hidden text-xs text-status-error [&.visible]:block';
        $btnPrimary = 'inline-flex min-h-[44px] items-center justify-center gap-2 rounded-md bg-brand-primary px-6 py-2 font-semibold text-white hover:bg-brand-hover disabled:cursor-not-allowed disabled:opacity-60';
        $btnSecondary = 'inline-flex min-h-[44px] items-center justify-center gap-2 rounded-md border border-accent-rose bg-brand-tint px-4 py-2 font-semibold text-brand-primary hover:bg-[#E8DDE2]';
        $stepTitle = 'border-b border-border-default pb-3 text-lg font-semibold text-brand-primary';
    @endphp

    <div class="mx-auto max-w-3xl px-4 py-6 sm:py-10">
        <header class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('public.home') }}" class="flex min-h-[44px] items-center gap-3">
                <img src="/assets/images/logo-ra-daarussalam.png" alt="Logo RA Daarussalam" class="h-9 w-9 rounded-md bg-white object-contain p-1 ring-1 ring-border-default">
                <span class="font-semibold text-brand-primary">RA Daarussalam</span>
            </a>
            <a href="{{ route('public.home') }}" class="inline-flex min-h-[44px] items-center text-sm font-medium text-text-muted hover:text-brand-primary">&larr; Beranda</a>
        </header>

        <div class="overflow-hidden rounded-xl border border-border-default bg-surface-card shadow-sm">
            <div class="border-b border-border-default bg-brand-tint px-6 py-5">
                <h1 class="text-xl font-bold tracking-tight text-brand-primary sm:text-2xl">Formulir Pendaftaran Online</h1>
                <p class="mt-1 text-sm text-text-muted">{{ $tahun_ajaran->nama_tahun ?? 'RA Daarussalam' }} &middot; {{ $gelombang->nama_gelombang ?? 'Gelombang PPDB' }}</p>
            </div>

            <div class="p-6 sm:p-8">
                @if (session('error'))
                    <div class="mb-5 rounded-lg border border-[#F5C2C0] bg-[#FEECEB] p-4 text-sm text-status-error">{{ session('error') }}</div>
                @endif

                @if ($errors->any())
                    <div role="alert" class="mb-5 rounded-lg border border-[#F5C2C0] bg-[#FEECEB] p-4 text-sm text-status-error">
                        <ul class="list-disc space-y-1 pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Step Indicator -->
                <ol class="mb-8 flex items-start gap-1 sm:gap-2">
                    @foreach (['Data Anak', 'Data Ayah', 'Data Ibu', 'Alamat & Berkas'] as $i => $label)
                        <li class="flex flex-1 items-start gap-1 sm:gap-2">
                            <div class="flex min-w-0 flex-1 flex-col items-center gap-2 text-center">
                                <div class="step-dot flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#E8DDE2] text-sm font-bold text-[#4A4449] [&.active]:bg-brand-primary [&.active]:text-white [&.completed]:bg-status-success [&.completed]:text-white [&.active+span]:font-semibold [&.active+span]:text-brand-primary" data-step="{{ $i + 1 }}" data-label="{{ $label }}">{{ $i + 1 }}</div>
                                <span class="text-[11px] leading-tight text-text-muted sm:text-xs">{{ $label }}</span>
                            </div>
                            @unless ($loop->last)
                                <span aria-hidden="true" class="mt-4 h-px flex-1 bg-border-default"></span>
                            @endunless
                        </li>
                    @endforeach
                </ol>

                <form method="POST" action="{{ route('public.daftar.store') }}" id="registrationForm">
                    @csrf

                    <!-- Step 1: Data Anak -->
                    <div class="step active space-y-5 [&.active]:block" data-step="1">
                        <h3 class="{{ $stepTitle }}">Langkah 1 dari 4: Data Calon Peserta Didik</h3>

                        <div>
                            <label for="kelompok_belajar" class="{{ $labelCls }}">Kelas <span class="text-status-error" aria-hidden="true">*</span></label>
                            <select name="kelompok_belajar" id="kelompok_belajar" required class="{{ $inputCls }}">
                                <option value="">-- Pilih Kelas --</option>
                                @foreach ($available_classes as $key => $label)
                                    <option value="{{ $key }}">{{ $label }}</option>
                                @endforeach
                            </select>
                            <div class="{{ $errCls }}" id="err_kelompok_belajar"></div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="nama_lengkap" class="{{ $labelCls }}">Nama Lengkap <span class="text-status-error" aria-hidden="true">*</span></label>
                                <input type="text" name="nama_lengkap" id="nama_lengkap" required maxlength="255" value="{{ old('nama_lengkap') }}" class="{{ $inputCls }}">
                                <div class="{{ $errCls }}" id="err_nama_lengkap"></div>
                            </div>
                            <div>
                                <label for="nama_panggilan" class="{{ $labelCls }}">Nama Panggilan <span class="text-status-error" aria-hidden="true">*</span></label>
                                <input type="text" name="nama_panggilan" id="nama_panggilan" required maxlength="255" value="{{ old('nama_panggilan') }}" class="{{ $inputCls }}">
                                <div class="{{ $errCls }}" id="err_nama_panggilan"></div>
                            </div>
                        </div>

                        <div>
                            <label for="nik_anak" class="{{ $labelCls }}">NIK Anak <span class="text-status-error" aria-hidden="true">*</span></label>
                            <input type="text" name="nik_anak" id="nik_anak" required maxlength="16" inputmode="numeric" placeholder="16 digit angka" value="{{ old('nik_anak') }}" class="{{ $inputCls }} font-mono">
                            <p class="mt-1 text-xs text-text-muted">Nomor Induk Kependudukan 16 digit</p>
                            <div class="{{ $errCls }}" id="err_nik_anak"></div>
                        </div>

                        <div>
                            <label for="no_akta_lahir" class="{{ $labelCls }}">No. Akta Lahir <span class="text-status-error" aria-hidden="true">*</span></label>
                            <input type="text" name="no_akta_lahir" id="no_akta_lahir" required maxlength="50" value="{{ old('no_akta_lahir') }}" class="{{ $inputCls }}">
                            <div class="{{ $errCls }}" id="err_no_akta_lahir"></div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="tempat_lahir" class="{{ $labelCls }}">Tempat Lahir <span class="text-status-error" aria-hidden="true">*</span></label>
                                <input type="text" name="tempat_lahir" id="tempat_lahir" required maxlength="100" value="{{ old('tempat_lahir') }}" class="{{ $inputCls }}">
                                <div class="{{ $errCls }}" id="err_tempat_lahir"></div>
                            </div>
                            <div>
                                <label for="tanggal_lahir" class="{{ $labelCls }}">Tanggal Lahir <span class="text-status-error" aria-hidden="true">*</span></label>
                                <input type="date" name="tanggal_lahir" id="tanggal_lahir" required value="{{ old('tanggal_lahir') }}" class="{{ $inputCls }}">
                                <p class="mt-1 text-xs text-text-muted">Minimal usia 4 tahun per 1 Juli {{ substr($tahun_ajaran->nama_tahun, 0, 4) }}</p>
                                <div class="{{ $errCls }}" id="err_tanggal_lahir"></div>
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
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
                                    <option value="S" {{ old('ukuran_seragam') == 'S' ? 'selected' : '' }}>S</option>
                                    <option value="M" {{ old('ukuran_seragam') == 'M' ? 'selected' : '' }}>M</option>
                                    <option value="L" {{ old('ukuran_seragam') == 'L' ? 'selected' : '' }}>L</option>
                                    <option value="XL" {{ old('ukuran_seragam') == 'XL' ? 'selected' : '' }}>XL</option>
                                    <option value="XXL" {{ old('ukuran_seragam') == 'XXL' ? 'selected' : '' }}>XXL</option>
                                </select>
                                <div class="{{ $errCls }}" id="err_ukuran_seragam"></div>
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="anak_ke" class="{{ $labelCls }}">Anak Ke- <span class="text-status-error" aria-hidden="true">*</span></label>
                                <input type="number" name="anak_ke" id="anak_ke" required min="1" value="{{ old('anak_ke') }}" class="{{ $inputCls }}">
                                <div class="{{ $errCls }}" id="err_anak_ke"></div>
                            </div>
                            <div>
                                <label for="jumlah_saudara" class="{{ $labelCls }}">Jumlah Saudara <span class="text-status-error" aria-hidden="true">*</span></label>
                                <input type="number" name="jumlah_saudara" id="jumlah_saudara" required min="1" value="{{ old('jumlah_saudara') }}" class="{{ $inputCls }}">
                                <div class="{{ $errCls }}" id="err_jumlah_saudara"></div>
                            </div>
                        </div>

                        <div>
                            <label for="alamat_lengkap" class="{{ $labelCls }}">Alamat Lengkap <span class="text-status-error" aria-hidden="true">*</span></label>
                            <textarea name="alamat_lengkap" id="alamat_lengkap" required rows="3" class="{{ $inputCls }}">{{ old('alamat_lengkap') }}</textarea>
                            <div class="{{ $errCls }}" id="err_alamat_lengkap"></div>
                        </div>

                        <div class="flex justify-end gap-3 pt-2">
                            <button type="button" class="{{ $btnPrimary }}" onclick="nextStep(1)">Lanjut <span class="arrow" aria-hidden="true">→</span></button>
                        </div>
                    </div>

                    <!-- Step 2: Data Ayah -->
                    <div class="step hidden space-y-5 [&.active]:block" data-step="2">
                        <h3 class="{{ $stepTitle }}">Langkah 2 dari 4: Data Ayah Kandung</h3>

                        <div>
                            <label for="nik_ayah" class="{{ $labelCls }}">NIK Ayah <span class="text-status-error" aria-hidden="true">*</span></label>
                            <input type="text" name="nik_ayah" id="nik_ayah" required maxlength="16" inputmode="numeric" placeholder="16 digit angka" value="{{ old('nik_ayah') }}" class="{{ $inputCls }} font-mono">
                            <p class="mt-1 text-xs text-text-muted">Nomor Induk Kependudukan 16 digit</p>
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

                        <div class="flex justify-end gap-3 pt-2">
                            <button type="button" class="{{ $btnSecondary }}" onclick="prevStep(2)"><span class="arrow" aria-hidden="true">←</span> Kembali</button>
                            <button type="button" class="{{ $btnPrimary }}" onclick="nextStep(2)">Lanjut <span class="arrow" aria-hidden="true">→</span></button>
                        </div>
                    </div>

                    <!-- Step 3: Data Ibu -->
                    <div class="step hidden space-y-5 [&.active]:block" data-step="3">
                        <h3 class="{{ $stepTitle }}">Langkah 3 dari 4: Data Ibu Kandung</h3>

                        <div>
                            <label for="nik_ibu" class="{{ $labelCls }}">NIK Ibu <span class="text-status-error" aria-hidden="true">*</span></label>
                            <input type="text" name="nik_ibu" id="nik_ibu" required maxlength="16" inputmode="numeric" placeholder="16 digit angka" value="{{ old('nik_ibu') }}" class="{{ $inputCls }} font-mono">
                            <p class="mt-1 text-xs text-text-muted">Nomor Induk Kependudukan 16 digit</p>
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

                        <div class="flex justify-end gap-3 pt-2">
                            <button type="button" class="{{ $btnSecondary }}" onclick="prevStep(3)"><span class="arrow" aria-hidden="true">←</span> Kembali</button>
                            <button type="button" class="{{ $btnPrimary }}" onclick="nextStep(3)">Lanjut <span class="arrow" aria-hidden="true">→</span></button>
                        </div>
                    </div>

                    <!-- Step 4: Alamat & Berkas -->
                    <div class="step hidden space-y-5 [&.active]:block" data-step="4">
                        <h3 class="{{ $stepTitle }}">Langkah 4 dari 4: Alamat &amp; Kontak Orang Tua</h3>

                        <div>
                            <label for="no_kk" class="{{ $labelCls }}">No. KK (Kartu Keluarga) <span class="text-status-error" aria-hidden="true">*</span></label>
                            <input type="text" name="no_kk" id="no_kk" required maxlength="16" inputmode="numeric" placeholder="16 digit angka" value="{{ old('no_kk') }}" class="{{ $inputCls }} font-mono">
                            <p class="mt-1 text-xs text-text-muted">Nomor Kartu Keluarga 16 digit</p>
                            <div class="{{ $errCls }}" id="err_no_kk"></div>
                        </div>

                        <div>
                            <label for="no_hp_wa" class="{{ $labelCls }}">No. HP / WhatsApp <span class="text-status-error" aria-hidden="true">*</span></label>
                            <input type="tel" name="no_hp_wa" id="no_hp_wa" required maxlength="13" placeholder="08xxxxxxxxxx" value="{{ old('no_hp_wa') }}" class="{{ $inputCls }}">
                            <p class="mt-1 text-xs text-text-muted">Format: 08xxxxxxxxxx (akan dinormalisasi otomatis dari format +62, 62, atau dengan spasi/tanda hubung)</p>
                            <div class="{{ $errCls }}" id="err_no_hp_wa"></div>
                        </div>

                        <div class="flex justify-end gap-3 pt-2">
                            <button type="button" class="{{ $btnSecondary }}" onclick="prevStep(4)"><span class="arrow" aria-hidden="true">←</span> Kembali</button>
                            <button type="submit" class="{{ $btnPrimary }}">Kirim Pendaftaran</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <p class="mt-5 text-center text-sm">
            <a href="/" class="inline-flex min-h-[44px] items-center text-brand-primary underline-offset-4 hover:underline">← Kembali ke Beranda</a>
        </p>
    </div>

    <script>
        // Simple step navigation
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

            inputs.forEach(input => {
                const errorEl = document.getElementById('err_' + input.name);
                if (!input.value.trim()) {
                    input.classList.add('error');
                    if (errorEl) {
                        errorEl.textContent = 'Field ini wajib diisi';
                        errorEl.classList.add('visible');
                    }
                    valid = false;
                } else {
                    input.classList.remove('error');
                    if (errorEl) errorEl.classList.remove('visible');
                }
            });

            return valid;
        }

        function nextStep(currentStep) {
            if (validateStep(currentStep)) {
                showStep(currentStep + 1);
            }
        }

        function prevStep(currentStep) {
            showStep(currentStep - 1);
        }

        // Form submission
        document.getElementById('registrationForm').addEventListener('submit', function(e) {
            // Validate all steps before submit
            let allValid = true;
            for (let i = 1; i <= 4; i++) {
                if (!validateStep(i)) allValid = false;
            }
            if (!allValid) {
                e.preventDefault();
                // Go to first invalid step
                for (let i = 1; i <= 4; i++) {
                    const stepEl = document.querySelector(`.step[data-step="${i}"]`);
                    const inputs = stepEl?.querySelectorAll('input[required], select[required], textarea[required]');
                    let hasEmpty = false;
                    inputs?.forEach(input => { if (!input.value.trim()) hasEmpty = true; });
                    if (hasEmpty) { showStep(i); break; }
                }
            }
        });

        // Real-time validation feedback
        document.querySelectorAll('input[required], select[required], textarea[required]').forEach(input => {
            input.addEventListener('input', function() {
                const errorEl = document.getElementById('err_' + this.name);
                if (this.value.trim()) {
                    this.classList.remove('error');
                    if (errorEl) errorEl.classList.remove('visible');
                }
            });
        });

        showStep(1);

        // Phone number formatting helper
        document.getElementById('no_hp_wa')?.addEventListener('input', function(e) {
            let value = e.target.value.replace(/[^\d]/g, '');
            // Don't auto-format while typing, let server normalize
        });
    </script>
</body>
</html>
