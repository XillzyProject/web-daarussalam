<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Status Pendaftaran - RA Daarussalam</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: system-ui, sans-serif; line-height: 1.6; color: #333; background: #f5f5f5; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        header { background: #2c5f2d; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
        .card { background: white; border-radius: 0 0 8px 8px; padding: 30px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 6px; font-weight: 500; }
        input { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem; }
        input:focus { outline: none; border-color: #2c5f2d; box-shadow: 0 0 0 3px rgba(44,95,45,0.1); }
        .btn { width: 100%; padding: 14px; background: #2c5f2d; color: white; border: none; border-radius: 6px; font-size: 1.1rem; font-weight: 600; cursor: pointer; transition: background 0.2s; }
        .btn:hover { background: #1e4a1f; }
        .alert { padding: 15px; border-radius: 6px; margin-bottom: 20px; }
        .alert-error { background: #fee; color: #c00; border: 1px solid #fcc; }
        .alert-success { background: #efe; color: #080; border: 1px solid #cfc; }
        .result { margin-top: 30px; padding: 20px; background: #f8f9fa; border-radius: 8px; }
        .result h3 { color: #2c5f2d; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 2px solid #2c5f2d; }
        .info-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #eee; }
        .info-row:last-child { border-bottom: none; }
        .info-label { color: #666; font-weight: 500; }
        .info-value { text-align: right; font-weight: 600; }
        .status-badge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: 600; }
        .status-menunggu { background: #fff3cd; color: #856404; }
        .status-terverifikasi { background: #d4edda; color: #155724; }
        .status-diterima { background: #cce5ff; color: #004085; }
        .status-ditolak { background: #f8d7da; color: #721c24; }
        .masked { font-family: monospace; }
        .back-link { text-align: center; margin-top: 20px; }
        .back-link a { color: #2c5f2d; text-decoration: none; }
        .back-link a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>Cek Status Pendaftaran</h1>
            <p>RA Daarussalam</p>
        </header>

        <div class="card">
            @if (session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif

            <form method="POST" action="{{ route('public.cek-status.store') }}" id="statusForm">
                @csrf

                <div class="form-group">
                    <label class="required">NIK Anak</label>
                    <input type="text" name="nik_anak" id="nik_anak" required maxlength="16" placeholder="16 digit angka" autocomplete="off">
                    <div class="help-text">Nomor Induk Kependudukan 16 digit</div>
                </div>

                <div class="form-group">
                    <label class="required">4 Digit Terakhir No. HP</label>
                    <input type="text" name="no_hp_wa_last4" id="no_hp_wa_last4" required maxlength="4" minlength="4" placeholder="Contoh: 7890" autocomplete="off">
                    <div class="help-text">4 digit terakhir nomor HP/WA yang terdaftar</div>
                </div>

                <button type="submit" class="btn">Cek Status</button>
            </form>

            @if (isset($data) && $data['success'])
                <div class="result">
                    <h3>Hasil Pencarian</h3>
                    <div class="info-row">
                        <span class="info-label">No. Pendaftaran</span>
                        <span class="info-value masked">{{ $data['data']['no_pendaftaran'] }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Nama Lengkap</span>
                        <span class="info-value">{{ $data['data']['nama_lengkap'] }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">NIK Anak</span>
                        <span class="info-value masked">{{ $data['data']['nik_anak'] }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Kelas</span>
                        <span class="info-value">{{ $data['data']['kelompok_belajar'] }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Tahun Ajaran</span>
                        <span class="info-value">{{ $data['data']['tahun_ajaran'] }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Gelombang</span>
                        <span class="info-value">{{ $data['data']['gelombang'] }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Status Pendaftaran</span>
                        <span class="info-value">
                            <span class="status-badge status-{{ strtolower(str_replace('_', '-', $data['data']['status_pendaftaran'])) }}">
                                {{ ucfirst(str_replace('_', ' ', $data['data']['status_pendaftaran'])) }}
                            </span>
                        </span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Status Berkas</span>
                        <span class="info-value">{{ ucfirst(str_replace('_', ' ', $data['data']['status_berkas'])) }}</span>
                    </div>

                    @if (isset($data['data']['orang_tua']))
                        <h4 style="margin: 20px 0 10px; color: #2c5f2d;">Informasi Orang Tua</h4>
                        <div class="info-row">
                            <span class="info-label">Nama Ayah</span>
                            <span class="info-value">{{ $data['data']['orang_tua']['nama_ayah'] }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Nama Ibu</span>
                            <span class="info-value">{{ $data['data']['orang_tua']['nama_ibu'] }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">No. HP/WA</span>
                            <span class="info-value masked">{{ $data['data']['orang_tua']['no_hp_wa'] }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Alamat</span>
                            <span class="info-value">{{ $data['data']['orang_tua']['alamat'] }}</span>
                        </div>
                    @endif

                    @if (isset($data['data']['pembayaran']))
                        <h4 style="margin: 20px 0 10px; color: #2c5f2d;">Informasi Pembayaran</h4>
                        <div class="info-row">
                            <span class="info-label">Status</span>
                            <span class="info-value">{{ ucfirst($data['data']['pembayaran']['status']) }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Nominal</span>
                            <span class="info-value">Rp {{ number_format($data['data']['pembayaran']['nominal'], 0, ',', '.') }}</span>
                        </div>
                    @endif

                    <p style="margin-top: 20px; font-size: 0.9rem; color: #666;">
                        <a href="{{ route('public.cek-status.token', ['no' => $data['data']['no_pendaftaran']]) }}" style="color: #2c5f2d;">
                            Lihat detail lengkap →
                        </a>
                    </p>
                </div>
            @endif
        </div>

        <div class="back-link">
            <a href="/">← Kembali ke Beranda</a>
        </div>
    </div>
</body>
</html>