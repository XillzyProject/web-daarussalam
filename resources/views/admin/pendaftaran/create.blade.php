@extends('admin.layouts.app')

@section('title', 'Tambah Pendaftar Luring')

@section('content')
<h1 class="text-2xl font-bold text-gray-800 mb-6">Tambah Pendaftar (Jalur Luring)</h1>

@if ($errors->any())
    <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg text-red-700">
        <ul class="list-disc pl-5 text-sm">
            @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('admin.pendaftaran.store') }}" class="bg-white p-6 rounded-lg shadow-sm">
    @csrf
    @include('admin.pendaftaran.form')
    <div class="mt-6 flex space-x-2">
        <button type="submit" class="min-h-[44px] px-5 py-2 bg-brand-primary text-white text-sm font-semibold rounded-md hover:bg-brand-hover">Simpan pendaftaran</button>
        <a href="{{ route('admin.pendaftaran.index') }}" class="px-4 py-2 bg-white border border-gray-300 text-sm rounded-lg hover:bg-gray-50">Batal</a>
    </div>
</form>
@endsection
