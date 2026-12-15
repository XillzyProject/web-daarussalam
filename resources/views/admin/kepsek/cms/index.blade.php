@extends('admin.layouts.app')
@section('title', $title)
@section('content')
<div class="max-w-5xl mx-auto">
    <h1 class="text-2xl font-bold mb-5">{{ $title }}</h1>
    <p class="text-sm text-gray-500 mb-4">Tampilan baca saja untuk Kepala Sekolah.</p>
    <ul class="bg-white rounded-lg shadow divide-y">
        @forelse ($items as $item)
            <li class="p-4">
                <strong>{{ $item['title'] }}</strong>
                @if (! empty($item['detail']))
                    <p class="text-gray-600 mt-1">{{ $item['detail'] }}</p>
                @endif
            </li>
        @empty
            <li class="p-4">Belum ada data.</li>
        @endforelse
    </ul>
</div>
@endsection