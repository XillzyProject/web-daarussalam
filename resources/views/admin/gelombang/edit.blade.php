@extends('admin.layouts.app')

@section('title', 'Ubah Gelombang')

@section('content')
<div class="max-w-3xl mx-auto bg-surface-card rounded-lg shadow-lg border border-border-default overflow-hidden">
    <header class="bg-brand-primary text-white px-6 py-5">
        <h1 class="text-xl font-semibold">Ubah {{ $item->nama_gelombang }} tahun ajaran {{ $item->tahunAjaran->nama_tahun }}</h1>
    </header>
    <form method="POST" action="{{ route('admin.gelombang.update', $item) }}" class="p-6 sm:p-8">
        @csrf
        @method('PUT')
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="tanggal_mulai" class="block text-sm font-medium text-text-primary mb-1">Tanggal mulai</label>
                <input id="tanggal_mulai" type="date" required name="tanggal_mulai" value="{{ old('tanggal_mulai', $item->tanggal_mulai->toDateString()) }}"
                       class="w-full min-h-[44px] px-3 py-2 text-sm rounded-md border border-border-control bg-surface-card focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary">
            </div>
            <div>
                <label for="tanggal_selesai" class="block text-sm font-medium text-text-primary mb-1">Tanggal selesai</label>
                <input id="tanggal_selesai" type="date" required name="tanggal_selesai" value="{{ old('tanggal_selesai', $item->tanggal_selesai->toDateString()) }}"
                       class="w-full min-h-[44px] px-3 py-2 text-sm rounded-md border border-border-control bg-surface-card focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary">
            </div>
        </div>
        <input type="hidden" name="status_buka" value="0">
        <label class="mt-4 flex items-center gap-3 min-h-[44px] text-sm text-text-primary">
            <input type="checkbox" name="status_buka" value="1" @checked(old('status_buka', $item->status_buka)) class="h-5 w-5 accent-brand-primary rounded border-border-control">
            <span>Buka gelombang</span>
        </label>
        <p class="mt-3 text-sm text-text-muted">Pendaftaran hanya tersedia dalam rentang tanggal di atas untuk tahun ajaran aktif dan kelas yang masih memiliki kursi.</p>
        <div class="mt-6 flex items-center gap-4 border-t border-border-default pt-5">
            <button type="submit" class="inline-flex items-center justify-center min-h-[44px] px-6 text-sm font-semibold rounded-md bg-brand-primary text-white hover:bg-brand-hover">Simpan</button>
            <a href="{{ route('admin.gelombang.index') }}" class="inline-flex items-center min-h-[44px] px-4 text-sm rounded-md bg-brand-tint text-brand-primary border border-accent-rose hover:bg-[#E8DDE2]">Batal</a>
        </div>
    </form>
</div>
@endsection
