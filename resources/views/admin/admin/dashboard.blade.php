@extends('admin.layouts.app')

@section('title', 'Dashboard Operator TU - RA Daarussalam')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Dashboard Operator TU</h1>
        <p class="mt-1 text-gray-600">Selamat datang, {{ auth()->user()->nama }}!</p>
    </div>

    @include('admin.partials.ppdb-stats')

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="h-6 w-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                    </svg>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">Total Pendaftar</dt>
                        <dd class="text-lg font-medium text-gray-900">{{ \App\Models\PendaftaranSiswa::count() }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">Terverifikasi</dt>
                        <dd class="text-lg font-medium text-gray-900">{{ \App\Models\PendaftaranSiswa::where('status_pendaftaran', 'terverifikasi')->count() }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="h-6 w-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">Menunggu Verifikasi</dt>
                        <dd class="text-lg font-medium text-gray-900">{{ \App\Models\PendaftaranSiswa::where('status_pendaftaran', 'menunggu_verifikasi')->count() }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">Ditolak</dt>
                        <dd class="text-lg font-medium text-gray-900">{{ \App\Models\PendaftaranSiswa::where('status_pendaftaran', 'ditolak')->count() }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Menu Utama</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <a href="{{ route('admin.tahun-ajaran.index') }}" class="p-4 border border-gray-200 rounded-lg hover:border-indigo-300 hover:bg-indigo-50 transition-colors">
                <h3 class="font-medium text-gray-900">Kelola Pendaftaran</h3>
                <p class="text-sm text-gray-500 mt-1">Verifikasi dan kelola data pendaftar</p>
            </a>
            <a href="{{ route('admin.pembayaran.index') }}" class="p-4 border border-gray-200 rounded-lg hover:border-indigo-300 hover:bg-indigo-50 transition-colors">
                <h3 class="font-medium text-gray-900">Kelola Pembayaran</h3>
                <p class="text-sm text-gray-500 mt-1">Konfirmasi dan catat pembayaran</p>
            </a>
            <a href="{{ route('admin.tahun-ajaran.index') }}" class="p-4 border border-gray-200 rounded-lg hover:border-indigo-300 hover:bg-indigo-50 transition-colors">
                <h3 class="font-medium text-gray-900">Tahun Ajaran & Gelombang</h3>
                <p class="text-sm text-gray-500 mt-1">Atur tahun ajaran dan gelombang PPDB</p>
            </a>
            <a href="{{ route('admin.guru.index') }}" class="p-4 border border-gray-200 rounded-lg hover:border-indigo-300 hover:bg-indigo-50 transition-colors">
                <h3 class="font-medium text-gray-900">Kelola Guru</h3>
                <p class="text-sm text-gray-500 mt-1">Data guru dan staf sekolah</p>
            </a>
            <a href="{{ route('admin.berita-agenda.index') }}" class="p-4 border border-gray-200 rounded-lg hover:border-indigo-300 hover:bg-indigo-50 transition-colors">
                <h3 class="font-medium text-gray-900">Berita & Agenda</h3>
                <p class="text-sm text-gray-500 mt-1">Kelola berita dan agenda sekolah</p>
            </a>
            <a href="{{ route('admin.profil-sekolah.edit') }}" class="p-4 border border-gray-200 rounded-lg hover:border-indigo-300 hover:bg-indigo-50 transition-colors">
                <h3 class="font-medium text-gray-900">Profil Sekolah</h3>
                <p class="text-sm text-gray-500 mt-1">Ubah informasi profil sekolah</p>
            </a>
        </div>
    </div>
</div>
@endsection
