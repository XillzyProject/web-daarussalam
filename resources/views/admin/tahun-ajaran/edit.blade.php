@extends('admin.layouts.app')

@section('title', 'Ubah Tahun Ajaran')

@section('content')
<div class="max-w-3xl mx-auto bg-surface-card rounded-lg shadow-lg border border-border-default overflow-hidden">
    <header class="bg-brand-primary text-white px-6 py-5">
        <h1 class="text-xl font-semibold">Ubah tahun ajaran {{ $item->nama_tahun }}</h1>
    </header>
    <form method="POST" action="{{ route('admin.tahun-ajaran.update', $item) }}" class="p-6 sm:p-8">
        @method('PUT')
        @include('admin.tahun-ajaran.form')
    </form>
</div>
@endsection
