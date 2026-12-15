@extends('admin.profil-sekolah.cms.list', [
    'title' => 'Kurikulum dan Materi', 'resource' => 'admin.kurikulum-materi', 'name' => 'judul',
    'details' => fn ($row) => ucfirst(str_replace('_', ' ', $row->kategori)).' · '.($row->is_active ? 'Aktif' : 'Tidak aktif'),
])
