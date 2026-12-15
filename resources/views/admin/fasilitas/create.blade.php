@extends('admin.profil-sekolah.cms.form', ['title' => 'Tambah Fasilitas', 'action' => route('admin.fasilitas.store'), 'back' => 'admin.fasilitas.index', 'image' => 'foto'])
@section('fields')
    @include('admin.fasilitas.fields')
@endsection
