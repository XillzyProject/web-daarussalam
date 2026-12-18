@extends('admin.layouts.app')

@section('title', 'Daftar Pendaftar PPDB')

@section('content')
@php
    $badgeStatus = [
        'menunggu_verifikasi' => 'bg-[#FDF4E3] text-[#7D5000]',
        'terverifikasi' => 'bg-[#EAF2FA] text-[#1E4B7A]',
        'diterima' => 'bg-[#EAF6EE] text-[#1F6A3F]',
        'ditolak' => 'bg-[#FEECEB] text-[#B42318]',
    ];
    $badgeBayar = [
        'belum_bayar' => 'bg-[#F3EAF0] text-[#4A4449]',
        'cicilan' => 'bg-[#FDF4E3] text-[#7D5000]',
        'lunas' => 'bg-[#EAF6EE] text-[#1F6A3F]',
    ];
    $badgeBerkas = [
        'belum_dicek' => 'bg-[#F3EAF0] text-[#4A4449]',
        'kurang_berkas' => 'bg-[#FEECEB] text-[#B42318]',
        'lengkap' => 'bg-[#EAF6EE] text-[#1F6A3F]',
    ];
    $badgeNetral = 'bg-[#F3EAF0] text-[#4A4449]';
@endphp
<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <div class="flex flex-wrap items-center gap-3">
        <h1 class="text-2xl font-bold text-text-primary">Daftar Pendaftar</h1>
        @unless (auth()->user()->isAdmin())
            <span class="px-2.5 py-1 text-xs font-medium rounded-full bg-brand-tint text-brand-primary border border-accent-rose">Akses Pimpinan</span>
        @endunless
    </div>
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('admin.tahun-ajaran.pendaftaran.list.pdf', array_merge(['tahun_ajaran' => $filters['tahun_ajaran_id'] ?? optional($daftarTahun->first())->id], $filters)) }}"
        class="inline-flex items-center min-h-[44px] px-4 text-sm rounded-md bg-brand-tint text-brand-primary border border-accent-rose hover:bg-[#E8DDE2]">Ekspor PDF</a>
        <a href="{{ route('admin.tahun-ajaran.pendaftaran.list.excel', array_merge(['tahun_ajaran' => $filters['tahun_ajaran_id'] ?? optional($daftarTahun->first())->id], $filters)) }}"
        class="inline-flex items-center min-h-[44px] px-4 text-sm rounded-md bg-brand-tint text-brand-primary border border-accent-rose hover:bg-[#E8DDE2]">Ekspor Excel</a>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('admin.pendaftaran.create') }}" class="inline-flex items-center min-h-[44px] px-5 text-sm font-semibold rounded-md bg-brand-primary text-white hover:bg-brand-hover">+ Tambah Luring</a>
        @endif
    </div>
</div>

@if (session('success'))
    <div role="status" class="mb-4 p-4 rounded-lg text-sm bg-[#EAF6EE] border border-[#BFE3CC] text-[#1F6A3F]">{{ session('success') }}</div>
@endif

<form method="GET" action="{{ route('admin.pendaftaran.index') }}" class="mb-5 p-4 grid grid-cols-2 md:grid-cols-4 gap-3 bg-surface-card rounded-lg shadow-sm border border-border-default">
    <input type="search" name="q" aria-label="Cari nama, nomor pendaftaran, atau NIK" value="{{ $filters['q'] ?? '' }}" placeholder="Nama / No. Pendaftaran / NIK"
           class="col-span-2 min-h-[44px] px-3 py-2 text-sm rounded-md border border-border-control bg-surface-card focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary/25">
    <select name="tahun_ajaran_id" aria-label="Filter tahun ajaran" class="min-h-[44px] px-3 py-2 text-sm rounded-md border border-border-control bg-surface-card focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary/25">
        <option value="">Semua tahun ajaran</option>
        @foreach ($daftarTahun as $tahun)
            <option value="{{ $tahun->id }}" @selected(($filters['tahun_ajaran_id'] ?? '') == $tahun->id)>{{ $tahun->nama_tahun }}</option>
        @endforeach
    </select>
    <select name="gelombang_id" aria-label="Filter gelombang" class="min-h-[44px] px-3 py-2 text-sm rounded-md border border-border-control bg-surface-card focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary/25">
        <option value="">Semua gelombang</option>
        @foreach ($daftarGelombang as $gelombang)
            <option value="{{ $gelombang->id }}" @selected(($filters['gelombang_id'] ?? '') == $gelombang->id)>{{ $gelombang->nama_gelombang }}</option>
        @endforeach
    </select>
    <select name="kelas" aria-label="Filter kelas" class="min-h-[44px] px-3 py-2 text-sm rounded-md border border-border-control bg-surface-card focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary/25">
        <option value="">Semua kelas</option>
        <option value="A" @selected(($filters['kelas'] ?? '') === 'A')>Kelas A</option>
        <option value="B" @selected(($filters['kelas'] ?? '') === 'B')>Kelas B</option>
    </select>
    <select name="jalur_daftar" aria-label="Filter jalur pendaftaran" class="min-h-[44px] px-3 py-2 text-sm rounded-md border border-border-control bg-surface-card focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary/25">
        <option value="">Semua jalur</option>
        <option value="online" @selected(($filters['jalur_daftar'] ?? '') === 'online')>Online</option>
        <option value="offline" @selected(($filters['jalur_daftar'] ?? '') === 'offline')>Offline</option>
    </select>
    <select name="status_berkas" aria-label="Filter status berkas" class="min-h-[44px] px-3 py-2 text-sm rounded-md border border-border-control bg-surface-card focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary/25">
        <option value="">Semua status berkas</option>
        <option value="belum_dicek" @selected(($filters['status_berkas'] ?? '') === 'belum_dicek')>Belum dicek</option>
        <option value="kurang_berkas" @selected(($filters['status_berkas'] ?? '') === 'kurang_berkas')>Kurang berkas</option>
        <option value="lengkap" @selected(($filters['status_berkas'] ?? '') === 'lengkap')>Lengkap</option>
    </select>
    <select name="status" aria-label="Filter status pendaftaran" class="min-h-[44px] px-3 py-2 text-sm rounded-md border border-border-control bg-surface-card focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary/25">
        <option value="">Semua status pendaftaran</option>
        <option value="menunggu_verifikasi" @selected(($filters['status'] ?? '') === 'menunggu_verifikasi')>Menunggu verifikasi</option>
        <option value="terverifikasi" @selected(($filters['status'] ?? '') === 'terverifikasi')>Terverifikasi</option>
        <option value="diterima" @selected(($filters['status'] ?? '') === 'diterima')>Diterima</option>
        <option value="ditolak" @selected(($filters['status'] ?? '') === 'ditolak')>Ditolak</option>
    </select>
    <div class="col-span-2 md:col-span-4 flex flex-wrap gap-2">
        <button type="submit" class="min-h-[44px] px-5 text-sm font-semibold rounded-md bg-brand-primary text-white hover:bg-brand-hover">Terapkan filter</button>
        <a href="{{ route('admin.pendaftaran.index') }}" class="inline-flex items-center min-h-[44px] px-4 text-sm rounded-md bg-brand-tint text-brand-primary border border-accent-rose hover:bg-[#E8DDE2]">Reset</a>
    </div>
</form>

<div class="bg-surface-card rounded-lg shadow-sm border border-border-default overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead class="bg-brand-tint text-brand-primary">
            <tr>
                <th class="px-3 py-3 text-left font-semibold">No. Pendaftaran</th>
                <th class="px-3 py-3 text-left font-semibold">Nama Anak</th>
                <th class="px-3 py-3 text-center font-semibold">Kelas</th>
                <th class="px-3 py-3 text-left font-semibold">Gelombang</th>
                <th class="px-3 py-3 text-center font-semibold">Jalur</th>
                <th class="px-3 py-3 text-center font-semibold">Berkas</th>
                <th class="px-3 py-3 text-center font-semibold">Bayar</th>
                <th class="px-3 py-3 text-center font-semibold">Status</th>
                <th class="px-3 py-3 text-right font-semibold">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-border-default">
            @forelse ($pendaftaran as $row)
                <tr class="hover:bg-surface-canvas">
                    <td class="px-3 py-3 font-mono text-xs whitespace-nowrap">{{ $row->no_pendaftaran }}</td>
                    <td class="px-3 py-3">
                        <span class="block font-medium text-text-primary">{{ $row->nama_lengkap }}</span>
                        <span class="block font-mono text-xs text-text-muted">{{ $row->nik_anak }}</span>
                    </td>
                    <td class="w-16 px-3 py-3 text-center">{{ $row->kelompok_belajar }}</td>
                    <td class="px-3 py-3 whitespace-nowrap">{{ optional($row->gelombang)->nama_gelombang }}</td>
                    <td class="px-3 py-3 text-center">{{ ucfirst($row->jalur_daftar) }}</td>
                    <td class="px-3 py-3 text-center">
                        <span class="inline-block px-2 py-1 rounded-full text-xs whitespace-nowrap {{ $badgeBerkas[$row->status_berkas] ?? $badgeNetral }}">{{ ucfirst(str_replace('_', ' ', $row->status_berkas)) }}</span>
                    </td>
                    <td class="px-3 py-3 text-center">
                        @php($bayar = $row->status_bayar)
                        <span class="inline-block px-2 py-1 rounded-full text-xs whitespace-nowrap {{ $badgeBayar[$bayar] ?? $badgeNetral }}">{{ ucfirst(str_replace('_', ' ', $bayar)) }}</span>
                    </td>
                    <td class="px-3 py-3 text-center">
                        <span class="inline-block px-2 py-1 rounded-full text-xs whitespace-nowrap {{ $badgeStatus[$row->status_pendaftaran] ?? $badgeNetral }}">{{ ucfirst(str_replace('_', ' ', $row->status_pendaftaran)) }}</span>
                    </td>
                    <td class="px-3 py-3 text-right whitespace-nowrap">
                        <a href="{{ route('admin.pendaftaran.show', $row->no_pendaftaran) }}" class="inline-flex items-center min-h-[44px] px-2 font-medium text-brand-primary hover:underline">Lihat Detail</a>
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('admin.pendaftaran.edit', $row->no_pendaftaran) }}" class="inline-flex items-center min-h-[44px] px-2 text-text-muted hover:text-brand-primary hover:underline">Ubah</a>
                            <form method="POST" action="{{ route('admin.pendaftaran.destroy', $row->no_pendaftaran) }}" class="inline"
                                  onsubmit="return confirm('Hapus pendaftar ini? Kursi akan dilepas bila sudah terpakai.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="ml-1 inline-flex min-h-[44px] items-center border-l border-border-default px-2 pl-3 text-[#B42318] hover:underline">Hapus</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="9" class="px-3 py-6 text-center text-text-muted">Belum ada data pendaftar untuk filter ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $pendaftaran->links() }}</div>
@endsection
