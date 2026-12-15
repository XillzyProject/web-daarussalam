@extends('admin.profil-sekolah.cms.form', ['title' => 'Edit Berita atau Agenda', 'action' => route('admin.berita-agenda.update', $item), 'back' => 'admin.berita-agenda.index', 'image' => 'gambar'])
@section('fields')
    @include('admin.berita-agenda.fields')
@endsection
