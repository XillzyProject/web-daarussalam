@extends('admin.profil-sekolah.cms.form', ['title' => 'Edit Fasilitas', 'action' => route('admin.fasilitas.update', $item), 'back' => 'admin.fasilitas.index', 'image' => 'foto'])
@section('fields')
    @include('admin.fasilitas.fields')
@endsection
