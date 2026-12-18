@extends('admin.layouts.app')
@section('title', $title)
@section('content')
<div class="max-w-5xl mx-auto">
    <div class="flex flex-wrap items-center gap-3 mb-1">
        <h1 class="text-2xl font-bold text-text-primary">{{ $title }}</h1>
        <span class="px-2.5 py-1 text-xs font-medium rounded-full bg-brand-tint text-brand-primary border border-accent-rose">Mode Baca</span>
    </div>
    <p class="text-sm text-text-muted mb-4">Tampilan baca saja untuk Kepala Sekolah.</p>
    <ul class="bg-surface-card rounded-lg shadow-sm border border-border-default divide-y divide-border-default">
        @forelse ($items as $item)
            <li class="p-4">
                <strong class="text-text-primary">{{ $item['title'] }}</strong>
                @if (! empty($item['detail']))
                    <p class="text-text-muted mt-1">{{ $item['detail'] }}</p>
                @endif
            </li>
        @empty
            <li class="p-4 text-text-muted">Belum ada data.</li>
        @endforelse
    </ul>
</div>
@endsection
