@extends('admin.layouts.app')

@section('title', 'Daftar Pendaftar PPDB')

@section('content')
@php
    $isAdmin = auth()->user()->isAdmin();

    $labelBerkas = ['belum_dicek' => 'Belum dicek', 'kurang_berkas' => 'Kurang berkas', 'lengkap' => 'Lengkap'];
    $badgeBerkas = [
        'belum_dicek' => 'bg-brand-tint text-text-primary',
        'kurang_berkas' => 'bg-status-warning-bg text-status-warning',
        'lengkap' => 'bg-status-success-bg text-status-success',
    ];
    $labelBayar = ['belum_bayar' => 'Belum bayar', 'cicilan' => 'Cicilan', 'lunas' => 'Lunas'];
    $badgeBayar = [
        'belum_bayar' => 'bg-status-error-bg text-status-error',
        'cicilan' => 'bg-status-warning-bg text-status-warning',
        'lunas' => 'bg-status-success-bg text-status-success',
    ];
    $labelStatus = [
        'menunggu_verifikasi' => 'Menunggu verifikasi',
        'terverifikasi' => 'Terverifikasi',
        'diterima' => 'Diterima',
        'ditolak' => 'Ditolak',
    ];
    $badgeStatus = [
        'menunggu_verifikasi' => 'bg-status-warning-bg text-status-warning',
        'terverifikasi' => 'bg-status-info-bg text-status-info',
        'diterima' => 'bg-status-success-bg text-status-success',
        'ditolak' => 'bg-status-error-bg text-status-error',
    ];
    $badgeNetral = 'bg-brand-tint text-text-primary';

    $kelasInput = 'min-h-[44px] w-full rounded-md border border-border-control bg-surface-card px-3.5 py-2 text-sm text-text-primary placeholder:text-text-muted focus:border-brand-primary focus:outline-none focus:ring-2 focus:ring-brand-primary/25';
    $badge = 'inline-flex items-center whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-semibold';
@endphp

<div class="flex flex-col gap-5 lg:gap-6">

    {{-- Tajuk & aksi utama --}}
    <header class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
        <div class="flex flex-col gap-1">
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="text-2xl font-bold tracking-tight text-text-primary">Daftar Pendaftar</h1>
                @unless ($isAdmin)
                    <span class="inline-flex items-center rounded-full border border-accent-rose bg-brand-tint px-2.5 py-1 text-xs font-semibold text-brand-primary">Akses Pimpinan</span>
                @endunless
            </div>
            <p class="text-sm text-text-muted">
                @if ($isAdmin)
                    Kelola data pendaftar, status berkas, dan pembayaran PPDB.
                @else
                    Mode baca: telusuri data pendaftar dan buka detail untuk pengesahan.
                @endif
            </p>
        </div>

        <div class="flex flex-col gap-2 sm:flex-row sm:flex-wrap sm:items-center lg:justify-end">
            @if ($isAdmin)
                <a href="{{ route('admin.pendaftaran.create') }}" class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-md bg-brand-primary px-5 py-2 text-sm font-semibold text-white transition-colors hover:bg-brand-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary focus-visible:ring-offset-2">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14" /></svg>
                    <span>Input Pendaftar Luring</span>
                </a>
            @endif
            <a href="{{ route('admin.tahun-ajaran.pendaftaran.list.pdf', array_merge(['tahun_ajaran' => $filters['tahun_ajaran_id'] ?? optional($daftarTahun->first())->id], $filters)) }}"
               class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-md border border-border-control bg-surface-card px-4 py-2 text-sm font-medium text-text-primary transition-colors hover:bg-brand-tint focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 3.5h7l4 4V20H7zM14 3.5V8h4M9.5 13h5M9.5 16h5" /></svg>
                <span>Ekspor PDF</span>
            </a>
            <a href="{{ route('admin.tahun-ajaran.pendaftaran.list.excel', array_merge(['tahun_ajaran' => $filters['tahun_ajaran_id'] ?? optional($daftarTahun->first())->id], $filters)) }}"
               class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-md border border-border-control bg-surface-card px-4 py-2 text-sm font-medium text-text-primary transition-colors hover:bg-brand-tint focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="4" width="16" height="16" rx="2" /><path d="M4 10h16M10 10v10" /></svg>
                <span>Ekspor Excel</span>
            </a>
        </div>
    </header>

    {{-- Filter bar responsif --}}
    <form method="GET" action="{{ route('admin.pendaftaran.index') }}" aria-label="Filter data pendaftar" class="grid grid-cols-1 gap-3 rounded-lg border border-border-default bg-surface-card p-4 sm:grid-cols-2 lg:grid-cols-4 lg:p-5">
        <div class="sm:col-span-2">
            <label for="filter-q" class="sr-only">Cari nama, nomor pendaftaran, atau NIK</label>
            <input id="filter-q" type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari Token, Nama Anak, atau NIK..." aria-label="Cari nama, nomor pendaftaran, atau NIK" class="{{ $kelasInput }}">
        </div>

        <div>
            <label for="filter-tahun" class="sr-only">Tahun ajaran</label>
            <select id="filter-tahun" name="tahun_ajaran_id" aria-label="Filter tahun ajaran" class="{{ $kelasInput }}">
                <option value="">Semua tahun ajaran</option>
                @foreach ($daftarTahun as $tahun)
                    <option value="{{ $tahun->id }}" @selected(($filters['tahun_ajaran_id'] ?? '') == $tahun->id)>{{ $tahun->nama_tahun }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="filter-gelombang" class="sr-only">Gelombang</label>
            <select id="filter-gelombang" name="gelombang_id" aria-label="Filter gelombang" class="{{ $kelasInput }}">
                <option value="">Semua gelombang</option>
                @foreach ($daftarGelombang as $gelombang)
                    <option value="{{ $gelombang->id }}" @selected(($filters['gelombang_id'] ?? '') == $gelombang->id)>{{ $gelombang->nama_gelombang }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="filter-kelas" class="sr-only">Kelas</label>
            <select id="filter-kelas" name="kelas" aria-label="Filter kelas" class="{{ $kelasInput }}">
                <option value="">Semua kelas</option>
                <option value="A" @selected(($filters['kelas'] ?? '') === 'A')>Kelompok A</option>
                <option value="B" @selected(($filters['kelas'] ?? '') === 'B')>Kelompok B</option>
            </select>
        </div>

        <div>
            <label for="filter-jalur" class="sr-only">Jalur</label>
            <select id="filter-jalur" name="jalur_daftar" aria-label="Filter jalur pendaftaran" class="{{ $kelasInput }}">
                <option value="">Semua jalur</option>
                <option value="online" @selected(($filters['jalur_daftar'] ?? '') === 'online')>Online</option>
                <option value="offline" @selected(($filters['jalur_daftar'] ?? '') === 'offline')>Offline</option>
            </select>
        </div>

        <div>
            <label for="filter-berkas" class="sr-only">Status berkas</label>
            <select id="filter-berkas" name="status_berkas" aria-label="Filter status berkas" class="{{ $kelasInput }}">
                <option value="">Semua status berkas</option>
                <option value="belum_dicek" @selected(($filters['status_berkas'] ?? '') === 'belum_dicek')>Belum dicek</option>
                <option value="kurang_berkas" @selected(($filters['status_berkas'] ?? '') === 'kurang_berkas')>Kurang berkas</option>
                <option value="lengkap" @selected(($filters['status_berkas'] ?? '') === 'lengkap')>Lengkap</option>
            </select>
        </div>

        <div>
            <label for="filter-status" class="sr-only">Status pendaftaran</label>
            <select id="filter-status" name="status" aria-label="Filter status pendaftaran" class="{{ $kelasInput }}">
                <option value="">Semua status pendaftaran</option>
                <option value="menunggu_verifikasi" @selected(($filters['status'] ?? '') === 'menunggu_verifikasi')>Menunggu verifikasi</option>
                <option value="terverifikasi" @selected(($filters['status'] ?? '') === 'terverifikasi')>Terverifikasi</option>
                <option value="diterima" @selected(($filters['status'] ?? '') === 'diterima')>Diterima</option>
                <option value="ditolak" @selected(($filters['status'] ?? '') === 'ditolak')>Ditolak</option>
            </select>
        </div>

        <div class="flex flex-col gap-2 sm:col-span-2 sm:flex-row lg:col-span-4">
            <button type="submit" class="inline-flex min-h-[44px] items-center justify-center rounded-md bg-brand-primary px-5 py-2 text-sm font-semibold text-white transition-colors hover:bg-brand-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary focus-visible:ring-offset-2">Terapkan filter</button>
            <a href="{{ route('admin.pendaftaran.index') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-md border border-accent-rose bg-brand-tint px-4 py-2 text-sm font-medium text-brand-primary transition-colors hover:bg-border-default focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary">Reset</a>
        </div>
    </form>

    {{-- Tabel pendaftar --}}
    <section aria-label="Tabel data pendaftar" class="overflow-hidden rounded-lg border border-border-default bg-surface-card">
        <div class="overflow-x-auto">
            <table class="min-w-[920px] w-full border-collapse text-left text-sm">
                <caption class="sr-only">Data pendaftar PPDB beserta status berkas, pembayaran, dan pendaftaran</caption>
                <thead class="border-b border-border-default bg-brand-tint">
                    <tr>
                        <th scope="col" class="px-4 py-3.5 text-xs font-semibold uppercase tracking-wider text-brand-primary">Token &amp; Gelombang</th>
                        <th scope="col" class="px-4 py-3.5 text-xs font-semibold uppercase tracking-wider text-brand-primary">Nama Anak &amp; NIK</th>
                        <th scope="col" class="px-4 py-3.5 text-xs font-semibold uppercase tracking-wider text-brand-primary">Kelas</th>
                        <th scope="col" class="px-4 py-3.5 text-xs font-semibold uppercase tracking-wider text-brand-primary">Jalur</th>
                        <th scope="col" class="px-4 py-3.5 text-xs font-semibold uppercase tracking-wider text-brand-primary">Berkas</th>
                        <th scope="col" class="px-4 py-3.5 text-xs font-semibold uppercase tracking-wider text-brand-primary">Bayar</th>
                        <th scope="col" class="px-4 py-3.5 text-xs font-semibold uppercase tracking-wider text-brand-primary">Status</th>
                        <th scope="col" class="px-4 py-3.5 text-right text-xs font-semibold uppercase tracking-wider text-brand-primary">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-default bg-surface-card">
                    @forelse ($pendaftaran as $row)
                        <tr class="transition-colors hover:bg-surface-canvas motion-reduce:transition-none">
                            <td class="px-4 py-3.5 align-top">
                                <div class="whitespace-nowrap font-mono text-xs font-semibold tabular-nums text-brand-primary">{{ $row->no_pendaftaran }}</div>
                                <div class="mt-0.5 whitespace-nowrap text-xs tabular-nums text-text-muted">{{ optional($row->gelombang)->nama_gelombang ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-3.5 align-top">
                                <div class="font-semibold text-text-primary">{{ $row->nama_lengkap }}</div>
                                <div class="mt-0.5 font-mono text-xs tabular-nums text-text-muted">{{ $row->nik_anak }}</div>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3.5 align-top text-text-primary">
                                {{ in_array($row->kelompok_belajar, ['A', 'B'], true) ? 'Kelompok '.$row->kelompok_belajar : $row->kelompok_belajar }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3.5 align-top text-text-primary">{{ ucfirst($row->jalur_daftar) }}</td>
                            <td class="whitespace-nowrap px-4 py-3.5 align-top">
                                <span class="{{ $badge }} {{ $badgeBerkas[$row->status_berkas] ?? $badgeNetral }}">{{ $labelBerkas[$row->status_berkas] ?? ucfirst(str_replace('_', ' ', $row->status_berkas)) }}</span>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3.5 align-top">
                                @php($bayar = $row->status_bayar)
                                <span class="{{ $badge }} {{ $badgeBayar[$bayar] ?? $badgeNetral }}">{{ $labelBayar[$bayar] ?? ucfirst(str_replace('_', ' ', $bayar)) }}</span>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3.5 align-top">
                                <span class="{{ $badge }} {{ $badgeStatus[$row->status_pendaftaran] ?? $badgeNetral }}">{{ $labelStatus[$row->status_pendaftaran] ?? ucfirst(str_replace('_', ' ', $row->status_pendaftaran)) }}</span>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3.5 text-right align-top">
                                <a href="{{ route('admin.pendaftaran.show', $row->no_pendaftaran) }}" class="inline-flex min-h-[44px] items-center rounded-md px-2 text-sm font-semibold text-brand-primary underline underline-offset-4 hover:text-brand-hover hover:no-underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary">Lihat Detail</a>
                                @if ($isAdmin)
                                    <a href="{{ route('admin.pendaftaran.edit', $row->no_pendaftaran) }}" class="inline-flex min-h-[44px] items-center rounded-md px-2 text-sm text-text-muted hover:text-brand-primary hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary">Ubah</a>
                                    <form method="POST" action="{{ route('admin.pendaftaran.destroy', $row->no_pendaftaran) }}" class="inline"
                                          onsubmit="return confirm('Hapus pendaftar ini? Kursi akan dilepas bila sudah terpakai.')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="ml-1 inline-flex min-h-[44px] items-center rounded-md border-l border-border-default px-2 pl-3 text-sm text-status-error hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-10 text-center text-text-muted">Belum ada data pendaftar untuk filter ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{ $pendaftaran->links('admin.partials.pagination') }}
</div>
@endsection
