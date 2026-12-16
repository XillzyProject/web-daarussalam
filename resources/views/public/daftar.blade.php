<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pendaftaran - {{ $tahun_ajaran->nama_tahun ?? 'RA Daarussalam' }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: system-ui, sans-serif; line-height: 1.6; color: #333; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; padding: 20px; }
        header { background: #2c5f2d; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
        .card { background: white; border-radius: 0 0 8px 8px; padding: 30px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .step { display: none; }
        .step.active { display: block; animation: fadeIn 0.3s; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .step-indicator { display: flex; justify-content: center; margin-bottom: 30px; gap: 10px; }
        .step-dot { width: 40px; height: 40px; border-radius: 50%; background: #ddd; color: #999; display: flex; align-items: center; justify-content: center; font-weight: bold; position: relative; }
        .step-dot.active { background: #2c5f2d; color: white; }
        .step-dot.completed { background: #28a745; color: white; }
        .step-dot::after { content: attr(data-label); position: absolute; top: 50px; left: 50%; transform: translateX(-50%); white-space: nowrap; font-size: 0.7rem; color: #666; font-weight: normal; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 6px; font-weight: 500; }
        input, select, textarea { width: 100%; padding: 10px 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem; transition: border-color 0.2s; }
        input:focus, select:focus, textarea:focus { outline: none; border-color: #2c5f2d; box-shadow: 0 0 0 3px rgba(44,95,45,0.1); }
        input.error, select.error, textarea.error { border-color: #dc3545; }
        .error-message { color: #dc3545; font-size: 0.85rem; margin-top: 4px; display: none; }
        .error-message.visible { display: block; }
        .row { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        @media (max-width: 600px) { .row { grid-template-columns: 1fr; } }
        .btn { padding: 12px 24px; border: none; border-radius: 6px; font-size: 1rem; font-weight: 600; cursor: pointer; transition: all 0.2s; }
        .btn-primary { background: #2c5f2d; color: white; }
        .btn-primary:hover { background: #1e4a1f; }
        .btn-secondary { background: #6c757d; color: white; }
        .btn-secondary:hover { background: #5a6268; }
        .btn:disabled { opacity: 0.6; cursor: not-allowed; }
        .btn-group { display: flex; gap: 10px; justify-content: flex-end; margin-top: 30px; }
        .alert { padding: 15px; border-radius: 6px; margin-bottom: 20px; }
        .alert-error { background: #fee; color: #c00; border: 1px solid #fcc; }
        .section-title { font-size: 1.2rem; font-weight: 600; color: #2c5f2d; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 2px solid #2c5f2d; }
        .help-text { font-size: 0.85rem; color: #666; margin-top: 4px; }
        .required::after { content: " *"; color: #dc3545; }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>Formulir Pendaftaran Online</h1>
            <p>{{ $tahun_ajaran->nama_tahun ?? 'RA Daarussalam' }} - {{ $gelombang->nama_gelombang ?? 'Gelombang PPDB' }}</p>
        </header>

        <div class="card">
            @if (session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error">
                    <ul style="margin-left: 20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Step Indicator -->
            <div class="step-indicator">
                <div class="step-dot active" data-step="1" data-label="Data Anak">1</div>
                <div class="step-dot" data-step="2" data-label="Data Ayah">2</div>
                <div class="step-dot" data-step="3" data-label="Data Ibu">3</div>
                <div class="step-dot" data-step="4" data-label="Alamat & Berkas">4</div>
            </div>

            <form method="POST" action="{{ route('public.daftar.store') }}" id="registrationForm">
                @csrf

                <!-- Step 1: Data Anak -->
                <div class="step active" data-step="1">
                    <h3 class="section-title">Tahap 1: Data Calon Peserta Didik</h3>

                    <div class="form-group">
                        <label class="required">Kelas</label>
                        <select name="kelompok_belajar" id="kelompok_belajar" required>
                            <option value="">-- Pilih Kelas --</option>
                            @foreach ($available_classes as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                        <div class="error-message" id="err_kelompok_belajar"></div>
                    </div>

                    <div class="row">
                        <div class="form-group">
                            <label class="required">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" id="nama_lengkap" required maxlength="255" value="{{ old('nama_lengkap') }}">
                            <div class="error-message" id="err_nama_lengkap"></div>
                        </div>
                        <div class="form-group">
                            <label class="required">Nama Panggilan</label>
                            <input type="text" name="nama_panggilan" id="nama_panggilan" required maxlength="255" value="{{ old('nama_panggilan') }}">
                            <div class="error-message" id="err_nama_panggilan"></div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="required">NIK Anak</label>
                        <input type="text" name="nik_anak" id="nik_anak" required maxlength="16" placeholder="16 digit angka" value="{{ old('nik_anak') }}">
                        <div class="help-text">Nomor Induk Kependudukan 16 digit</div>
                        <div class="error-message" id="err_nik_anak"></div>
                    </div>

                    <div class="form-group">
                        <label class="required">No. Akta Lahir</label>
                        <input type="text" name="no_akta_lahir" id="no_akta_lahir" required maxlength="50" value="{{ old('no_akta_lahir') }}">
                        <div class="error-message" id="err_no_akta_lahir"></div>
                    </div>

                    <div class="row">
                        <div class="form-group">
                            <label class="required">Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" id="tempat_lahir" required maxlength="100" value="{{ old('tempat_lahir') }}">
                            <div class="error-message" id="err_tempat_lahir"></div>
                        </div>
                        <div class="form-group">
                            <label class="required">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" id="tanggal_lahir" required value="{{ old('tanggal_lahir') }}">
                            <div class="help-text">Minimal usia 4 tahun per 1 Juli {{ substr($tahun_ajaran->nama_tahun, 0, 4) }}</div>
                            <div class="error-message" id="err_tanggal_lahir"></div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="form-group">
                            <label class="required">Jenis Kelamin</label>
                            <select name="jenis_kelamin" id="jenis_kelamin" required>
                                <option value="">-- Pilih --</option>
                                <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                            <div class="error-message" id="err_jenis_kelamin"></div>
                        </div>
                        <div class="form-group">
                            <label class="required">Ukuran Seragam</label>
                            <select name="ukuran_seragam" id="ukuran_seragam" required>
                                <option value="">-- Pilih --</option>
                                <option value="S" {{ old('ukuran_seragam') == 'S' ? 'selected' : '' }}>S</option>
                                <option value="M" {{ old('ukuran_seragam') == 'M' ? 'selected' : '' }}>M</option>
                                <option value="L" {{ old('ukuran_seragam') == 'L' ? 'selected' : '' }}>L</option>
                                <option value="XL" {{ old('ukuran_seragam') == 'XL' ? 'selected' : '' }}>XL</option>
                                <option value="XXL" {{ old('ukuran_seragam') == 'XXL' ? 'selected' : '' }}>XXL</option>
                            </select>
                            <div class="error-message" id="err_ukuran_seragam"></div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="form-group">
                            <label class="required">Anak Ke-</label>
                            <input type="number" name="anak_ke" id="anak_ke" required min="1" value="{{ old('anak_ke') }}">
                            <div class="error-message" id="err_anak_ke"></div>
                        </div>
                        <div class="form-group">
                            <label class="required">Jumlah Saudara</label>
                            <input type="number" name="jumlah_saudara" id="jumlah_saudara" required min="1" value="{{ old('jumlah_saudara') }}">
                            <div class="error-message" id="err_jumlah_saudara"></div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="required">Alamat Lengkap</label>
                        <textarea name="alamat_lengkap" id="alamat_lengkap" required rows="3">{{ old('alamat_lengkap') }}</textarea>
                        <div class="error-message" id="err_alamat_lengkap"></div>
                    </div>

                    <div class="btn-group">
                        <button type="button" class="btn btn-primary" onclick="nextStep(1)">Lanjut <span class="arrow">→</span></button>
                    </div>
                </div>

                <!-- Step 2: Data Ayah -->
                <div class="step" data-step="2">
                    <h3 class="section-title">Tahap 2: Data Ayah Kandung</h3>

                    <div class="form-group">
                        <label class="required">NIK Ayah</label>
                        <input type="text" name="nik_ayah" id="nik_ayah" required maxlength="16" placeholder="16 digit angka" value="{{ old('nik_ayah') }}">
                        <div class="help-text">Nomor Induk Kependudukan 16 digit</div>
                        <div class="error-message" id="err_nik_ayah"></div>
                    </div>

                    <div class="form-group">
                        <label class="required">Nama Ayah</label>
                        <input type="text" name="nama_ayah" id="nama_ayah" required maxlength="255" value="{{ old('nama_ayah') }}">
                        <div class="error-message" id="err_nama_ayah"></div>
                    </div>

                    <div class="form-group">
                        <label class="required">Pekerjaan Ayah</label>
                        <input type="text" name="pekerjaan_ayah" id="pekerjaan_ayah" required maxlength="100" value="{{ old('pekerjaan_ayah') }}">
                        <div class="error-message" id="err_pekerjaan_ayah"></div>
                    </div>

                    <div class="form-group">
                        <label class="required">Penghasilan Ayah</label>
                        <select name="penghasilan_ayah" id="penghasilan_ayah" required>
                            <option value="">-- Pilih --</option>
                            <option value="<1jt" {{ old('penghasilan_ayah') == '<1jt' ? 'selected' : '' }}>&lt; 1 Juta</option>
                            <option value="1-2jt" {{ old('penghasilan_ayah') == '1-2jt' ? 'selected' : '' }}>1 - 2 Juta</option>
                            <option value="2-3jt" {{ old('penghasilan_ayah') == '2-3jt' ? 'selected' : '' }}>2 - 3 Juta</option>
                            <option value="3-5jt" {{ old('penghasilan_ayah') == '3-5jt' ? 'selected' : '' }}>3 - 5 Juta</option>
                            <option value=">5jt" {{ old('penghasilan_ayah') == '>5jt' ? 'selected' : '' }}>&gt; 5 Juta</option>
                        </select>
                        <div class="error-message" id="err_penghasilan_ayah"></div>
                    </div>

                    <div class="btn-group">
                        <button type="button" class="btn btn-secondary" onclick="prevStep(2)"><span class="arrow">←</span> Kembali</button>
                        <button type="button" class="btn btn-primary" onclick="nextStep(2)">Lanjut <span class="arrow">→</span></button>
                    </div>
                </div>

                <!-- Step 3: Data Ibu -->
                <div class="step" data-step="3">
                    <h3 class="section-title">Tahap 3: Data Ibu Kandung</h3>

                    <div class="form-group">
                        <label class="required">NIK Ibu</label>
                        <input type="text" name="nik_ibu" id="nik_ibu" required maxlength="16" placeholder="16 digit angka" value="{{ old('nik_ibu') }}">
                        <div class="help-text">Nomor Induk Kependudukan 16 digit</div>
                        <div class="error-message" id="err_nik_ibu"></div>
                    </div>

                    <div class="form-group">
                        <label class="required">Nama Ibu</label>
                        <input type="text" name="nama_ibu" id="nama_ibu" required maxlength="255" value="{{ old('nama_ibu') }}">
                        <div class="error-message" id="err_nama_ibu"></div>
                    </div>

                    <div class="form-group">
                        <label class="required">Pekerjaan Ibu</label>
                        <input type="text" name="pekerjaan_ibu" id="pekerjaan_ibu" required maxlength="100" value="{{ old('pekerjaan_ibu') }}">
                        <div class="error-message" id="err_pekerjaan_ibu"></div>
                    </div>

                    <div class="form-group">
                        <label class="required">Penghasilan Ibu</label>
                        <select name="penghasilan_ibu" id="penghasilan_ibu" required>
                            <option value="">-- Pilih --</option>
                            <option value="<1jt" {{ old('penghasilan_ibu') == '<1jt' ? 'selected' : '' }}>&lt; 1 Juta</option>
                            <option value="1-2jt" {{ old('penghasilan_ibu') == '1-2jt' ? 'selected' : '' }}>1 - 2 Juta</option>
                            <option value="2-3jt" {{ old('penghasilan_ibu') == '2-3jt' ? 'selected' : '' }}>2 - 3 Juta</option>
                            <option value="3-5jt" {{ old('penghasilan_ibu') == '3-5jt' ? 'selected' : '' }}>3 - 5 Juta</option>
                            <option value=">5jt" {{ old('penghasilan_ibu') == '>5jt' ? 'selected' : '' }}>&gt; 5 Juta</option>
                        </select>
                        <div class="error-message" id="err_penghasilan_ibu"></div>
                    </div>

                    <div class="btn-group">
                        <button type="button" class="btn btn-secondary" onclick="prevStep(3)"><span class="arrow">←</span> Kembali</button>
                        <button type="button" class="btn btn-primary" onclick="nextStep(3)">Lanjut <span class="arrow">→</span></button>
                    </div>
                </div>

                <!-- Step 4: Alamat & Berkas -->
                <div class="step" data-step="4">
                    <h3 class="section-title">Tahap 4: Alamat & Kontak Orang Tua</h3>

                    <div class="form-group">
                        <label class="required">No. KK (Kartu Keluarga)</label>
                        <input type="text" name="no_kk" id="no_kk" required maxlength="16" placeholder="16 digit angka" value="{{ old('no_kk') }}">
                        <div class="help-text">Nomor Kartu Keluarga 16 digit</div>
                        <div class="error-message" id="err_no_kk"></div>
                    </div>

                    <div class="form-group">
                        <label class="required">No. HP / WhatsApp</label>
                        <input type="tel" name="no_hp_wa" id="no_hp_wa" required maxlength="13" placeholder="08xxxxxxxxxx" value="{{ old('no_hp_wa') }}">
                        <div class="help-text">Format: 08xxxxxxxxxx (akan dinormalisasi otomatis dari format +62, 62, atau dengan spasi/tanda hubung)</div>
                        <div class="error-message" id="err_no_hp_wa"></div>
                    </div>

                    <div class="btn-group">
                        <button type="button" class="btn btn-secondary" onclick="prevStep(4)"><span class="arrow">←</span> Kembali</button>
                        <button type="submit" class="btn btn-primary">Kirim Pendaftaran</button>
                    </div>
                </div>
            </form>
        </div>

        <p style="text-align: center; margin-top: 20px; color: #666;">
            <a href="/" style="color: #2c5f2d;">← Kembali ke Beranda</a>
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

        // Phone number formatting helper
        document.getElementById('no_hp_wa')?.addEventListener('input', function(e) {
            let value = e.target.value.replace(/[^\d]/g, '');
            // Don't auto-format while typing, let server normalize
        });
    </script>
</body>
</html>