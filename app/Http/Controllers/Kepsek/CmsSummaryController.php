<?php

namespace App\Http\Controllers\Kepsek;

use App\Http\Controllers\Controller;
use App\Models\BeritaAgenda;
use App\Models\Fasilitas;
use App\Models\Guru;
use App\Models\KurikulumMateri;
use App\Models\PrestasiSiswa;
use App\Models\ProfilSekolah;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CmsSummaryController extends Controller
{
    public function profilSekolah(): View
    {
        Gate::authorize('access-kepsek');

        $profil = ProfilSekolah::query()->first();

        return view('admin.kepsek.cms.index', [
            'title' => 'Ringkasan Profil Sekolah',
            'items' => $profil ? [[
                'title' => $profil->nama_sekolah,
                'detail' => collect([$profil->nsm, $profil->npsn, $profil->akreditasi, $profil->email])->filter()->implode(' | '),
            ]] : [],
        ]);
    }

    public function guru(): View
    {
        Gate::authorize('access-kepsek');

        return view('admin.kepsek.cms.index', [
            'title' => 'Ringkasan Guru',
            'items' => Guru::orderBy('urutan')->orderBy('nama_lengkap')->get()->map(fn ($item) => [
                'title' => $item->nama_lengkap,
                'detail' => collect([$item->jabatan, $item->pendidikan_terakhir])->filter()->implode(' | '),
            ])->all(),
        ]);
    }

    public function fasilitas(): View
    {
        Gate::authorize('access-kepsek');

        return view('admin.kepsek.cms.index', [
            'title' => 'Ringkasan Fasilitas',
            'items' => Fasilitas::orderBy('nama_fasilitas')->get()->map(fn ($item) => [
                'title' => $item->nama_fasilitas,
                'detail' => $item->deskripsi,
            ])->all(),
        ]);
    }

    public function beritaAgenda(): View
    {
        Gate::authorize('access-kepsek');

        return view('admin.kepsek.cms.index', [
            'title' => 'Ringkasan Berita dan Agenda',
            'items' => BeritaAgenda::latest('tanggal_kegiatan')->get()->map(fn ($item) => [
                'title' => $item->judul,
                'detail' => collect([$item->jenis, optional($item->tanggal_kegiatan)->toDateString(), $item->is_published ? 'Publik' : 'Draf'])->filter()->implode(' | '),
            ])->all(),
        ]);
    }

    public function kurikulumMateri(): View
    {
        Gate::authorize('access-kepsek');

        return view('admin.kepsek.cms.index', [
            'title' => 'Ringkasan Kurikulum dan Materi',
            'items' => KurikulumMateri::orderBy('urutan')->orderBy('judul')->get()->map(fn ($item) => [
                'title' => $item->judul,
                'detail' => $item->kategori,
            ])->all(),
        ]);
    }

    public function prestasiSiswa(): View
    {
        Gate::authorize('access-kepsek');

        return view('admin.kepsek.cms.index', [
            'title' => 'Ringkasan Prestasi Siswa',
            'items' => PrestasiSiswa::latest('tahun')->get()->map(fn ($item) => [
                'title' => $item->nama_kegiatan,
                'detail' => collect([$item->nama_peraih, $item->peringkat, $item->tingkat, $item->tahun])->filter()->implode(' | '),
            ])->all(),
        ]);
    }
}