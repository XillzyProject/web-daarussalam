@extends('admin.layouts.app')

@section('title', 'Gelombang Pendaftaran')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <h1 class="text-2xl font-bold text-text-primary">Gelombang pendaftaran</h1>
    <a href="{{ route('admin.tahun-ajaran.index') }}" class="inline-flex items-center min-h-[44px] px-4 text-sm rounded-md bg-brand-tint text-brand-primary border border-accent-rose hover:bg-[#E8DDE2]">Tahun ajaran</a>
</div>

<div class="bg-surface-card rounded-lg shadow-sm border border-border-default overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead class="bg-brand-tint text-brand-primary">
            <tr>
                <th class="px-3 py-3 text-left font-semibold">Tahun ajaran</th>
                <th class="px-3 py-3 text-left font-semibold">Gelombang</th>
                <th class="px-3 py-3 text-left font-semibold">Mulai</th>
                <th class="px-3 py-3 text-left font-semibold">Selesai</th>
                <th class="px-3 py-3 text-center font-semibold">Status manual</th>
                <th class="px-3 py-3 text-right font-semibold">Tindakan</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-border-default">
            @forelse ($items as $item)
                <tr class="hover:bg-surface-canvas">
                    <td class="px-3 py-3 text-text-muted whitespace-nowrap">{{ $item->tahunAjaran->nama_tahun }}</td>
                    <th scope="row" class="px-3 py-3 text-left font-medium text-text-primary whitespace-nowrap">{{ $item->nama_gelombang }}</th>
                    <td class="px-3 py-3 font-mono text-xs whitespace-nowrap">{{ $item->tanggal_mulai->toDateString() }}</td>
                    <td class="px-3 py-3 font-mono text-xs whitespace-nowrap">{{ $item->tanggal_selesai->toDateString() }}</td>
                    <td class="px-3 py-3 text-center whitespace-nowrap">
                        <span class="inline-block px-2 py-1 rounded-full text-xs whitespace-nowrap {{ $item->status_buka ? 'bg-[#EAF6EE] text-[#1F6A3F]' : 'bg-[#F3EAF0] text-[#4A4449]' }}">{{ $item->status_buka ? 'Buka' : 'Tutup' }}</span>
                    </td>
                    <td class="px-3 py-3 text-right whitespace-nowrap">
                        <a href="{{ route('admin.gelombang.edit', $item) }}" class="inline-flex items-center min-h-[44px] px-2 font-medium text-brand-primary hover:underline">Ubah</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-3 py-8 text-center text-text-muted">Belum ada gelombang.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
