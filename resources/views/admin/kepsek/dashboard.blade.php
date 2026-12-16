@extends('admin.layouts.app')

@section('title', 'Dashboard Kepala Sekolah - RA Daarussalam')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Dashboard Kepala Sekolah</h1>
        <p class="mt-1 text-gray-600">Selamat datang, {{ auth()->user()->nama }}!</p>
    </div>

    @include('admin.partials.ppdb-stats')

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">Diterima</dt>
                        <dd class="text-lg font-medium text-gray-900">{{ \App\Models\PendaftaranSiswa::where('status_pendaftaran', 'diterima')->count() }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">Total Siswa</dt>
                        <dd class="text-lg font-medium text-gray-900">{{ \App\Models\PendaftaranSiswa::where('status_pendaftaran', 'diterima')->count() }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="h-6 w-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">Prestasi Siswa</dt>
                        <dd class="text-lg font-medium text-gray-900">{{ \App\Models\PrestasiSiswa::count() }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="h-6 w-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                    </svg>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">Tahun Ajaran Aktif</dt>
                        <dd class="text-lg font-medium text-gray-900">{{ \App\Models\TahunAjaran::where('is_active', true)->first()?->nama_tahun ?? '-' }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Menu Utama</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <a href="{{ route('kepsek.cms.profil-sekolah') }}" class="p-4 border border-gray-200 rounded-lg hover:border-green-300 hover:bg-green-50 transition-colors">
                <h3 class="font-medium text-gray-900">Kelola Pendaftaran</h3>
                <p class="text-sm text-gray-500 mt-1">Setujui/tolak pendaftaran siswa</p>
            </a>
            <a href="{{ route('kepsek.cms.prestasi-siswa') }}" class="p-4 border border-gray-200 rounded-lg hover:border-green-300 hover:bg-green-50 transition-colors">
                <h3 class="font-medium text-gray-900">Prestasi Siswa</h3>
                <p class="text-sm text-gray-500 mt-1">Kelola prestasi siswa</p>
            </a>
            <a href="{{ route('kepsek.cms.berita-agenda') }}" class="p-4 border border-gray-200 rounded-lg hover:border-green-300 hover:bg-green-50 transition-colors">
                <h3 class="font-medium text-gray-900">Berita & Agenda</h3>
                <p class="text-sm text-gray-500 mt-1">Kelola berita dan agenda sekolah</p>
            </a>
            <a href="{{ route('kepsek.cms.kurikulum-materi') }}" class="p-4 border border-gray-200 rounded-lg hover:border-green-300 hover:bg-green-50 transition-colors">
                <h3 class="font-medium text-gray-900">Kurikulum & Ekstrakurikuler</h3>
                <p class="text-sm text-gray-500 mt-1">Kelola kurikulum dan ekstrakurikuler</p>
            </a>
            <a href="{{ route('kepsek.cms.fasilitas') }}" class="p-4 border border-gray-200 rounded-lg hover:border-green-300 hover:bg-green-50 transition-colors">
                <h3 class="font-medium text-gray-900">Fasilitas Sekolah</h3>
                <p class="text-sm text-gray-500 mt-1">Kelola data fasilitas</p>
            </a>
            <a href="{{ route('kepsek.cms.profil-sekolah') }}" class="p-4 border border-gray-200 rounded-lg hover:border-green-300 hover:bg-green-50 transition-colors">
                <h3 class="font-medium text-gray-900">Profil Sekolah</h3>
                <p class="text-sm text-gray-500 mt-1">Lihat informasi profil sekolah</p>
            </a>
        </div>
    </div>
</div>
@endsection
