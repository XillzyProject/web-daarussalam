@extends('admin.layouts.app')

@section('title', 'Ubah Pendaftar')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-text-primary">Ubah Pendaftar</h1>
        <p class="text-sm text-text-muted font-mono">{{ $pendaftaran->no_pendaftaran }}</p>
    </div>
    <a href="{{ route('admin.pendaftaran.show', $pendaftaran->no_pendaftaran) }}" class="inline-flex items-center min-h-[44px] px-4 text-sm rounded-md bg-brand-tint text-brand-primary border border-accent-rose hover:bg-[#E8DDE2]">Lihat Detail</a>
</div>

<form method="POST" action="{{ route('admin.pendaftaran.update', $pendaftaran->no_pendaftaran) }}" class="bg-surface-card rounded-lg shadow-sm border border-border-default p-6">
    @csrf @method('PUT')
    @include('admin.pendaftaran.form', ['pendaftaran' => $pendaftaran])
    <div class="mt-6 flex flex-wrap items-center gap-3 border-t border-border-default pt-5">
        <button type="submit" class="inline-flex items-center justify-center min-h-[44px] px-5 py-2 bg-brand-primary text-white text-sm font-semibold rounded-md hover:bg-brand-hover">Simpan perubahan</button>
        <a href="{{ route('admin.pendaftaran.show', $pendaftaran->no_pendaftaran) }}" class="inline-flex items-center min-h-[44px] px-4 text-sm rounded-md bg-brand-tint text-brand-primary border border-accent-rose hover:bg-[#E8DDE2]">Batal</a>
    </div>
</form>
@endsection
