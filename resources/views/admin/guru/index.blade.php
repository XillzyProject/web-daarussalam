@extends('admin.profil-sekolah.cms.list', [
    'title' => 'Guru', 'resource' => 'admin.guru', 'name' => 'nama_lengkap',
    'details' => fn ($row) => $row->jabatan.' '.$row->tugas_kelas,
])
