<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pendaftaran {{ $no_pendaftaran }} - RA Daarussalam</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: system-ui, sans-serif; line-height: 1.6; color: #333; background: #f5f5f5; }
        .container { max-width: 700px; margin: 0 auto; padding: 20px; }
        header { background: #2c5f2d; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
        .card { background: white; border-radius: 0 0 8px 8px; padding: 30px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        h3 { color: #2c5f2d; margin: 25px 0 12px; padding-bottom: 8px; border-bottom: 2px solid #2c5f2d; }
        h3:first-child { margin-top: 0; }
        .info-row { display: flex; justify-content: space-between; gap: 16px; padding: 8px 0; border-bottom: 1px solid #eee; }
        .info-row:last-child { border-bottom: none; }
        .info-label { color: #666; font-weight: 500; }
        .info-value { text-align: right; font-weight: 600; }
        .masked { font-family: monospace; }
        .alert { padding: 15px; border-radius: 6px; margin-bottom: 20px; background: #fee; color: #c00; border: 1px solid #fcc; }
        .back-link { text-align: center; margin-top: 20px; }
        .back-link a { color: #2c5f2d; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>Detail Pendaftaran</h1>
            <p>RA Daarussalam</p>
        </header>

        <div class="card">
            @if (session('error'))
                <div class="alert">{{ session('error') }}</div>
            @endif

            <h3>Data Pendaftaran</h3>
            <div class="info-row"><span class="info-label">No. Pendaftaran</span><span class="info-value masked">{{ $no_pendaftaran }}</span></div>
            <div class="info-row"><span class="info-label">Nama Lengkap</span><span class="info-value">{{ $nama_lengkap }}</span></div>
            <div class="info-row"><span class="info-label">Nama Panggilan</span><span class="info-value">{{ $nama_panggilan }}</span></div>
            <div class="info-row"><span class="info-label">NIK Anak</span><span class="info-value masked">{{ $nik_anak }}</span></div>
            <div class="info-row"><span class="info-label">No. Akta Lahir</span><span class="info-value">{{ $no_akta_lahir }}</span></div>
            <div class="info-row"><span class="info-label">Tempat Lahir</span><span class="info-value">{{ $tempat_lahir }}</span></div>
            <div class="info-row"><span class="info-label">Tanggal Lahir</span><span class="info-value">{{ $tanggal_lahir }}</span></div>
            <div class="info-row"><span class="info-label">Jenis Kelamin</span><span class="info-value">{{ $jenis_kelamin }}</span></div>
            <div class="info-row"><span class="info-label">Anak Ke</span><span class="info-value">{{ $anak_ke }}</span></div>
            <div class="info-row"><span class="info-label">Jumlah Saudara</span><span class="info-value">{{ $jumlah_saudara }}</span></div>
            <div class="info-row"><span class="info-label">Alamat</span><span class="info-value">{{ $alamat_lengkap }}</span></div>
            <div class="info-row"><span class="info-label">Ukuran Seragam</span><span class="info-value">{{ $ukuran_seragam }}</span></div>
            <div class="info-row"><span class="info-label">Kelas</span><span class="info-value">{{ $kelompok_belajar }}</span></div>
            <div class="info-row"><span class="info-label">Tahun Ajaran</span><span class="info-value">{{ $tahun_ajaran }}</span></div>
            <div class="info-row"><span class="info-label">Gelombang</span><span class="info-value">{{ $gelombang }}</span></div>
            <div class="info-row"><span class="info-label">Status Pendaftaran</span><span class="info-value">{{ ucfirst(str_replace('_', ' ', $status_pendaftaran)) }}</span></div>
            <div class="info-row"><span class="info-label">Status Berkas</span><span class="info-value">{{ ucfirst(str_replace('_', ' ', $status_berkas)) }}</span></div>
            <div class="info-row"><span class="info-label">Jalur Daftar</span><span class="info-value">{{ ucfirst($jalur_daftar) }}</span></div>

            <h3>Data Orang Tua</h3>
            <div class="info-row"><span class="info-label">No. KK</span><span class="info-value masked">{{ $orang_tua['no_kk'] }}</span></div>
            <div class="info-row"><span class="info-label">Nama Ayah</span><span class="info-value">{{ $orang_tua['nama_ayah'] }}</span></div>
            <div class="info-row"><span class="info-label">NIK Ayah</span><span class="info-value masked">{{ $orang_tua['nik_ayah'] }}</span></div>
            <div class="info-row"><span class="info-label">Pekerjaan Ayah</span><span class="info-value">{{ $orang_tua['pekerjaan_ayah'] }}</span></div>
            <div class="info-row"><span class="info-label">Penghasilan Ayah</span><span class="info-value">{{ $orang_tua['penghasilan_ayah'] }}</span></div>
            <div class="info-row"><span class="info-label">Nama Ibu</span><span class="info-value">{{ $orang_tua['nama_ibu'] }}</span></div>
            <div class="info-row"><span class="info-label">NIK Ibu</span><span class="info-value masked">{{ $orang_tua['nik_ibu'] }}</span></div>
            <div class="info-row"><span class="info-label">Pekerjaan Ibu</span><span class="info-value">{{ $orang_tua['pekerjaan_ibu'] }}</span></div>
            <div class="info-row"><span class="info-label">Penghasilan Ibu</span><span class="info-value">{{ $orang_tua['penghasilan_ibu'] }}</span></div>
            <div class="info-row"><span class="info-label">No. HP/WA</span><span class="info-value masked">{{ $orang_tua['no_hp_wa'] }}</span></div>
            <div class="info-row"><span class="info-label">Alamat Orang Tua</span><span class="info-value">{{ $orang_tua['alamat_ortu'] }}</span></div>

            <h3>Pembayaran</h3>
            <div class="info-row"><span class="info-label">Status</span><span class="info-value">{{ ucfirst($pembayaran['status']) }}</span></div>
            <div class="info-row"><span class="info-label">Nominal</span><span class="info-value">Rp {{ number_format($pembayaran['nominal'], 0, ',', '.') }}</span></div>
            <div class="info-row"><span class="info-label">Tanggal Bayar</span><span class="info-value">{{ $pembayaran['tanggal_bayar'] ?? '-' }}</span></div>
        </div>

        <div class="back-link">
            <a href="/">← Kembali ke Beranda</a>
        </div>
    </div>
</body>
</html>
