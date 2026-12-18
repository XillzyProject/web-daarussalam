@extends('admin.layouts.app')
@section('title', $title)
@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-lg shadow p-6">
    <h1 class="text-2xl font-bold mb-5">{{ $title }}</h1>
    @if (session('success'))
        <p role="status" class="text-green-700">{{ session('success') }}</p>
    @endif
    <form method="POST" action="{{ $action }}" enctype="multipart/form-data"
          class="grid gap-4 [&_label]:grid [&_label]:gap-1 [&_input]:border [&_textarea]:border [&_select]:border [&_input]:p-2 [&_textarea]:p-2 [&_select]:p-2">
        @csrf
        @if ($item->exists)
            @method('PUT')
        @endif
        @yield('fields')
        @isset($image)
            @if ($item->{$image.'_path'})
                <img class="w-40 rounded" src="{{ Storage::disk('public')->url($item->{$image.'_path'}) }}" alt="Gambar saat ini">
            @endif
            <label>{{ ucfirst($image) }} (JPG, JPEG, PNG, WebP, maksimal 2 MB)
                <input type="file" name="{{ $image }}" accept=".jpg,.jpeg,.png,.webp">
            </label>
        @endisset
        <div class="flex items-center gap-5">
            <button class="min-h-[44px] rounded-md bg-brand-primary text-white px-5 py-2 hover:bg-brand-hover">Simpan</button>
            <a class="text-brand-primary" href="{{ route($back) }}">Kembali</a>
        </div>
    </form>
</div>
@endsection
