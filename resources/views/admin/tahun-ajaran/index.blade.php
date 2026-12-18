@extends('admin.layouts.app')

@section('title', 'Tahun Ajaran')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <h1 class="text-2xl font-bold text-text-primary">Tahun Ajaran</h1>
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('admin.tahun-ajaran.create') }}" class="inline-flex items-center min-h-[44px] px-5 text-sm font-semibold rounded-md bg-brand-primary text-white hover:bg-brand-hover">Tambah tahun ajaran</a>
        <a href="{{ route('admin.gelombang.index') }}" class="inline-flex items-center min-h-[44px] px-4 text-sm rounded-md bg-brand-tint text-brand-primary border border-accent-rose hover:bg-[#E8DDE2]">Kelola gelombang</a>
    </div>
</div>

<div class="bg-surface-card rounded-lg shadow-sm border border-border-default overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead class="bg-brand-tint text-brand-primary">
            <tr>
                <th class="px-3 py-3 text-left font-semibold">Tahun ajaran</th>
                <th class="px-3 py-3 text-center font-semibold">Status</th>
                <th class="px-3 py-3 text-center font-semibold">Kuota A</th>
                <th class="px-3 py-3 text-center font-semibold">Kuota B</th>
                <th class="px-3 py-3 text-right font-semibold">Biaya</th>
                <th class="px-3 py-3 text-right font-semibold">Tindakan</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-border-default">
            @forelse ($items as $item)
                <tr class="hover:bg-surface-canvas">
                    <th scope="row" class="px-3 py-3 text-left font-medium text-text-primary whitespace-nowrap">{{ $item->nama_tahun }}</th>
                    <td class="px-3 py-3 text-center whitespace-nowrap">
                        <span class="inline-block px-2 py-1 rounded-full text-xs whitespace-nowrap {{ $item->is_active ? 'bg-[#EAF6EE] text-[#1F6A3F]' : 'bg-[#F3EAF0] text-[#4A4449]' }}">{{ $item->is_active ? 'Aktif' : 'Tidak aktif' }}</span>
                    </td>
                    <td class="px-3 py-3 text-center">{{ $item->kuota_kelas_a }}</td>
                    <td class="px-3 py-3 text-center">{{ $item->kuota_kelas_b }}</td>
                    <td class="px-3 py-3 text-right whitespace-nowrap">Rp{{ number_format($item->total_biaya, 0, ',', '.') }}</td>
                    <td class="px-3 py-3 text-right whitespace-nowrap">
                        <div class="flex justify-end items-center gap-1">
                            <a href="{{ route('admin.tahun-ajaran.edit', $item) }}" class="inline-flex items-center min-h-[44px] px-2 font-medium text-brand-primary hover:underline">Ubah</a>
                            <a href="{{ route('admin.quota.edit', $item) }}" class="inline-flex items-center min-h-[44px] px-2 text-text-muted hover:text-brand-primary hover:underline">Kelola Kuota</a>
                            @unless ($item->is_active)
                                <form method="POST" action="{{ route('admin.tahun-ajaran.destroy', $item) }}" class="inline"
                                      onsubmit="return confirm('Hapus tahun ajaran ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="ml-1 inline-flex min-h-[44px] items-center border-l border-border-default px-2 pl-3 text-[#B42318] hover:underline">Hapus</button>
                                </form>
                            @endunless
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-3 py-8 text-center text-text-muted">Belum ada tahun ajaran.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
