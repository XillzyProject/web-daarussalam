<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'RA Daarussalam - Admin')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    @if (auth()->check())
    <nav class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route(auth()->user()->isAdmin() ? 'admin.dashboard' : 'kepsek.dashboard') }}" class="text-xl font-bold text-indigo-600">
                        RA Daarussalam
                    </a>
                    <span class="ml-4 px-2 py-1 text-xs font-medium rounded-full 
                        @if(auth()->user()->isAdmin())
                            bg-blue-100 text-blue-800
                        @else
                            bg-green-100 text-green-800
                        @endif
                    ">
                        {{ auth()->user()->isAdmin() ? 'Operator TU' : 'Kepala Sekolah' }}
                    </span>

                    <nav class="ml-8 flex items-center space-x-4 text-sm font-medium text-gray-600">
                        <a href="{{ auth()->user()->isAdmin() ? url('/admin/dashboard') : url('/kepsek/dashboard') }}" class="hover:text-indigo-600">Dasbor</a>
                        <a href="{{ url('/admin/pendaftaran') }}" class="hover:text-indigo-600">Pendaftaran</a>
                        <a href="{{ url('/admin/pembayaran/rekap') }}" class="hover:text-indigo-600">Rekap Pembayaran</a>
                    </nav>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm text-gray-700">{{ auth()->user()->nama }}</span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-sm text-gray-600 hover:text-gray-900">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>
    @endif

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if (session('errors'))
            <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                <ul class="text-red-700">
                    @foreach (session('errors')->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>