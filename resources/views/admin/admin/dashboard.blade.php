@extends('admin.layouts.app')

@section('title', 'Dashboard Operator TU - RA Daarussalam')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-text-primary">Dashboard Operator TU</h1>
        <p class="mt-1 text-text-muted">Selamat datang, {{ auth()->user()->nama }}!</p>
    </div>

    @include('admin.partials.ppdb-stats')

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @php($kartu = [
            ['Total Pendaftar', \App\Models\PendaftaranSiswa::count(), 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z'],
            ['Terverifikasi', \App\Models\PendaftaranSiswa::where('status_pendaftaran', 'terverifikasi')->count(), 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
            ['Menunggu Verifikasi', \App\Models\PendaftaranSiswa::where('status_pendaftaran', 'menunggu_verifikasi')->count(), 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
            ['Ditolak', \App\Models\PendaftaranSiswa::where('status_pendaftaran', 'ditolak')->count(), 'M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z'],
        ])
        @foreach ($kartu as [$label, $jumlah, $path])
            <div class="bg-surface-card p-5 rounded-lg shadow-sm border border-border-default flex items-center gap-4">
                <div class="w-10 h-10 shrink-0 rounded-lg bg-brand-tint text-brand-primary flex items-center justify-center">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $path }}"></path>
                    </svg>
                </div>
                <dl>
                    <dt class="text-sm font-medium text-text-muted">{{ $label }}</dt>
                    <dd class="text-lg font-semibold text-text-primary">{{ $jumlah }}</dd>
                </dl>
            </div>
        @endforeach
    </div>

    <div class="bg-surface-card rounded-lg shadow-sm border border-border-default p-5 sm:p-6">
        <h2 class="text-lg font-semibold text-text-primary mb-4">Menu Utama</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @php($menu = [
                ['admin.tahun-ajaran.index', 'Kelola Pendaftaran', 'Verifikasi dan kelola data pendaftar'],
                ['admin.pembayaran.index', 'Kelola Pembayaran', 'Konfirmasi dan catat pembayaran'],
                ['admin.tahun-ajaran.index', 'Tahun Ajaran & Gelombang', 'Atur tahun ajaran dan gelombang PPDB'],
                ['admin.guru.index', 'Kelola Guru', 'Data guru dan staf sekolah'],
                ['admin.berita-agenda.index', 'Berita & Agenda', 'Kelola berita dan agenda sekolah'],
                ['admin.profil-sekolah.edit', 'Profil Sekolah', 'Ubah informasi profil sekolah'],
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
