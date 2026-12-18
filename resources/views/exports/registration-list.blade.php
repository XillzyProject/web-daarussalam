<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Pendaftar PPDB</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 8px;
            line-height: 1.3;
            margin: 15px;
            color: #202A35;
        }
        .header {
            text-align: center;
            margin-bottom: 15px;
            border-bottom: 2px solid #593B59;
            padding-bottom: 8px;
        }
        .header h1 {
            margin: 0;
            font-size: 16px;
            color: #4A2F4A;
        }
        .header p {
            margin: 3px 0;
            font-size: 9px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 7.5px;
        }
        th, td {
            border: 1px solid #E8DDE2;
            padding: 3px 4px;
            text-align: left;
        }
        th {
            background-color: #F3EAF0;
            color: #4A2F4A;
            font-weight: bold;
            text-align: center;
        }
        tr:nth-child(even) {
            background-color: #FBF5F0;
        }
        .center {
            text-align: center;
        }
        .footer {
            margin-top: 15px;
            text-align: right;
            font-size: 8px;
            color: #556270;
        }
        .summary {
            margin-top: 10px;
            font-size: 9px;
            font-weight: bold;
            color: #4A2F4A;
        }
        @page {
            margin: 10mm;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>DAFTAR PENDAFTAR PPDB</h1>
        <p>Tahun Ajaran: {{ $tahunAjaran->nama_tahun }}</p>
        <p>
            @if($kelas) Kelas: {{ $kelas }} | @endif
            @if($status) Status: {{ $status }} | @endif
            Dicetak: {{ now()->format('d F Y H:i') }} WIB
        </p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="center" style="width: 30px;">No</th>
                <th style="width: 90px;">No. Pendaftaran</th>
                <th style="width: 120px;">Nama Lengkap</th>
                <th style="width: 80px;">Nama Panggilan</th>
                <th style="width: 90px;">NIK Anak</th>
                <th style="width: 70px;">Tempat Lahir</th>
                <th style="width: 70px;">Tgl Lahir</th>
                <th class="center" style="width: 50px;">JK</th>
                <th style="width: 100px;">Alamat</th>
                <th class="center" style="width: 50px;">Kelas</th>
                <th style="width: 70px;">Jalur</th>
                <th class="center" style="width: 50px;">Seragam</th>
                <th style="width: 70px;">Status Berkas</th>
                <th style="width: 80px;">Status Daftar</th>
                <th class="center" style="width: 50px;">Gel</th>
                <th style="width: 100px;">Nama Orang Tua</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($pendaftarans as $index => $p)
                <tr>
                    <td class="center">{{ $index + 1 }}</td>
                    <td>{{ $p->no_pendaftaran }}</td>
                    <td>{{ $p->nama_lengkap }}</td>
                    <td>{{ $p->nama_panggilan }}</td>
                    <td>{{ $p->nik_anak }}</td>
                    <td>{{ $p->tempat_lahir }}</td>
                    <td class="center">{{ $p->tanggal_lahir?->format('d-m-Y') }}</td>
                    <td class="center">{{ $p->jenis_kelamin }}</td>
                    <td>{{ Str::limit($p->alamat_lengkap, 30) }}</td>
                    <td class="center">{{ $p->kelompok_belajar }}</td>
                    <td>{{ $p->jalur_daftar }}</td>
                    <td class="center">{{ $p->ukuran_seragam }}</td>
                    <td class="center">{{ $p->status_berkas }}</td>
                    <td class="center">{{ ucfirst($p->status_pendaftaran) }}</td>
                    <td class="center">{{ $p->gelombang?->nomor_gelombang ?? '-' }}</td>
                    <td>{{ $p->orangTua ? $p->orangTua->nama_ayah . ' / ' . $p->orangTua->nama_ibu : '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary">
        Total Pendaftar: {{ $pendaftarans->count() }}
    </div>

    <div class="footer">
        RA Daarussalam - Sistem Informasi PPDB<br>
        Halaman dicetak pada {{ now()->format('d F Y H:i') }} WIB
    </div>
</body>
</html>