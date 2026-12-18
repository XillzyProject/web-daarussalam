@if (! $stats)
    <div class="flex flex-wrap items-center justify-between gap-3 p-4 bg-[#FDF4E3] border border-[#F0D9A8] rounded-lg text-sm text-[#7D5000]">
        <span>Belum ada tahun ajaran aktif.</span>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('admin.tahun-ajaran.index') }}" class="inline-flex min-h-[44px] items-center rounded-md border border-[#E8DDE2] bg-brand-tint px-4 font-semibold text-brand-primary hover:bg-[#E8DDE2]">Atur Tahun Ajaran</a>
        @endif
    </div>
@else
    <section class="bg-surface-card p-5 sm:p-6 rounded-lg shadow-sm border border-border-default">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-5">
            <h2 class="text-lg font-semibold text-text-primary">Statistik PPDB</h2>
            <span class="text-sm text-text-muted">Tahun ajaran {{ $stats['tahun_ajaran']->nama_tahun }}</span>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="p-4 rounded-lg bg-brand-tint">
                <p class="text-xs text-text-muted">Total pendaftar</p>
                <p class="mt-1 text-2xl font-bold text-brand-primary">{{ $stats['total_pendaftar'] }}</p>
                <p class="text-xs text-text-muted">sepanjang tahun ajaran</p>
            </div>
            <div class="p-4 rounded-lg bg-brand-tint">
                <p class="text-xs text-text-muted">Sisa kursi Kelas A</p>
                <p class="mt-1 text-2xl font-bold text-brand-primary">{{ $stats['sisa_kursi']['A'] }}</p>
                <p class="text-xs text-text-muted">{{ $stats['per_kelas']['A'] }} terisi dari {{ $stats['sisa_kursi']['A'] + $stats['per_kelas']['A'] }} kursi</p>
            </div>
            <div class="p-4 rounded-lg bg-brand-tint">
                <p class="text-xs text-text-muted">Sisa kursi Kelas B</p>
                <p class="mt-1 text-2xl font-bold text-brand-primary">{{ $stats['sisa_kursi']['B'] }}</p>
                <p class="text-xs text-text-muted">{{ $stats['per_kelas']['B'] }} terisi dari {{ $stats['sisa_kursi']['B'] + $stats['per_kelas']['B'] }} kursi</p>
            </div>
            <div class="p-4 rounded-lg bg-[#EAF6EE]">
                <p class="text-xs text-text-muted">Diterima</p>
                <p class="mt-1 text-2xl font-bold text-[#1F6A3F]">{{ $stats['per_status']['diterima'] }}</p>
                <p class="text-xs text-text-muted">berstatus diterima</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div>
                <h3 class="text-sm font-semibold text-text-primary mb-2">Status pendaftaran</h3>
                <dl class="divide-y divide-border-default text-sm">
                    @foreach ($stats['per_status'] as $status => $jumlah)
                        <div class="flex justify-between gap-2 py-1.5"><dt class="text-text-muted">{{ ucfirst(str_replace('_', ' ', $status)) }}</dt><dd class="font-medium">{{ $jumlah }}</dd></div>
                    @endforeach
                </dl>
            </div>

            <div>
                <h3 class="text-sm font-semibold text-text-primary mb-2">Status berkas</h3>
                <dl class="divide-y divide-border-default text-sm">
                    @foreach ($stats['per_status_berkas'] as $statusBerkas => $jumlah)
                        <div class="flex justify-between gap-2 py-1.5"><dt class="text-text-muted">{{ $statusBerkas }}</dt><dd class="font-medium">{{ $jumlah }}</dd></div>
                    @endforeach
                </dl>
            </div>

            <div>
                <h3 class="text-sm font-semibold text-text-primary mb-2">Pendaftar per gelombang</h3>
                <dl class="divide-y divide-border-default text-sm">
                    @forelse ($stats['per_gelombang'] as $gelombang)
                        <div class="flex justify-between gap-2 py-1.5"><dt class="text-text-muted">{{ $gelombang->nama_gelombang }}</dt><dd class="font-medium">{{ $gelombang->jumlah }}</dd></div>
                    @empty
                        <p class="text-text-muted">Belum ada data.</p>
                    @endforelse
                </dl>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6">
            <div class="p-4 rounded-lg border border-border-default bg-surface-canvas">
                <p class="text-xs text-text-muted">Total diterima &mdash; nominal semua pembayaran</p>
                <p class="mt-1 text-xl font-bold text-brand-primary">Rp{{ number_format($stats['total_diterima'], 0, ',', '.') }}</p>
            </div>
            <div class="p-4 rounded-lg border border-border-default bg-surface-canvas">
                <p class="text-xs text-text-muted">Total terverifikasi &mdash; nominal pendaftar berstatus terverifikasi atau diterima</p>
                <p class="mt-1 text-xl font-bold text-brand-primary">Rp{{ number_format($stats['total_terverifikasi'], 0, ',', '.') }}</p>
            </div>
        </div>
    </section>
@endif
