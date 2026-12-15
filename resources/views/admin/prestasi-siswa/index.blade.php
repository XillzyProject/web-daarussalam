@extends('admin.profil-sekolah.cms.list', [
    'title' => 'Prestasi Siswa', 'resource' => 'admin.prestasi-siswa', 'name' => 'nama_kegiatan',
    'details' => fn ($row) => $row->nama_peraih.' · '.$row->peringkat.' · '.$row->tingkat.' · '.$row->tahun,
])
