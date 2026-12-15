@extends('admin.profil-sekolah.cms.form', ['title' => 'Tambah Berita atau Agenda', 'action' => route('admin.berita-agenda.store'), 'back' => 'admin.berita-agenda.index', 'image' => 'gambar'])
@section('fields')
    @include('admin.berita-agenda.fields')
@endsection
