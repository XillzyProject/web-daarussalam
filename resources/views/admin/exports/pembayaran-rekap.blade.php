<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Pembayaran PPDB</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 9px; margin: 15px; color: #202A35; }
        .header { text-align: center; margin-bottom: 12px; border-bottom: 2px solid #593B59; padding-bottom: 6px; }
        .header h1 { margin: 0; font-size: 15px; color: #4A2F4A; }
        .header p { margin: 3px 0; font-size: 9px; }
        table { width: 100%; border-collapse: collapse; font-size: 8px; }
        th, td { border: 1px solid #E8DDE2; padding: 3px 4px; text-align: left; }
        th { background-color: #F3EAF0; color: #4A2F4A; text-align: center; }
        .right { text-align: right; }
        .center { text-align: center; }
        .footer { margin-top: 12px; text-align: right; font-size: 8px; color: #556270; }
        @page { margin: 10mm; }
    </style>
</head>
<body>
    <div class="header">
        <h1>REKAP PEMBAYARAN PPDB</h1>
        <p>Tahun Ajaran: {{ $tahunAjaran->nama_tahun }}</p>
        <p>Dicetak: {{ now()->format('d F Y H:i') }} WIB</p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="center" style="width: 30px;">No</th>
                <th style="width: 110px;">No. Pendaftaran</th>
                <th>Nama Pendaftar</th>
                <th style="width: 90px;">Kategori</th>
                <th class="center" style="width: 45px;">Tahap</th>
                <th class="right" style="width: 90px;">Nominal (Rp)</th>
                <th style="width: 80px;">Tanggal Bayar</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pembayaran as $i => $bayar)
                <tr>
                    <td class="center">{{ $i + 1 }}</td>
                    <td>{{ optional($bayar->pendaftaran)->no_pendaftaran }}</td>
                    <td>{{ optional($bayar->pendaftaran)->nama_lengkap }}</td>
                    <td>{{ $bayar->kategori_pembayaran }}</td>
                    <td class="center">{{ $bayar->tahap_ke }}</td>
                    <td class="right">{{ number_format($bayar->nominal, 0, ',', '.') }}</td>
                    <td>{{ optional($bayar->tanggal_bayar)->format('d-m-Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="center">Belum ada pembayaran pada tahun ajaran ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <p class="footer">Total: Rp{{ number_format(collect($pembayaran)->sum('nominal'), 0, ',', '.') }} · {{ collect($pembayaran)->count() }} baris</p>
</body>
</html>