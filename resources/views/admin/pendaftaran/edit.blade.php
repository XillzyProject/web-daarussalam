@extends('admin.layouts.app')

@section('title', 'Ubah Pendaftar')

@section('content')
<div class="mx-auto flex max-w-4xl flex-col gap-6">

    <header class="flex flex-wrap items-start justify-between gap-4">
        <div class="flex flex-col gap-1.5">
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="text-2xl font-bold leading-tight tracking-tight text-text-primary">Ubah Data Pendaftar</h1>
                <span class="inline-flex items-center rounded-md border border-accent-rose bg-brand-tint px-3 py-1 font-mono text-xs font-semibold tabular-nums text-brand-primary">{{ $pendaftaran->no_pendaftaran }}</span>
            </div>
            <p class="text-sm text-text-muted">Perbarui data pendaftar. Tahun ajaran dan gelombang terkunci pada mode Edit.</p>
        </div>
        <a href="{{ route('admin.pendaftaran.show', $pendaftaran->no_pendaftaran) }}" class="inline-flex min-h-[44px] items-center gap-2 rounded-md border border-border-control bg-surface-card px-4 py-2 text-sm font-medium text-text-primary transition-colors hover:bg-brand-tint focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12z" /><circle cx="12" cy="12" r="3" /></svg>
            <span>Lihat Detail</span>
        </a>
    </header>

    <form method="POST" action="{{ route('admin.pendaftaran.update', $pendaftaran->no_pendaftaran) }}" class="flex flex-col gap-8 rounded-lg border border-border-default bg-surface-card p-5 shadow-sm lg:p-8">
        @csrf @method('PUT')
        @include('admin.pendaftaran.form', [
            'pendaftaran' => $pendaftaran,
            'submitLabel' => 'Simpan Perubahan',
            'cancelUrl' => route('admin.pendaftaran.show', $pendaftaran->no_pendaftaran),
        ])
    </form>
</div>
@endsection
