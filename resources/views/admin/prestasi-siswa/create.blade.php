@extends('admin.profil-sekolah.cms.form', ['title' => 'Tambah Prestasi', 'action' => route('admin.prestasi-siswa.store'), 'back' => 'admin.prestasi-siswa.index', 'image' => 'foto'])
@section('fields')
    @include('admin.prestasi-siswa.fields')
@endsection
