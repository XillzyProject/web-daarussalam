<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Formulir Pendaftaran PPDB</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            line-height: 1.4;
            margin: 20px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #2563EB;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 20px;
            color: #1E40AF;
        }
        .header p {
            margin: 5px 0;
            font-size: 12px;
        }
        .section {
            margin-bottom: 15px;
        }
        .section-title {
            background-color: #DBEAFE;
            color: #1E40AF;
            padding: 5px 10px;
            font-weight: bold;
            font-size: 12px;
            border-radius: 3px 3px 0 0;
        }
        .section-content {
            border: 1px solid #BFDBFE;
            border-top: none;
            padding: 10px;
            border-radius: 0 0 3px 3px;
        }
        .row {
            display: flex;
            margin-bottom: 8px;
        }
        .label {
            width: 200px;
            font-weight: bold;
            color: #374151;
        }
        .value {
            flex: 1;
            color: #1F2937;
        }
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        .grid-3 {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 10px;
        }
        .field {
            display: flex;
            flex-direction: column;
        }
        .field label {
            font-size: 10px;
            color: #6B7280;
            margin-bottom: 2px;
        }
        .field span {
            font-size: 11px;
            color: #1F2937;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #9CA3AF;
        }
        .signature-row {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 40px;
            margin-top: 40px;
        }
        .signature-box {
            text-align: center;
        }
        .signature-line {
            border-top: 1px solid #374151;
            margin-top: 40px;
            padding-top: 5px;
            font-size: 11px;
        }
        @page {
            margin: 15mm;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>FORMULIR PENDAFTARAN PPDB</h1>
        <p>Tahun Ajaran: {{ $tahunAjaran->nama_tahun }}</p>
        <p>No. Pendaftaran: <strong>{{ $pendaftaran->no_pendaftaran }}</strong></p>
    </div>

    <div class="section">
        <div class="section-title">DATA CALON SISWA</div>
        <div class="section-content">
            <div class="grid-2">
                <div class="field">
                    <label>Nama Lengkap</label>
                    <span>{{ $pendaftaran->nama_lengkap }}</span>
                </div>
                <div class="field">
                    <label>Nama Panggilan</label>
                    <span>{{ $pendaftaran->nama_panggilan }}</span>
                </div>
            </div>
            <div class="grid-3">
                <div class="field">
                    <label>NIK Anak</label>
                    <span>{{ $pendaftaran->nik_anak }}</span>
                </div>
                <div class="field">
                    <label>Tempat Lahir</label>
                    <span>{{ $pendaftaran->tempat_lahir }}</span>
                </div>
                <div class="field">
                    <label>Tanggal Lahir</label>
                    <span>{{ $pendaftaran->tanggal_lahir?->format('d F Y') }}</span>
                </div>
            </div>
            <div class="grid-3">
                <div class="field">
                    <label>Jenis Kelamin</label>
                    <span>{{ $pendaftaran->jenis_kelamin }}</span>
                </div>
                <div class="field">
                    <label>Agama</label>
                    <span>{{ $pendaftaran->agama ?? '-' }}</span>
                </div>
                <div class="field">
                    <label>Anak Ke</label>
                    <span>{{ $pendaftaran->anak_ke }}</span>
                </div>
            </div>
            <div class="field">
                <label>Alamat Lengkap</label>
                <span>{{ $pendaftaran->alamat_lengkap }}</span>
            </div>
            <div class="grid-2">
                <div class="field">
                    <label>Jalur Pendaftaran</label>
                    <span>{{ $pendaftaran->jalur_daftar }}</span>
                </div>
                <div class="field">
                    <label>Kelompok Belajar</label>
                    <span>Kelas {{ $pendaftaran->kelompok_belajar }}</span>
                </div>
            </div>
            <div class="grid-2">
                <div class="field">
                    <label>Ukuran Seragam</label>
                    <span>{{ $pendaftaran->ukuran_seragam }}</span>
                </div>
                <div class="field">
                    <label>No. Akta Lahir</label>
                    <span>{{ $pendaftaran->no_akta_lahir }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="section">
        <div class="section-title">DATA ORANG TUA / WALI</div>
        <div class="section-content">
            @if ($pendaftaran->orangTua)
                <div class="grid-2">
                    <div class="field">
                        <label>Nama Ayah</label>
                        <span>{{ $pendaftaran->orangTua->nama_ayah }}</span>
                    </div>
                    <div class="field">
                        <label>Nama Ibu</label>
                        <span>{{ $pendaftaran->orangTua->nama_ibu }}</span>
                    </div>
                </div>
                <div class="grid-3">
                    <div class="field">
                        <label>NIK Ayah</label>
                        <span>{{ $pendaftaran->orangTua->nik_ayah }}</span>
                    </div>
                    <div class="field">
                        <label>NIK Ibu</label>
                        <span>{{ $pendaftaran->orangTua->nik_ibu }}</span>
                    </div>
                    <div class="field">
                        <label>No. KK</label>
                        <span>{{ $pendaftaran->orangTua->no_kk }}</span>
                    </div>
                </div>
                <div class="grid-3">
                    <div class="field">
                        <label>Pekerjaan Ayah</label>
                        <span>{{ $pendaftaran->orangTua->pekerjaan_ayah }}</span>
                    </div>
                    <div class="field">
                        <label>Pekerjaan Ibu</label>
                        <span>{{ $pendaftaran->orangTua->pekerjaan_ibu }}</span>
                    </div>
                    <div class="field">
                        <label>Penghasilan</label>
                        <span>{{ $pendaftaran->orangTua->penghasilan }}</span>
                    </div>
                </div>
                <div class="field">
                    <label>Alamat Orang Tua</label>
                    <span>{{ $pendaftaran->orangTua->alamat_ortu }}</span>
                </div>
                <div class="grid-2">
                    <div class="field">
                        <label>No. Telepon</label>
                        <span>{{ $pendaftaran->orangTua->no_telp_ortu }}</span>
                    </div>
                    <div class="field">
                        <label>Email</label>
                        <span>{{ $pendaftaran->orangTua->email_ortu }}</span>
                    </div>
                </div>
            @else
                <p style="color: #9CA3AF; font-style: italic;">Data orang tua belum diisi</p>
            @endif
        </div>
    </div>

    <div class="section">
        <div class="section-title">STATUS PENDAFTARAN</div>
        <div class="section-content">
            <div class="grid-3">
                <div class="field">
                    <label>Gelombang</label>
                    <span>{{ $pendaftaran->gelombang?->nomor_gelombang ?? '-' }}</span>
                </div>
                <div class="field">
                    <label>Status Berkas</label>
                    <span>{{ $pendaftaran->status_berkas }}</span>
                </div>
                <div class="field">
                    <label>Status Pendaftaran</label>
                    <span>{{ ucfirst($pendaftaran->status_pendaftaran) }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="signature-row">
        <div class="signature-box">
            <div class="signature-line">Orang Tua / Wali</div>
        </div>
        <div class="signature-box">
            <div class="signature-line">Pendaftar</div>
        </div>
        <div class="signature-box">
            <div class="signature-line">Petugas PPDB</div>
        </div>
    </div>

    <div class="footer">
        <p>Formulir ini dicetak secara otomatis pada {{ now()->format('d F Y H:i') }} WIB</p>
        <p>RA Daarussalam - Sistem Informasi PPDB</p>
    </div>
</body>
</html>