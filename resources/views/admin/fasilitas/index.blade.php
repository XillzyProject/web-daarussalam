@extends('admin.profil-sekolah.cms.list', [
    'title' => 'Fasilitas', 'resource' => 'admin.fasilitas', 'name' => 'nama_fasilitas',
    'details' => fn ($row) => 'Kondisi '. $row->kondisi,
])
