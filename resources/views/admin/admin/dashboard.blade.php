@extends('admin.layouts.app')

@section('title', 'Dashboard Operator TU - RA Daarussalam')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-text-primary">Dashboard Operator TU</h1>
        <p class="mt-1 text-text-muted">Selamat datang, {{ auth()->user()->nama }}!</p>
    </div>

    @include('admin.partials.ppdb-stats')

    <div class="bg-surface-card rounded-lg shadow-sm border border-border-default p-5 sm:p-6">
        <h2 class="text-lg font-semibold text-text-primary mb-4">Menu Utama</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            @php($menu = [
                // Pembayaran dicatat dan diverifikasi dari rincian pendaftar, bukan halaman tahun ajaran.
                ['admin.pendaftaran.index', 'Kelola Pendaftaran', 'Verifikasi dan kelola data pendaftar'],
                ['admin.pembayaran.rekap', 'Kelola Pembayaran', 'Konfirmasi dan catat pembayaran'],
                ['admin.tahun-ajaran.index', 'Tahun Ajaran & Gelombang', 'Atur tahun ajaran dan gelombang PPDB'],
                ['admin.guru.index', 'Kelola Guru', 'Data guru dan staf sekolah'],
                ['admin.kurikulum-materi.index', 'Kurikulum & Program', 'Materi kurikulum, program harian, ekstrakurikuler'],
                ['admin.fasilitas.index', 'Fasilitas', 'Data sarana dan prasarana sekolah'],
                ['admin.berita-agenda.index', 'Berita & Agenda', 'Kelola berita dan agenda sekolah'],
                ['admin.prestasi-siswa.index', 'Prestasi Siswa', 'Kelola prestasi siswa'],
                ['admin.profil-sekolah.edit', 'Profil Sekolah', 'Ubah informasi profil sekolah'],
            ])
            @foreach ($menu as [$rute, $judul, $ket])
                <a href="{{ route($rute) }}" class="block min-h-[44px] p-4 border border-border-default rounded-lg hover:border-brand-primary hover:bg-brand-tint transition-colors motion-reduce:transition-none">
                    <h3 class="font-medium text-text-primary">{{ $judul }}</h3>
                    <p class="text-sm text-text-muted mt-1">{{ $ket }}</p>
                </a>
            @endforeach
        </div>
    </div>
</div>
@endsection
