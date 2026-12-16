@extends('admin.layouts.app')

@section('title', 'Daftar Pendaftar PPDB')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Daftar Pendaftar</h1>
    <div class="flex items-center space-x-2">
        <a href="{{ route('admin.tahun-ajaran.pendaftaran.list.pdf', array_merge(['tahun_ajaran' => ($filters['tahun_ajaran_id'] ?? optional($daftarTahun->first())->id)], $filters)) }}"
           class="px-3 py-2 text-sm bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Ekspor PDF</a>
        <a href="{{ route('admin.tahun-ajaran.pendaftaran.list.excel', array_merge(['tahun_ajaran' => ($filters['tahun_ajaran_id'] ?? optional($daftarTahun->first())->id)], $filters)) }}"
           class="px-3 py-2 text-sm bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Ekspor Excel</a>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('admin.pendaftaran.create') }}" class="px-4 py-2 text-sm bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">+ Tambah Luring</a>
        @endif
    </div>
</div>

@if (session('success'))
    <div class="mb-4 p-3 bg-green-50 border border-green-200 rounded-lg text-green-800">{{ session('success') }}</div>
@endif

<form method="GET" action="{{ route('admin.pendaftaran.index') }}" class="mb-4 grid grid-cols-2 md:grid-cols-4 gap-3 bg-white p-4 rounded-lg shadow-sm">
    <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Nama / No. Pendaftaran / NIK"
           class="col-span-2 px-3 py-2 border border-gray-300 rounded-lg">
    <select name="tahun_ajaran_id" class="px-3 py-2 border border-gray-300 rounded-lg">
        <option value="">Semua tahun ajaran</option>
        @foreach ($daftarTahun as $tahun)
            <option value="{{ $tahun->id }}" @selected(($filters['tahun_ajaran_id'] ?? '') == $tahun->id)>{{ $tahun->nama_tahun }}</option>
        @endforeach
    </select>
    <select name="gelombang_id" class="px-3 py-2 border border-gray-300 rounded-lg">
        <option value="">Semua gelombang</option>
        @foreach ($daftarGelombang as $gelombang)
            <option value="{{ $gelombang->id }}" @selected(($filters['gelombang_id'] ?? '') == $gelombang->id)>{{ $gelombang->nama_gelombang }}</option>
        @endforeach
    </select>
    <select name="kelas" class="px-3 py-2 border border-gray-300 rounded-lg">
        <option value="">Semua kelas</option>
        <option value="A" @selected(($filters['kelas'] ?? '') === 'A')>Kelas A</option>
        <option value="B" @selected(($filters['kelas'] ?? '') === 'B')>Kelas B</option>
    </select>
    <select name="jalur_daftar" class="px-3 py-2 border border-gray-300 rounded-lg">
        <option value="">Semua jalur</option>
        <option value="online" @selected(($filters['jalur_daftar'] ?? '') === 'online')>Online</option>
        <option value="offline" @selected(($filters['jalur_daftar'] ?? '') === 'offline')>Offline</option>
    </select>
    <select name="status_berkas" class="px-3 py-2 border border-gray-300 rounded-lg">
        <option value="">Semua status berkas</option>
        <option value="belum_dicek" @selected(($filters['status_berkas'] ?? '') === 'belum_dicek')>Belum dicek</option>
        <option value="kurang_berkas" @selected(($filters['status_berkas'] ?? '') === 'kurang_berkas')>Kurang berkas</option>
        <option value="lengkap" @selected(($filters['status_berkas'] ?? '') === 'lengkap')>Lengkap</option>
    </select>
    <select name="status" class="px-3 py-2 border border-gray-300 rounded-lg">
        <option value="">Semua status pendaftaran</option>
        <option value="menunggu_verifikasi" @selected(($filters['status'] ?? '') === 'menunggu_verifikasi')>Menunggu verifikasi</option>
        <option value="terverifikasi" @selected(($filters['status'] ?? '') === 'terverifikasi')>Terverifikasi</option>
        <option value="diterima" @selected(($filters['status'] ?? '') === 'diterima')>Diterima</option>
        <option value="ditolak" @selected(($filters['status'] ?? '') === 'ditolak')>Ditolak</option>
    </select>
    <div class="col-span-2 md:col-span-4 flex space-x-2">
        <button type="submit" class="px-4 py-2 text-sm bg-gray-800 text-white rounded-lg hover:bg-gray-900">Terapkan filter</button>
        <a href="{{ route('admin.pendaftaran.index') }}" class="px-4 py-2 text-sm bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Reset</a>
    </div>
</form>

<div class="bg-white rounded-lg shadow-sm overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead class="bg-gray-50 text-gray-600">
            <tr>
                <th class="px-3 py-2 text-left">No. Pendaftaran</th>
                <th class="px-3 py-2 text-left">Nama</th>
                <th class="px-3 py-2 text-left">NIK</th>
                <th class="px-3 py-2 text-center">Kelas</th>
                <th class="px-3 py-2 text-left">Gelombang</th>
                <th class="px-3 py-2 text-center">Jalur</th>
                <th class="px-3 py-2 text-center">Berkas</th>
                <th class="px-3 py-2 text-center">Status</th>
                <th class="px-3 py-2 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse ($pendaftaran as $row)
                <tr class="hover:bg-gray-50">
                    <td class="px-3 py-2 font-mono text-xs">{{ $row->no_pendaftaran }}</td>
                    <td class="px-3 py-2">{{ $row->nama_lengkap }}</td>
                    <td class="px-3 py-2 font-mono text-xs">{{ $row->nik_anak }}</td>
                    <td class="px-3 py-2 text-center">{{ $row->kelompok_belajar }}</td>
                    <td class="px-3 py-2">{{ optional($row->gelombang)->nama_gelombang }}</td>
                    <td class="px-3 py-2 text-center">{{ $row->jalur_daftar }}</td>
                    <td class="px-3 py-2 text-center">{{ $row->status_berkas }}</td>
                    <td class="px-3 py-2 text-center">{{ $row->status_pendaftaran }}</td>
                    <td class="px-3 py-2 text-center whitespace-nowrap">
                        <a href="{{ route('admin.pendaftaran.show', $row->no_pendaftaran) }}" class="text-indigo-600 hover:underline">Rincian</a>
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('admin.pendaftaran.edit', $row->no_pendaftaran) }}" class="ml-2 text-gray-600 hover:underline">Ubah</a>
                            <form method="POST" action="{{ route('admin.pendaftaran.destroy', $row->no_pendaftaran) }}" class="inline"
                                  onsubmit="return confirm('Hapus pendaftar ini? Kursi akan dilepas bila sudah terpakai.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="ml-2 text-red-600 hover:underline">Hapus</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="9" class="px-3 py-6 text-center text-gray-500">Belum ada data pendaftar untuk filter ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $pendaftaran->links() }}</div>
@endsection
