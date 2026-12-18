@extends('admin.layouts.app')

@section('title', 'Kelola Kuota')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <h1 class="text-2xl font-bold text-text-primary">Ubah kuota {{ $item->nama_tahun }}</h1>
    <a href="{{ route('admin.tahun-ajaran.index') }}" class="inline-flex items-center min-h-[44px] px-4 text-sm rounded-md bg-brand-tint text-brand-primary border border-accent-rose hover:bg-[#E8DDE2]">Kembali ke tahun ajaran</a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    @foreach ($remaining as $kelas => $seats)
        @php
            $quota = $kelas === 'A' ? $item->kuota_kelas_a : $item->kuota_kelas_b;
            $open = $kelas === 'A' ? $item->kelas_a_buka : $item->kelas_b_buka;
            $value = old('kelas') === $kelas ? old('kuota', $quota) : $quota;
        @endphp
        <form method="POST" action="{{ route('admin.quota.update', $item) }}"
              class="bg-surface-card rounded-lg shadow-sm border border-border-default p-6 space-y-4">
            @csrf
            @method('PUT')
            <input type="hidden" name="kelas" value="{{ $kelas }}">
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-lg font-semibold text-text-primary">Kelas {{ $kelas }}</h2>
                <span class="inline-block px-2 py-1 rounded-full text-xs whitespace-nowrap {{ $open ? 'bg-[#EAF6EE] text-[#1F6A3F]' : 'bg-[#F3EAF0] text-[#4A4449]' }}">{{ $open ? 'Buka' : 'Tutup' }}</span>
            </div>
            <p class="text-sm text-text-muted">Sisa kursi: <span class="font-semibold text-text-primary">{{ $seats }}</span></p>
            <div>
                <label for="kuota-{{ $kelas }}" class="block text-sm font-medium text-text-primary mb-1">Kuota kelas {{ $kelas }}</label>
                <input id="kuota-{{ $kelas }}" type="number" name="kuota" min="0" max="2147483647" required
                       value="{{ is_scalar($value) ? $value : $quota }}"
                       class="w-full min-h-[44px] px-3 py-2 text-sm rounded-md border border-border-control bg-surface-card focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary">
                <p class="mt-1 text-xs text-text-muted">Kuota baru tidak boleh lebih kecil dari jumlah siswa aktif.</p>
            </div>
            <button type="submit" class="inline-flex items-center justify-center min-h-[44px] px-6 text-sm font-semibold rounded-md bg-brand-primary text-white hover:bg-brand-hover">Simpan kelas {{ $kelas }}</button>
        </form>
    @endforeach
</div>
@endsection
