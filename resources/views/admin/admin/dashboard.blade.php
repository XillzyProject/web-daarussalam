@extends('admin.layouts.app')

@section('title', 'Dashboard Operator TU - RA Daarussalam')

@section('content')
<div class="flex flex-col gap-6 lg:gap-8">
    <header class="flex flex-col gap-1">
        <h1 class="text-2xl font-bold tracking-tight text-text-primary">Dashboard Operator TU</h1>
        <p class="text-sm text-text-muted lg:text-base">Selamat datang, {{ auth()->user()->nama }}! &middot; Ringkasan operasional PPDB dan konten sekolah.</p>
    </header>

    @include('admin.partials.ppdb-stats')
</div>
@endsection
