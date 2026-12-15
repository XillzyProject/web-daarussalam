@extends('admin.profil-sekolah.cms.form', ['title' => 'Edit Guru', 'action' => route('admin.guru.update', $item), 'back' => 'admin.guru.index', 'image' => 'foto'])
@section('fields')
    @include('admin.guru.fields')
@endsection
