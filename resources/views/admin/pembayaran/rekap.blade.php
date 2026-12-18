@extends('admin.layouts.app')

@section('title', 'Rekap Pembayaran PPDB')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <div>
        <div class="flex flex-wrap items-center gap-3">
            <h1 class="text-2xl font-bold text-text-primary">Rekap Pembayaran</h1>
            @unless (auth()->user()->isAdmin())
                <span class="px-2.5 py-1 text-xs font-medium rounded-full bg-brand-tint text-brand-primary border border-accent-rose">Mode Baca</span>
            @endunless
        </div>
        <p class="text-sm text-text-muted">{{ optional($tahunAjaran)->nama_tahun ?? 'Belum ada tahun ajaran aktif' }}</p>
    </div>
    @if ($tahunAjaran)
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.pembayaran.rekap.pdf') }}" class="inline-flex items-center min-h-[44px] px-4 text-sm rounded-md bg-brand-tint text-brand-primary border border-accent-rose hover:bg-[#E8DDE2]">Ekspor PDF</a>
            <a href="{{ route('admin.pembayaran.rekap.excel') }}" class="inline-flex items-center min-h-[44px] px-4 text-sm rounded-md bg-brand-tint text-brand-primary border border-accent-rose hover:bg-[#E8DDE2]">Ekspor Excel</a>
        </div>
    @endif
</div>

<div class="bg-surface-card rounded-lg shadow-sm border border-border-default overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead class="bg-brand-tint text-brand-primary">
            <tr>
                <th class="px-3 py-3 text-left font-semibold">No. Pendaftaran</th>
                <th class="px-3 py-3 text-left font-semibold">Nama</th>
                <th class="px-3 py-3 text-left font-semibold">Kategori</th>
                <th class="px-3 py-3 text-center font-semibold">Tahap</th>
                <th class="px-3 py-3 text-right font-semibold">Nominal</th>
                <th class="px-3 py-3 text-left font-semibold">Tanggal</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-border-default">
            @forelse ($pembayaran as $bayar)
                <tr class="hover:bg-surface-canvas">
                    <td class="px-3 py-3 font-mono text-xs whitespace-nowrap">{{ optional($bayar->pendaftaran)->no_pendaftaran }}</td>
                    <td class="px-3 py-3">{{ optional($bayar->pendaftaran)->nama_lengkap }}</td>
                    <td class="px-3 py-3">{{ $bayar->kategori_pembayaran }}</td>
                    <td class="px-3 py-3 text-center">{{ $bayar->tahap_ke }}</td>
                    <td class="px-3 py-3 text-right">Rp{{ number_format($bayar->nominal, 0, ',', '.') }}</td>
                    <td class="px-3 py-3">{{ optional($bayar->tanggal_bayar)->format('d-m-Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-3 py-8 text-center text-text-muted">Belum ada pembayaran pada tahun ajaran aktif.</td></tr>
            @endforelse
        </tbody>
        @if ($pembayaran->count())
            <tfoot class="bg-brand-tint font-semibold text-brand-primary">
                <tr>
                    <td colspan="4" class="px-3 py-3 text-right">Total</td>
                    <td class="px-3 py-3 text-right">Rp{{ number_format($pembayaran->sum('nominal'), 0, ',', '.') }}</td>
                    <td></td>
                </tr>
            </tfoot>
        @endif
    </table>
</div>
@endsection
