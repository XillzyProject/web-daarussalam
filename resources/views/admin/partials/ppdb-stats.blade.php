@if (! $stats)
    <div class="p-4 bg-yellow-50 border border-yellow-200 rounded-lg text-yellow-800">Belum ada tahun ajaran aktif.</div>
@else
    <section class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-semibold text-gray-800">Statistik PPDB</h2>
            <span class="text-sm text-gray-500">Tahun ajaran {{ $stats['tahun_ajaran']->nama_tahun }}</span>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
            <div class="p-4 bg-gray-50 rounded-lg">
                <p class="text-xs text-gray-500">Total pendaftar</p>
                <p class="text-2xl font-bold text-gray-800">{{ $stats['total_pendaftar'] }}</p>
            </div>
            <div class="p-4 bg-gray-50 rounded-lg">
                <p class="text-xs text-gray-500">Sisa kursi Kelas A</p>
                <p class="text-2xl font-bold text-gray-800">{{ $stats['sisa_kursi']['A'] }}</p>
            </div>
            <div class="p-4 bg-gray-50 rounded-lg">
                <p class="text-xs text-gray-500">Sisa kursi Kelas B</p>
                <p class="text-2xl font-bold text-gray-800">{{ $stats['sisa_kursi']['B'] }}</p>
            </div>
            <div class="p-4 bg-gray-50 rounded-lg">
                <p class="text-xs text-gray-500">Diterima</p>
                <p class="text-2xl font-bold text-gray-800">{{ $stats['per_status']['diterima'] }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div>
                <h3 class="text-sm font-semibold text-gray-700 mb-2">Status pendaftaran</h3>
                <dl class="space-y-1 text-sm">
                    @foreach ($stats['per_status'] as $status => $jumlah)
                        <div class="flex justify-between"><dt class="text-gray-500">{{ $status }}</dt><dd class="font-medium">{{ $jumlah }}</dd></div>
                    @endforeach
                    <div class="flex justify-between border-t pt-2"><dt class="text-gray-500">Kelas A</dt><dd>{{ $stats['per_kelas']['A'] }}</dd></div>
                    <div class="flex justify-between"><dt class="text-gray-500">Kelas B</dt><dd>{{ $stats['per_kelas']['B'] }}</dd></div>
                </dl>
            </div>

            <div>
                <h3 class="text-sm font-semibold text-gray-700 mb-2">Status berkas</h3>
                <dl class="space-y-1 text-sm">
                    @foreach ($stats['per_status_berkas'] as $statusBerkas => $jumlah)
                        <div class="flex justify-between"><dt class="text-gray-500">{{ $statusBerkas }}</dt><dd class="font-medium">{{ $jumlah }}</dd></div>
                    @endforeach
                </dl>
            </div>

            <div>
                <h3 class="text-sm font-semibold text-gray-700 mb-2">Pendaftar per gelombang</h3>
                <dl class="space-y-1 text-sm">
                    @forelse ($stats['per_gelombang'] as $gelombang)
                        <div class="flex justify-between"><dt class="text-gray-500">{{ $gelombang->nama_gelombang }}</dt><dd class="font-medium">{{ $gelombang->jumlah }}</dd></div>
                    @empty
                        <p class="text-gray-500">Belum ada data.</p>
                    @endforelse
                </dl>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6">
            <div class="p-4 bg-gray-50 rounded-lg">
                <p class="text-xs text-gray-500">Total diterima (semua pembayaran)</p>
                <p class="text-xl font-bold text-gray-800">Rp{{ number_format($stats['total_diterima'], 0, ',', '.') }}</p>
            </div>
            <div class="p-4 bg-gray-50 rounded-lg">
                <p class="text-xs text-gray-500">Total terverifikasi (pendaftar terverifikasi/diterima)</p>
                <p class="text-xl font-bold text-gray-800">Rp{{ number_format($stats['total_terverifikasi'], 0, ',', '.') }}</p>
            </div>
        </div>
    </section>
@endif
