@extends('admin.profil-sekolah.cms.form', ['title' => 'Edit Prestasi', 'action' => route('admin.prestasi-siswa.update', $item), 'back' => 'admin.prestasi-siswa.index', 'image' => 'foto'])
@section('fields')
    @include('admin.prestasi-siswa.fields')
@endsection
