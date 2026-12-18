@extends('admin.layouts.app')
@section('title', $title)
@section('content')
<div class="max-w-2xl mx-auto bg-surface-card rounded-lg shadow-lg border border-border-default overflow-hidden">
    <header class="bg-brand-primary text-white px-6 py-5">
        <h1 class="text-xl font-semibold">{{ $title }}</h1>
    </header>
    <div class="p-6 sm:p-8">
        <form method="POST" action="{{ $action }}" enctype="multipart/form-data"
              class="grid gap-4 [&_label]:grid [&_label]:gap-1 [&_label]:text-sm [&_label]:font-medium [&_label]:text-text-primary
                     [&_label:has(input[type=checkbox])]:flex [&_label:has(input[type=checkbox])]:min-h-[44px] [&_label:has(input[type=checkbox])]:cursor-pointer [&_label:has(input[type=checkbox])]:items-center [&_label:has(input[type=checkbox])]:gap-3
                     [&_input:not([type=checkbox])]:min-h-[44px] [&_input]:w-full [&_input]:px-3 [&_input]:py-2 [&_input]:text-sm
                     [&_input]:rounded-md [&_input]:border [&_input]:border-border-control [&_input]:bg-surface-card
                     [&_input]:focus:outline-none [&_input]:focus:border-brand-primary [&_input]:focus:ring-2 [&_input]:focus:ring-brand-primary
                     [&_input[type=checkbox]]:h-5 [&_input[type=checkbox]]:w-5 [&_input[type=checkbox]]:shrink-0 [&_input[type=checkbox]]:accent-brand-primary
                     [&_textarea]:w-full [&_textarea]:px-3 [&_textarea]:py-2 [&_textarea]:text-sm
                     [&_textarea]:rounded-md [&_textarea]:border [&_textarea]:border-border-control [&_textarea]:bg-surface-card
                     [&_textarea]:focus:outline-none [&_textarea]:focus:border-brand-primary [&_textarea]:focus:ring-2 [&_textarea]:focus:ring-brand-primary
                     [&_select]:min-h-[44px] [&_select]:w-full [&_select]:px-3 [&_select]:py-2 [&_select]:text-sm
                     [&_select]:rounded-md [&_select]:border [&_select]:border-border-control [&_select]:bg-surface-card
                     [&_select]:focus:outline-none [&_select]:focus:border-brand-primary [&_select]:focus:ring-2 [&_select]:focus:ring-brand-primary">
            @csrf
            @if ($item->exists)
                @method('PUT')
            @endif
            @yield('fields')
            @isset($image)
                @if ($item->{$image.'_path'})
                    <img class="w-40 rounded-md border border-border-default" src="{{ Storage::disk('public')->url($item->{$image.'_path'}) }}" alt="Gambar saat ini">
                @endif
                <label>{{ ucfirst($image) }} (JPG, JPEG, PNG, WebP, maksimal 2 MB)
                    <input type="file" name="{{ $image }}" accept=".jpg,.jpeg,.png,.webp">
                </label>
            @endisset
            <div class="mt-2 flex flex-wrap items-center gap-4 border-t border-border-default pt-5">
                <button class="inline-flex items-center justify-center min-h-[44px] px-6 text-sm font-semibold rounded-md bg-brand-primary text-white hover:bg-brand-hover">Simpan</button>
                <a class="inline-flex items-center min-h-[44px] px-4 text-sm rounded-md bg-brand-tint text-brand-primary border border-accent-rose hover:bg-[#E8DDE2]" href="{{ route($back) }}">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection
