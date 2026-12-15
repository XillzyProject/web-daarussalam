@extends('admin.profil-sekolah.cms.form', ['title' => 'Tambah Guru', 'action' => route('admin.guru.store'), 'back' => 'admin.guru.index', 'image' => 'foto'])
@section('fields')
    @include('admin.guru.fields')
@endsection
