@extends('admin.layouts.app')

@section('title', 'Rincian Pendaftar')

@section('content')
@php($isAdmin = auth()->user()->isAdmin())
<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <div>
        <div class="flex flex-wrap items-center gap-3">
            <h1 class="text-2xl font-bold text-text-primary">{{ $pendaftaran->nama_lengkap }}</h1>
            @unless ($isAdmin)
                <span class="px-2.5 py-1 text-xs font-medium rounded-full bg-brand-tint text-brand-primary border border-accent-rose">Akses Pimpinan</span>
            @endunless
        </div>
        <p class="text-sm text-gray-500 font-mono">{{ $pendaftaran->no_pendaftaran }} · {{ optional($pendaftaran->tahunAjaran)->nama_tahun }} · {{ optional($pendaftaran->gelombang)->nama_gelombang }}</p>
    </div>
    <div class="flex items-center space-x-2">
        <a href="{{ route('admin.tahun-ajaran.pendaftaran.pdf', [$pendaftaran->tahun_ajaran_id, $pendaftaran->no_pendaftaran]) }}"
           class="px-3 py-2 text-sm bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Unduh PDF</a>
        @if ($isAdmin)
            <a href="{{ route('admin.pendaftaran.edit', $pendaftaran->no_pendaftaran) }}" class="px-3 py-2 text-sm bg-gray-800 text-white rounded-lg hover:bg-gray-900">Ubah data</a>
        @endif
        <a href="{{ route('admin.pendaftaran.index') }}" class="px-3 py-2 text-sm bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Kembali</a>
    </div>
</div>

@if (session('success'))
    <div class="mb-4 p-3 bg-green-50 border border-green-200 rounded-lg text-green-800">{{ session('success') }}</div>
@endif
@if ($errors->any())
    <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg text-red-700">
        <ul class="list-disc pl-5 text-sm">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <section class="bg-white p-6 rounded-lg shadow-sm">
            <h2 class="text-sm font-semibold text-gray-700 mb-3">Data anak</h2>
            <dl class="grid grid-cols-2 gap-3 text-sm">
                <div><dt class="text-gray-500">NIK</dt><dd class="font-mono">{{ $pendaftaran->nik_anak }}</dd></div>
                <div><dt class="text-gray-500">Nama panggilan</dt><dd>{{ $pendaftaran->nama_panggilan }}</dd></div>
                <div><dt class="text-gray-500">Tempat / tanggal lahir</dt><dd>{{ $pendaftaran->tempat_lahir }}, {{ optional($pendaftaran->tanggal_lahir)->format('d-m-Y') }}</dd></div>
                <div><dt class="text-gray-500">Jenis kelamin</dt><dd>{{ $pendaftaran->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</dd></div>
                <div><dt class="text-gray-500">Kelas</dt><dd>{{ $pendaftaran->kelompok_belajar }}</dd></div>
                <div><dt class="text-gray-500">Jalur daftar</dt><dd>{{ $pendaftaran->jalur_daftar }}</dd></div>
                <div><dt class="text-gray-500">Ukuran seragam</dt><dd>{{ $pendaftaran->ukuran_seragam }}</dd></div>
                <div><dt class="text-gray-500">No. akta lahir</dt><dd>{{ $pendaftaran->no_akta_lahir }}</dd></div>
                <div class="col-span-2"><dt class="text-gray-500">Alamat</dt><dd>{{ $pendaftaran->alamat_lengkap }}</dd></div>
            </dl>
        </section>

        <section class="bg-white p-6 rounded-lg shadow-sm">
            <h2 class="text-sm font-semibold text-gray-700 mb-3">Data orang tua</h2>
            @if ($pendaftaran->orangTua)
                <dl class="grid grid-cols-2 gap-3 text-sm">
                    <div><dt class="text-gray-500">No. KK</dt><dd class="font-mono">{{ $pendaftaran->orangTua->no_kk }}</dd></div>
                    <div><dt class="text-gray-500">No. HP / WA</dt><dd>{{ $pendaftaran->orangTua->no_hp_wa }}</dd></div>
                    <div><dt class="text-gray-500">Ayah</dt><dd>{{ $pendaftaran->orangTua->nama_ayah }} · {{ $pendaftaran->orangTua->pekerjaan_ayah }}</dd></div>
                    <div><dt class="text-gray-500">NIK ayah</dt><dd class="font-mono">{{ $pendaftaran->orangTua->nik_ayah }}</dd></div>
                    <div><dt class="text-gray-500">Ibu</dt><dd>{{ $pendaftaran->orangTua->nama_ibu }} · {{ $pendaftaran->orangTua->pekerjaan_ibu }}</dd></div>
                    <div><dt class="text-gray-500">NIK ibu</dt><dd class="font-mono">{{ $pendaftaran->orangTua->nik_ibu }}</dd></div>
                </dl>
            @else
                <p class="text-sm text-gray-500">Data orang tua belum ada.</p>
            @endif
        </section>

        <section class="bg-white p-6 rounded-lg shadow-sm">
            <h2 class="text-sm font-semibold text-gray-700 mb-3">Riwayat pembayaran</h2>
            <table class="min-w-full text-sm">
                <thead class="text-gray-500 text-left">
                    <tr><th class="py-1">Kategori</th><th class="py-1">Tahap</th><th class="py-1">Nominal</th><th class="py-1">Metode</th><th class="py-1">Tanggal</th><th class="py-1">Dicatat oleh</th></tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($pendaftaran->pembayaran->sortBy('tahap_ke') as $bayar)
                        <tr>
                            <td class="py-1">{{ $bayar->kategori_pembayaran }}</td>
                            <td class="py-1">{{ $bayar->tahap_ke }}</td>
                            <td class="py-1">Rp{{ number_format($bayar->nominal, 0, ',', '.') }}</td>
                            <td class="py-1">{{ $bayar->metode_bayar }}</td>
                            <td class="py-1">{{ optional($bayar->tanggal_bayar)->format('d-m-Y') }}</td>
                            <td class="py-1">{{ optional($bayar->user)->nama }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-2 text-gray-500">Belum ada pembayaran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </div>

    <div class="space-y-6">
        <section class="bg-white p-6 rounded-lg shadow-sm text-sm">
            <h2 class="text-sm font-semibold text-gray-700 mb-3">Ringkasan</h2>
            <dl class="space-y-2">
                <div class="flex justify-between"><dt class="text-gray-500">Status pendaftaran</dt><dd class="font-medium">{{ $pendaftaran->status_pendaftaran }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Status berkas</dt><dd class="font-medium">{{ $pendaftaran->status_berkas }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Total biaya</dt><dd>Rp{{ number_format(optional($pendaftaran->tahunAjaran)->total_biaya ?? 0, 0, ',', '.') }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Sudah dibayar</dt><dd>Rp{{ number_format($totalDibayar, 0, ',', '.') }}</dd></div>
                <div class="flex justify-between font-semibold"><dt>Sisa tagihan</dt><dd>Rp{{ number_format($sisaTagihan, 0, ',', '.') }}</dd></div>
            </dl>
            @if ($pendaftaran->catatan_kekurangan)
                <p class="mt-3 text-gray-600">Catatan kekurangan: {{ $pendaftaran->catatan_kekurangan }}</p>
            @endif
            @if ($pendaftaran->alasan_penolakan)
                <p class="mt-3 text-red-600">Alasan penolakan: {{ $pendaftaran->alasan_penolakan }}</p>
            @endif
            @if ($pendaftaran->verifiedBy)
                <p class="mt-3 text-gray-600">Diverifikasi oleh {{ $pendaftaran->verifiedBy->nama }} pada {{ optional($pendaftaran->verified_at)->format('d-m-Y H:i') }}</p>
            @endif
            @if ($pendaftaran->approvedBy)
                <p class="mt-1 text-gray-600">Disetujui oleh {{ $pendaftaran->approvedBy->nama }} pada {{ optional($pendaftaran->approved_at)->format('d-m-Y H:i') }}</p>
            @endif
        </section>

        @if ($isAdmin)
            @include('admin.pendaftaran.form-berkas', ['pendaftaran' => $pendaftaran])
            @include('admin.pendaftaran.form-pembayaran', ['pendaftaran' => $pendaftaran, 'sisaTagihan' => $sisaTagihan])

            @if ($pendaftaran->status_pendaftaran === 'menunggu_verifikasi' && $pendaftaran->pembayaran->contains('kategori_pembayaran', 'pembayaran_1'))
                <section class="bg-white p-6 rounded-lg shadow-sm">
                    <h2 class="text-sm font-semibold text-gray-700 mb-3">Verifikasi pembayaran pertama</h2>
                    <p class="text-sm text-gray-600 mb-3">Verifikasi mengubah status menjadi terverifikasi dan memakai satu kursi kelas {{ $pendaftaran->kelompok_belajar }}.</p>
                    <form method="POST" action="{{ route('admin.pendaftaran.verifikasi', $pendaftaran->no_pendaftaran) }}">
                        @csrf
                        <button type="submit" class="w-full px-4 py-2 min-h-[44px] bg-status-success text-white text-sm rounded-lg hover:bg-[#17532F]">Verifikasi &amp; pakai kursi</button>
                    </form>
                </section>
            @endif

            @if ($pendaftaran->status_pendaftaran !== 'ditolak')
                @include('admin.pendaftaran.form-tolak', ['pendaftaran' => $pendaftaran])
            @endif
        @else
            @if ($pendaftaran->status_pendaftaran !== 'ditolak')
                <section class="bg-white p-6 rounded-lg shadow-sm">
                    <h2 class="text-sm font-semibold text-gray-700 mb-3">Setujui sebagai diterima</h2>
                    <form method="POST" action="{{ route('kepsek.pendaftaran.setujui', $pendaftaran->no_pendaftaran) }}" class="space-y-3">
                        @csrf
                        <select name="kelompok_belajar" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                            <option value="A" @selected($pendaftaran->kelompok_belajar === 'A')>Kelas A</option>
                            <option value="B" @selected($pendaftaran->kelompok_belajar === 'B')>Kelas B</option>
                        </select>
                        <button type="submit" class="w-full px-4 py-2 min-h-[44px] bg-brand-primary text-white text-sm rounded-lg hover:bg-brand-hover">Setujui (diterima)</button>
                    </form>
                </section>
            @endif
        @endif
    </div>
</div>
@endsection
