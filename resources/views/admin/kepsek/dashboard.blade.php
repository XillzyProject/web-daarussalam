@extends('admin.layouts.app')

@section('title', 'Dashboard Kepala Sekolah - RA Daarussalam')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-text-primary">Dashboard Kepala Sekolah</h1>
        <p class="mt-1 text-text-muted">Selamat datang, {{ auth()->user()->nama }}!</p>
    </div>

    @include('admin.partials.ppdb-stats')

    <div class="bg-surface-card rounded-lg shadow-sm border border-border-default p-5 sm:p-6">
        <h2 class="text-lg font-semibold text-text-primary mb-4">Menu Utama</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            @php($menu = [
                ['admin.pendaftaran.index', 'Data Pendaftar', 'Lihat dan setujui pendaftaran siswa'],
                // Ringkasan CMS bagi Kepala Sekolah bersifat baca saja; tulis ditolak server.
                ['kepsek.cms.prestasi-siswa', 'Prestasi Siswa', 'Lihat prestasi siswa'],
                ['kepsek.cms.berita-agenda', 'Berita & Agenda', 'Lihat berita dan agenda sekolah'],
                ['kepsek.cms.kurikulum-materi', 'Kurikulum & Ekstrakurikuler', 'Lihat kurikulum dan ekstrakurikuler'],
                ['kepsek.cms.fasilitas', 'Fasilitas Sekolah', 'Lihat data fasilitas'],
                ['kepsek.cms.profil-sekolah', 'Profil Sekolah', 'Lihat informasi profil sekolah'],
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
