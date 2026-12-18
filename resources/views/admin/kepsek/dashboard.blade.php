@extends('admin.layouts.app')

@section('title', 'Dashboard Kepala Sekolah - RA Daarussalam')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-text-primary">Dashboard Kepala Sekolah</h1>
        <p class="mt-1 text-text-muted">Selamat datang, {{ auth()->user()->nama }}!</p>
    </div>

    @include('admin.partials.ppdb-stats')

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @php($kartu = [
            ['Diterima', \App\Models\PendaftaranSiswa::where('status_pendaftaran', 'diterima')->count(), 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
            ['Total Siswa', \App\Models\PendaftaranSiswa::where('status_pendaftaran', 'diterima')->count(), 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z'],
            ['Prestasi Siswa', \App\Models\PrestasiSiswa::count(), 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
            ['Tahun Ajaran Aktif', \App\Models\TahunAjaran::where('is_active', true)->first()?->nama_tahun ?? '-', 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4'],
        ])
        @foreach ($kartu as [$label, $nilai, $path])
            <div class="bg-surface-card p-5 rounded-lg shadow-sm border border-border-default flex items-center gap-4">
                <div class="w-10 h-10 shrink-0 rounded-lg bg-brand-tint text-brand-primary flex items-center justify-center">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $path }}"></path>
                    </svg>
                </div>
                <dl>
                    <dt class="text-sm font-medium text-text-muted">{{ $label }}</dt>
                    <dd class="text-lg font-semibold text-text-primary">{{ $nilai }}</dd>
                </dl>
            </div>
        @endforeach
    </div>

    <div class="bg-surface-card rounded-lg shadow-sm border border-border-default p-5 sm:p-6">
        <h2 class="text-lg font-semibold text-text-primary mb-4">Menu Utama</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @php($menu = [
                ['kepsek.cms.profil-sekolah', 'Kelola Pendaftaran', 'Setujui/tolak pendaftaran siswa'],
                ['kepsek.cms.prestasi-siswa', 'Prestasi Siswa', 'Kelola prestasi siswa'],
                ['kepsek.cms.berita-agenda', 'Berita & Agenda', 'Kelola berita dan agenda sekolah'],
                ['kepsek.cms.kurikulum-materi', 'Kurikulum & Ekstrakurikuler', 'Kelola kurikulum dan ekstrakurikuler'],
                ['kepsek.cms.fasilitas', 'Fasilitas Sekolah', 'Kelola data fasilitas'],
                ['kepsek.cms.profil-sekolah', 'Profil Sekolah', 'Lihat informasi profil sekolah'],
            ])
            @foreach ($menu as [$rute, $judul, $ket])
                <a href="{{ route($rute) }}" class="p-4 border border-border-default rounded-lg hover:border-brand-primary hover:bg-brand-tint transition-colors">
                    <h3 class="font-medium text-text-primary">{{ $judul }}</h3>
                    <p class="text-sm text-text-muted mt-1">{{ $ket }}</p>
                </a>
            @endforeach
        </div>
    </div>
</div>
@endsection
