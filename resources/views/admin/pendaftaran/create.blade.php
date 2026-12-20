@extends('admin.layouts.app')

@section('title', 'Tambah Pendaftar Luring')

@section('content')
<div class="mx-auto flex max-w-4xl flex-col gap-6">

    <header class="flex flex-wrap items-start justify-between gap-4">
        <div class="flex flex-col gap-1.5">
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="text-2xl font-bold leading-tight tracking-tight text-text-primary">Input Pendaftar Luring (Walk-in)</h1>
                <span class="inline-flex items-center rounded-full border border-accent-rose bg-brand-tint px-3 py-1 text-xs font-semibold text-brand-primary">Offline</span>
            </div>
            <p class="text-sm text-text-muted">Pencatatan pendaftar tatap muka di ruang Tata Usaha RA Daarussalam.</p>
        </div>
        <a href="{{ route('admin.pendaftaran.index') }}" class="inline-flex min-h-[44px] items-center gap-2 rounded-md border border-border-control bg-surface-card px-4 py-2 text-sm font-medium text-text-primary transition-colors hover:bg-brand-tint focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 6l-6 6 6 6M8.5 12H20" /></svg>
            <span>Kembali ke daftar</span>
        </a>
    </header>

    <form method="POST" action="{{ route('admin.pendaftaran.store') }}" class="flex flex-col gap-8 rounded-lg border border-border-default bg-surface-card p-5 shadow-sm lg:p-8">
        @csrf
        @include('admin.pendaftaran.form', [
            'submitLabel' => 'Simpan Pendaftaran Luring',
            'cancelUrl' => route('admin.pendaftaran.index'),
        ])
    </form>
</div>
@endsection
