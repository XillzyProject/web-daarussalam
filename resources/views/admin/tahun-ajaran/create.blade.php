@extends('admin.layouts.app')

@section('title', 'Tambah Tahun Ajaran')

@section('content')
<div class="max-w-3xl mx-auto bg-surface-card rounded-lg shadow-lg border border-border-default overflow-hidden">
    <header class="bg-brand-primary text-white px-6 py-5">
        <h1 class="text-xl font-semibold">Tambah tahun ajaran</h1>
    </header>
    <form method="POST" action="{{ route('admin.tahun-ajaran.store') }}" class="p-6 sm:p-8">
        @include('admin.tahun-ajaran.form')
    </form>
</div>
@endsection
