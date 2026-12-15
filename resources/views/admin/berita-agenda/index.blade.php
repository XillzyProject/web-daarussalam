@extends('admin.profil-sekolah.cms.list', [
    'title' => 'Berita dan Agenda', 'resource' => 'admin.berita-agenda', 'name' => 'judul',
    'details' => fn ($row) => ucfirst($row->jenis).' · '.($row->is_published ? 'Terbit' : 'Draf').' · '.($row->user?->nama ?? 'Tanpa penulis').' · '.$row->slug,
])
