@extends('admin.profil-sekolah.cms.form', ['title' => 'Tambah Materi', 'action' => route('admin.kurikulum-materi.store'), 'back' => 'admin.kurikulum-materi.index'])
@section('fields')
    @include('admin.kurikulum-materi.fields')
@endsection
