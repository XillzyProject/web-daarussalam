@extends('admin.profil-sekolah.cms.form', ['title' => 'Edit Materi', 'action' => route('admin.kurikulum-materi.update', $item), 'back' => 'admin.kurikulum-materi.index'])
@section('fields')
    @include('admin.kurikulum-materi.fields')
@endsection
