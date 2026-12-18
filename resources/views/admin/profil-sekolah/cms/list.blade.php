@extends('admin.layouts.app')
@section('title', $title)
@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <h1 class="text-2xl font-bold text-text-primary">{{ $title }}</h1>
    <a class="inline-flex items-center min-h-[44px] px-5 text-sm font-semibold rounded-md bg-brand-primary text-white hover:bg-brand-hover" href="{{ route($resource.'.create') }}">Tambah</a>
</div>
<div class="bg-surface-card rounded-lg shadow-sm border border-border-default divide-y divide-border-default">
    @forelse ($items as $item)
        <div class="flex flex-wrap gap-4 items-center p-4 hover:bg-surface-canvas">
            <div class="flex-1 min-w-[12rem]">
                <strong class="block text-text-primary">{{ $item->$name }}</strong>
                <p class="text-sm text-text-muted">{{ $details($item) }}</p>
            </div>
            <div class="flex items-center gap-1">
                <a class="inline-flex items-center min-h-[44px] px-3 font-medium text-brand-primary hover:underline" href="{{ route($resource.'.edit', $item) }}">Edit</a>
                <form method="POST" action="{{ route($resource.'.destroy', $item) }}" class="inline"
                      onsubmit="return confirm('Hapus data ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex min-h-[44px] items-center border-l border-border-default px-3 pl-4 text-[#B42318] hover:underline">Hapus</button>
                </form>
            </div>
        </div>
    @empty
        <div class="p-8 text-center text-text-muted">Belum ada data.</div>
    @endforelse
</div>
@endsection
