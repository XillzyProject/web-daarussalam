@extends('admin.layouts.app')
@section('title', $title)
@section('content')
<div class="flex justify-between items-center mb-5">
    <h1 class="text-2xl font-bold">{{ $title }}</h1>
    <a class="inline-flex items-center min-h-[44px] bg-brand-primary text-white rounded-md px-5 py-2 hover:bg-brand-hover" href="{{ route($resource.'.create') }}">Tambah</a>
</div>
<ul class="bg-white rounded-lg shadow divide-y">
    @forelse ($items as $item)
        <li class="flex flex-wrap gap-4 items-center p-4">
            <div class="flex-1">
                <strong>{{ $item->$name }}</strong>
                <p class="text-gray-600">{{ $details($item) }}</p>
            </div>
            <a class="text-brand-primary" href="{{ route($resource.'.edit', $item) }}">Edit</a>
            <form method="POST" action="{{ route($resource.'.destroy', $item) }}" onsubmit="return confirm('Hapus data ini?')">
                @csrf
                @method('DELETE')
                <button class="text-red-700">Hapus</button>
            </form>
        </li>
    @empty
        <li class="p-4">Belum ada data.</li>
    @endforelse
</ul>
@endsection
