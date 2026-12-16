@extends('admin.layouts.app')

@section('title', 'Rekap Pembayaran PPDB')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Rekap Pembayaran</h1>
        <p class="text-sm text-gray-500">{{ optional($tahunAjaran)->nama_tahun ?? 'Belum ada tahun ajaran aktif' }}</p>
    </div>
    @if ($tahunAjaran)
        <div class="flex items-center space-x-2">
            <a href="{{ route('admin.pembayaran.rekap.pdf') }}" class="px-3 py-2 text-sm bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Ekspor PDF</a>
            <a href="{{ route('admin.pembayaran.rekap.excel') }}" class="px-3 py-2 text-sm bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Ekspor Excel</a>
        </div>
    @endif
</div>

<div class="bg-white rounded-lg shadow-sm overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead class="bg-gray-50 text-gray-600">
            <tr>
                <th class="px-3 py-2 text-left">No. Pendaftaran</th>
                <th class="px-3 py-2 text-left">Nama</th>
                <th class="px-3 py-2 text-left">Kategori</th>
                <th class="px-3 py-2 text-center">Tahap</th>
                <th class="px-3 py-2 text-right">Nominal</th>
                <th class="px-3 py-2 text-left">Tanggal</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse ($pembayaran as $bayar)
                <tr>
                    <td class="px-3 py-2 font-mono text-xs">{{ optional($bayar->pendaftaran)->no_pendaftaran }}</td>
                    <td class="px-3 py-2">{{ optional($bayar->pendaftaran)->nama_lengkap }}</td>
                    <td class="px-3 py-2">{{ $bayar->kategori_pembayaran }}</td>
                    <td class="px-3 py-2 text-center">{{ $bayar->tahap_ke }}</td>
                    <td class="px-3 py-2 text-right">Rp{{ number_format($bayar->nominal, 0, ',', '.') }}</td>
                    <td class="px-3 py-2">{{ optional($bayar->tanggal_bayar)->format('d-m-Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-3 py-6 text-center text-gray-500">Belum ada pembayaran pada tahun ajaran aktif.</td></tr>
            @endforelse
        </tbody>
        @if ($pembayaran->count())
            <tfoot class="bg-gray-50 font-semibold">
                <tr>
                    <td colspan="4" class="px-3 py-2 text-right">Total</td>
                    <td class="px-3 py-2 text-right">Rp{{ number_format($pembayaran->sum('nominal'), 0, ',', '.') }}</td>
                    <td></td>
                </tr>
            </tfoot>
        @endif
    </table>
</div>
@endsection
