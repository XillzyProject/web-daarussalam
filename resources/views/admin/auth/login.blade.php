@extends('admin.layouts.app')

@section('title', 'Login - RA Daarussalam')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center py-8">
    <div class="max-w-md w-full space-y-6 p-6 sm:p-8 bg-surface-card rounded-lg shadow-sm border border-border-default">
        <div class="text-center">
            <img src="/assets/images/logo-ra-daarussalam.png" alt="Logo RA Daarussalam" class="h-16 w-16 mx-auto rounded-lg">
            <h1 class="mt-3 text-2xl font-bold text-brand-primary">RA Daarussalam</h1>
            <p class="mt-1 text-sm text-text-muted">Sistem PPDB - Login Admin</p>
        </div>

        <form class="space-y-5" method="POST" action="{{ route('login') }}">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-text-primary mb-1">Email</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    autocomplete="email"
                    required
                    value="{{ old('email') }}"
                    class="w-full min-h-[44px] px-3 py-2 rounded-md border border-border-control bg-surface-card text-text-primary placeholder-text-muted focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary/25"
                    placeholder="nama@ra-daarussalam.sch.id">
                @error('email')
                    <p class="mt-1 text-xs text-[#B42318]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-text-primary mb-1">Kata Sandi</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    autocomplete="current-password"
                    required
                    class="w-full min-h-[44px] px-3 py-2 rounded-md border border-border-control bg-surface-card text-text-primary focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary/25"
                    placeholder="Kata Sandi">
                @error('password')
                    <p class="mt-1 text-xs text-[#B42318]">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-2">
                <input
                    id="remember"
                    name="remember"
                    type="checkbox"
                    class="h-4 w-4 accent-brand-primary rounded border-border-control">
                <label for="remember" class="text-sm text-text-primary">
                    Ingat saya
                </label>
            </div>

            <button
                type="submit"
                class="w-full min-h-[44px] px-6 py-2 rounded-md text-sm font-semibold text-white bg-brand-primary hover:bg-brand-hover focus:outline-none focus:ring-2 focus:ring-brand-primary/25 focus:ring-offset-2">
                Masuk
            </button>
        </form>
    </div>
</div>
@endsection
