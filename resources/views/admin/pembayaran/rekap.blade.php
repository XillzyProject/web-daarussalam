@extends('admin.layouts.app')

@section('title', 'Rekap Pembayaran PPDB')

@section('content')
@php
    $isAdmin = auth()->user()->isAdmin();
    $seatStatuses = \App\Models\PendaftaranSiswa::SEAT_STATUSES;

    $totalDiterima = (int) $pembayaran->sum('nominal');
    $totalTerverifikasi = (int) $pembayaran
        ->filter(fn ($b) => in_array(optional($b->pendaftaran)->status_pendaftaran, $seatStatuses, true))
        ->sum('nominal');

    $statusBadge = [
        'menunggu_verifikasi' => ['label' => 'Menunggu Verifikasi', 'class' => 'bg-status-warning-bg text-status-warning'],
        'terverifikasi' => ['label' => 'Terverifikasi', 'class' => 'bg-status-info-bg text-status-info'],
        'diterima' => ['label' => 'Diterima', 'class' => 'bg-status-success-bg text-status-success'],
        'ditolak' => ['label' => 'Ditolak', 'class' => 'bg-status-error-bg text-status-error'],
    ];

    $tombol = 'inline-flex min-h-[44px] items-center justify-center gap-2 rounded-md border border-border-control bg-surface-card px-4 py-2 text-sm font-medium text-text-primary transition-colors hover:bg-brand-tint focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary focus-visible:ring-offset-2';
    $inputCls = 'min-h-[44px] w-full rounded-md border border-border-control bg-surface-card px-3.5 py-2 text-sm text-text-primary placeholder:text-text-muted focus:border-brand-primary focus:outline-none focus:ring-2 focus:ring-brand-primary';
@endphp

<div class="flex flex-col gap-6 lg:gap-8">

    {{-- Header halaman --}}
    <header class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
        <div class="flex flex-col gap-1.5">
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="text-2xl font-bold leading-tight tracking-tight text-text-primary">Rekapitulasi Pembayaran PPDB</h1>
                @unless ($isAdmin)
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-accent-rose bg-brand-tint px-3 py-1 text-xs font-semibold text-brand-primary">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12z" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>
                        <span>Mode Baca</span>
                    </span>
                @endunless
            </div>
            <p class="text-sm text-text-muted">
                Tahun ajaran {{ optional($tahunAjaran)->nama_tahun ?? 'Belum ada tahun ajaran aktif' }}
                @unless ($isAdmin)
                    &middot; tampilan baca saja untuk Kepala Sekolah
                @endunless
            </p>
        </div>

        @if ($tahunAjaran)
            <div class="flex flex-wrap items-center gap-2 lg:justify-end">
                <a href="{{ route('admin.pembayaran.rekap.pdf') }}" class="{{ $tombol }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="text-brand-primary" aria-hidden="true"><path d="M7 8V3.5h10V8M7 17h10v3.5H7zM5 8h14a2 2 0 0 1 2 2v4.5a2 2 0 0 1-2 2h-1.5V13h-11v3.5H5a2 2 0 0 1-2-2V10a2 2 0 0 1 2-2z" /></svg>
                    <span>Ekspor PDF</span>
                </a>
                <a href="{{ route('admin.pembayaran.rekap.excel') }}" class="{{ $tombol }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="text-brand-primary" aria-hidden="true"><rect x="4" y="4" width="16" height="16" rx="2" /><path d="M4 10h16M10 10v10" /></svg>
                    <span>Ekspor Excel (.xlsx)</span>
                </a>
            </div>
        @endif
    </header>

    {{-- Dua kartu keuangan terpisah --}}
    <section aria-labelledby="heading-ringkasan-keuangan" class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:gap-6">
        <h2 id="heading-ringkasan-keuangan" class="sr-only">Ringkasan Keuangan Pembayaran</h2>

        <article class="flex flex-col justify-between gap-3 rounded-lg border border-border-default bg-surface-card p-5 lg:p-6">
            <div class="flex flex-col gap-1.5">
                <span class="inline-flex self-start rounded-full bg-brand-tint px-3 py-1 text-xs font-semibold text-brand-primary">Penerimaan Bruto</span>
                <h3 class="pt-1 text-base font-semibold text-text-primary lg:text-lg">Total Diterima</h3>
                <p class="text-3xl font-bold tabular-nums text-brand-primary lg:text-4xl">Rp{{ number_format($totalDiterima, 0, ',', '.') }}</p>
            </div>
            <p class="border-t border-border-default pt-3 text-sm text-text-muted">Seluruh catatan transaksi pembayaran pada tahun ajaran aktif, termasuk pendaftar ditolak/mundur.</p>
        </article>

        <article class="flex flex-col justify-between gap-3 rounded-lg bg-brand-primary p-5 text-white lg:p-6">
            <div class="flex flex-col gap-1.5">
                <span class="inline-flex self-start rounded-full bg-brand-accent px-3 py-1 text-xs font-semibold text-white">Dana Terkonfirmasi</span>
                <h3 class="pt-1 text-base font-semibold text-white lg:text-lg">Total Terverifikasi</h3>
                <p class="text-3xl font-bold tabular-nums text-white lg:text-4xl">Rp{{ number_format($totalTerverifikasi, 0, ',', '.') }}</p>
            </div>
            <p class="border-t border-brand-accent/40 pt-3 text-sm text-accent-rose-soft">Khusus pembayaran dari pendaftar aktif berstatus Terverifikasi &amp; Diterima.</p>
        </article>
    </section>

    {{-- Filter bar + tabel riwayat pembayaran --}}
    <section aria-labelledby="heading-tabel-bayar" class="flex flex-col gap-6 rounded-lg border border-border-default bg-surface-card p-5 lg:p-6">
        <h2 id="heading-tabel-bayar" class="sr-only">Daftar Transaksi Pembayaran</h2>

        <form id="rekap-filter" aria-label="Filter Rekap Pembayaran" class="grid grid-cols-1 items-center gap-3 sm:grid-cols-2 lg:grid-cols-5" onsubmit="return false">
            <div>
                <label for="cari-transaksi" class="sr-only">Cari Token atau Nama Anak</label>
                <input id="cari-transaksi" type="search" placeholder="Cari Token / Nama Anak..." class="{{ $inputCls }}">
            </div>
            <div>
                <label for="filter-tahap" class="sr-only">Tahap Pembayaran</label>
                <select id="filter-tahap" aria-label="Filter tahap pembayaran" class="{{ $inputCls }}">
                    <option value="">Semua Tahap</option>
                    <option value="pembayaran_1">pembayaran_1</option>
                    <option value="cicilan_2">cicilan_2</option>
                    <option value="pelunasan">pelunasan</option>
                </select>
            </div>
            <div>
                <label for="filter-metode" class="sr-only">Metode Pembayaran</label>
                <select id="filter-metode" aria-label="Filter metode pembayaran" class="{{ $inputCls }}">
                    <option value="">Semua Metode</option>
                    <option value="tunai">Tunai</option>
                    <option value="transfer">Transfer</option>
                </select>
            </div>
            <div>
                <label for="filter-status" class="sr-only">Status Pendaftar</label>
                <select id="filter-status" aria-label="Filter status pendaftar" class="{{ $inputCls }}">
                    <option value="">Semua Status Pendaftar</option>
                    <option value="menunggu_verifikasi">Menunggu Verifikasi</option>
                    <option value="terverifikasi">Terverifikasi</option>
                    <option value="diterima">Diterima</option>
                    <option value="ditolak">Ditolak</option>
                </select>
            </div>
            <div class="flex items-center gap-3">
                <button type="button" id="rekap-terapkan" class="min-h-[44px] flex-1 rounded-md bg-brand-primary px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-brand-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary focus-visible:ring-offset-2">Terapkan Filter</button>
                <button type="reset" id="rekap-reset" class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-md px-3 text-sm font-semibold text-brand-primary underline-offset-4 hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary">Reset</button>
            </div>
        </form>

        @if ($pembayaran->isEmpty())
            <div class="flex flex-col items-center justify-center gap-2 rounded-lg border border-dashed border-border-control bg-surface-canvas px-6 py-8 text-center">
                <span class="mb-1 flex h-12 w-12 items-center justify-center rounded-full bg-brand-tint text-brand-primary" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3.5h12v17l-3-2-3 2-3-2-3 2z" /><path d="M9 8.5h6M9 12h6" /></svg>
                </span>
                <h3 class="text-base font-semibold text-text-primary">Belum ada transaksi pembayaran</h3>
                <p class="max-w-md text-sm text-text-muted">Belum ada pembayaran pada tahun ajaran aktif. Catat pembayaran dari halaman rincian pendaftar.</p>
            </div>
        @else
            <div class="overflow-x-auto rounded-md border border-border-default">
                <table class="min-w-[960px] w-full border-collapse text-left text-sm">
                    <caption class="sr-only">Riwayat pembayaran PPDB tahun ajaran aktif</caption>
                    <thead class="border-b border-border-default bg-brand-tint">
                        <tr>
                            <th scope="col" class="px-4 py-3.5 text-xs font-semibold uppercase tracking-wide text-brand-primary">Tanggal Bayar</th>
                            <th scope="col" class="px-4 py-3.5 text-xs font-semibold uppercase tracking-wide text-brand-primary">Token &amp; Nama Anak</th>
                            <th scope="col" class="px-4 py-3.5 text-xs font-semibold uppercase tracking-wide text-brand-primary">Tahap</th>
                            <th scope="col" class="px-4 py-3.5 text-xs font-semibold uppercase tracking-wide text-brand-primary">Metode</th>
                            <th scope="col" class="px-4 py-3.5 text-right text-xs font-semibold uppercase tracking-wide text-brand-primary">Nominal</th>
                            <th scope="col" class="px-4 py-3.5 text-xs font-semibold uppercase tracking-wide text-brand-primary">Dicatat Oleh</th>
                            <th scope="col" class="px-4 py-3.5 text-xs font-semibold uppercase tracking-wide text-brand-primary">Status Pendaftar</th>
                            <th scope="col" class="px-4 py-3.5 text-right text-xs font-semibold uppercase tracking-wide text-brand-primary">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-default bg-surface-card">
                        @foreach ($pembayaran as $bayar)
                            @php
                                $pendaftar = $bayar->pendaftaran;
                                $statusPendaftar = optional($pendaftar)->status_pendaftaran ?? 'menunggu_verifikasi';
                                $statusInfo = $statusBadge[$statusPendaftar] ?? ['label' => ucfirst(str_replace('_', ' ', $statusPendaftar)), 'class' => 'bg-brand-tint text-brand-primary'];
                            @endphp
                            <tr class="transition-colors hover:bg-surface-canvas motion-reduce:transition-none"
                                data-search="{{ Str::lower(optional($pendaftar)->no_pendaftaran.' '.optional($pendaftar)->nama_lengkap) }}"
                                data-tahap="{{ $bayar->kategori_pembayaran }}"
                                data-metode="{{ $bayar->metode_bayar }}"
                                data-status="{{ $statusPendaftar }}"
                                data-nominal="{{ (int) $bayar->nominal }}">
                                <td class="whitespace-nowrap px-4 py-3.5 tabular-nums text-text-primary">{{ optional($bayar->tanggal_bayar)->format('d-m-Y') }}</td>
                                <td class="px-4 py-3.5">
                                    <div class="whitespace-nowrap font-mono text-xs font-semibold tabular-nums text-brand-primary">{{ optional($pendaftar)->no_pendaftaran }}</div>
                                    <div class="font-semibold text-text-primary">{{ optional($pendaftar)->nama_lengkap }}</div>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3.5">
                                    <span class="inline-flex items-center rounded-full bg-brand-tint px-2.5 py-1 font-mono text-xs font-semibold text-brand-primary">{{ $bayar->kategori_pembayaran }}</span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3.5 text-text-primary">{{ ucfirst($bayar->metode_bayar) }}</td>
                                <td class="whitespace-nowrap px-4 py-3.5 text-right font-semibold tabular-nums text-text-primary">Rp{{ number_format($bayar->nominal, 0, ',', '.') }}</td>
                                <td class="whitespace-nowrap px-4 py-3.5 text-text-muted">{{ optional($bayar->user)->nama ?? '-' }}</td>
                                <td class="whitespace-nowrap px-4 py-3.5">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusInfo['class'] }}">{{ $statusInfo['label'] }}</span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3.5 text-right">
                                    @if ($pendaftar)
                                        <a href="{{ route('admin.pendaftaran.show', $pendaftar->no_pendaftaran) }}" class="inline-flex min-h-[44px] items-center rounded-md px-2 text-sm font-semibold text-brand-primary underline underline-offset-4 hover:text-brand-hover hover:no-underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary">Lihat Detail</a>
                                    @else
                                        <span class="text-text-muted">—</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        <tr id="rekap-kosong-filter" hidden>
                            <td colspan="8" class="px-4 py-8 text-center text-text-muted">Tidak ada transaksi yang cocok dengan filter. Klik Reset untuk melihat seluruh transaksi.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-4 pt-1">
                <p class="text-sm tabular-nums text-text-muted">
                    Menampilkan <strong id="rekap-jumlah" class="font-semibold text-text-primary">{{ $pembayaran->count() }}</strong> transaksi terfilter &middot; Total nominal: <strong id="rekap-total" class="font-semibold text-brand-primary">Rp{{ number_format($totalDiterima, 0, ',', '.') }}</strong>
                </p>
                @if (method_exists($pembayaran, 'hasPages') && $pembayaran->hasPages())
                    {{ $pembayaran->links('admin.partials.pagination') }}
                @endif
            </div>
        @endif
    </section>
</div>

<script>
    (function () {
        var form = document.getElementById('rekap-filter');
        if (!form) return;

        var cari = document.getElementById('cari-transaksi');
        var tahap = document.getElementById('filter-tahap');
        var metode = document.getElementById('filter-metode');
        var status = document.getElementById('filter-status');
        var reset = document.getElementById('rekap-reset');
        var jumlahEl = document.getElementById('rekap-jumlah');
        var totalEl = document.getElementById('rekap-total');
        var kosongRow = document.getElementById('rekap-kosong-filter');
        var rows = Array.prototype.slice.call(document.querySelectorAll('tbody tr[data-search]'));

        function rupiah(n) {
            return 'Rp' + Math.round(n).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        function terapkan() {
            var q = (cari.value || '').trim().toLowerCase();
            var visible = 0;
            var total = 0;

            rows.forEach(function (row) {
                var cocok = true;
                if (q && row.dataset.search.indexOf(q) === -1) cocok = false;
                if (tahap.value && row.dataset.tahap !== tahap.value) cocok = false;
                if (metode.value && row.dataset.metode !== metode.value) cocok = false;
                if (status.value && row.dataset.status !== status.value) cocok = false;

                row.hidden = !cocok;
                if (cocok) {
                    visible++;
                    total += parseInt(row.dataset.nominal, 10) || 0;
                }
            });

            if (jumlahEl) jumlahEl.textContent = String(visible);
            if (totalEl) totalEl.textContent = rupiah(total);
            if (kosongRow) kosongRow.hidden = visible !== 0 || rows.length === 0;
        }

        form.addEventListener('input', terapkan);
        form.addEventListener('change', terapkan);
        form.addEventListener('submit', function (e) { e.preventDefault(); terapkan(); });
        if (reset) {
            reset.addEventListener('click', function () {
                setTimeout(function () {
                    cari.value = '';
                    tahap.value = '';
                    metode.value = '';
                    status.value = '';
                    terapkan();
                }, 0);
            });
        }
        terapkan();
    })();
</script>
@endsection
