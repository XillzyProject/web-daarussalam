@php
    $in = 'w-full min-h-[44px] rounded-md border border-border-control bg-surface-card px-3.5 py-2 text-sm text-text-primary placeholder:text-text-muted focus:border-brand-primary focus:outline-none focus:ring-2 focus:ring-brand-primary';
    $lbl = 'mb-1.5 block text-sm font-semibold text-text-primary';

    $totalBiaya = (int) (optional($pendaftaran->tahunAjaran)->total_biaya ?? 0);
    $totalDibayar = (int) ($totalDibayar ?? $pendaftaran->pembayaran->sum('nominal'));
    $sisaTagihan = (int) ($sisaTagihan ?? max(0, $totalBiaya - $totalDibayar));
    $persenBayar = $totalBiaya > 0 ? min(100, (int) round(($totalDibayar / $totalBiaya) * 100)) : 0;

    $tahapan = [
        'pembayaran_1' => ['tahap' => 1, 'judul' => 'Pembayaran 1', 'min' => 'Min. Rp100.000'],
        'cicilan_2' => ['tahap' => 2, 'judul' => 'Cicilan 2', 'min' => 'Angsuran kedua'],
        'pelunasan' => ['tahap' => 3, 'judul' => 'Pelunasan', 'min' => 'Wajib pas sisa tagihan'],
    ];
    $tercatat = $pendaftaran->pembayaran->keyBy('kategori_pembayaran');

    $punyaPembayaran1 = $tercatat->has('pembayaran_1');
    $bisaVerifikasi = $pendaftaran->status_pendaftaran === 'menunggu_verifikasi' && $punyaPembayaran1;
    $sudahTerverifikasi = in_array($pendaftaran->status_pendaftaran, ['terverifikasi', 'diterima'], true);
@endphp

<section aria-labelledby="heading-pembayaran-verifikasi" class="flex flex-col gap-6 rounded-lg border border-border-default bg-surface-card p-5 lg:p-6">
    <h2 id="heading-pembayaran-verifikasi" class="text-lg font-semibold text-text-primary">Pembayaran &amp; Verifikasi Kuota</h2>

    {{-- Strip ringkasan biaya + progress bar --}}
    <div class="flex flex-col gap-3 rounded-md border border-border-default bg-surface-canvas p-4 tabular-nums">
        <div class="grid grid-cols-3 gap-2">
            <div>
                <span class="block text-xs font-semibold text-text-muted">Total Biaya</span>
                <span class="text-base font-semibold text-text-primary">Rp{{ number_format($totalBiaya, 0, ',', '.') }}</span>
            </div>
            <div class="text-right">
                <span class="block text-xs font-semibold text-text-muted">Terbayar</span>
                <span class="text-base font-semibold text-status-success">Rp{{ number_format($totalDibayar, 0, ',', '.') }}</span>
            </div>
            <div class="text-right">
                <span class="block text-xs font-semibold text-text-muted">Sisa Tagihan</span>
                <span class="text-base font-semibold text-brand-primary">Rp{{ number_format($sisaTagihan, 0, ',', '.') }}</span>
            </div>
        </div>
        <div class="h-2.5 w-full overflow-hidden rounded-full bg-brand-tint" role="progressbar" aria-valuenow="{{ $persenBayar }}" aria-valuemin="0" aria-valuemax="100" aria-label="Progres pembayaran masuk">
            <div class="h-full rounded-full bg-brand-primary" style="width: {{ $persenBayar }}%"></div>
        </div>
    </div>

    {{-- Riwayat transaksi 3 tahap --}}
    <div class="flex flex-col gap-2">
        <h3 class="text-xs font-semibold uppercase tracking-wide text-text-muted">Riwayat Transaksi (Maks. 3 Tahap)</h3>
        <ul class="divide-y divide-border-default rounded-md border border-border-default px-3.5 text-sm tabular-nums">
            @foreach ($tahapan as $kategori => $tahap)
                @php($bayar = $tercatat->get($kategori))
                <li class="flex items-center justify-between gap-3 py-2.5">
                    <div class="min-w-0">
                        <div class="font-mono text-xs font-semibold {{ $bayar ? 'text-text-primary' : 'text-text-muted' }}">{{ $kategori }}</div>
                        @if ($bayar)
                            <div class="text-xs text-text-muted">
                                {{ optional($bayar->tanggal_bayar)->format('d-m-Y') }} &middot; {{ ucfirst($bayar->metode_bayar) }}@if ($bayar->user) &middot; {{ $bayar->user->nama }}@endif
                            </div>
                        @else
                            <div class="text-xs text-text-muted">Belum tercatat</div>
                        @endif
                    </div>
                    <div class="shrink-0 text-right text-sm font-semibold {{ $bayar ? 'text-text-primary' : 'text-text-muted' }}">
                        Rp{{ number_format((int) ($bayar->nominal ?? 0), 0, ',', '.') }}
                    </div>
                </li>
            @endforeach
        </ul>
    </div>

    {{-- Langkah 1: catat pembayaran --}}
    <form method="POST" action="{{ route('admin.pendaftaran.pembayaran.store', $pendaftaran->no_pendaftaran) }}" class="flex flex-col gap-3.5 border-t border-border-default pt-4">
        @csrf
        <div class="flex flex-col gap-0.5">
            <h3 class="text-base font-semibold text-text-primary">Langkah 1 — Catat Pembayaran</h3>
            <p class="text-sm text-text-muted">Nominal Pembayaran 1 masih dapat dikoreksi sebelum pendaftar diverifikasi.</p>
        </div>

        <div>
            <label for="kategori_pembayaran" class="{{ $lbl }}">Tahap Pembayaran</label>
            <select name="kategori_pembayaran" id="kategori_pembayaran" aria-label="Kategori pembayaran" class="{{ $in }}">
                <option value="pembayaran_1" @selected(old('kategori_pembayaran') === 'pembayaran_1')>Pembayaran 1 (min. Rp100.000)</option>
                <option value="cicilan_2" @selected(old('kategori_pembayaran') === 'cicilan_2')>Cicilan 2</option>
                <option value="pelunasan" @selected(old('kategori_pembayaran') === 'pelunasan')>Pelunasan (tepat sisa tagihan)</option>
            </select>
            @error('kategori_pembayaran')
                <p class="mt-1.5 text-sm text-status-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div>
                <label for="nominal" class="{{ $lbl }}">Nominal (Rp)</label>
                <input type="number" name="nominal" id="nominal" min="1" placeholder="100000" value="{{ old('nominal') }}" required
                    class="{{ $in }} text-right font-mono tabular-nums @error('nominal') border-status-error @enderror">
            </div>
            <div>
                <label for="metode_bayar" class="{{ $lbl }}">Metode</label>
                <select name="metode_bayar" id="metode_bayar" aria-label="Metode pembayaran" class="{{ $in }}">
                    <option value="tunai" @selected(old('metode_bayar') === 'tunai')>Tunai</option>
                    <option value="transfer" @selected(old('metode_bayar') === 'transfer')>Transfer</option>
                </select>
            </div>
        </div>
        @error('nominal')
            <p class="text-sm text-status-error">{{ $message }}</p>
        @enderror

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div>
                <label for="tanggal_bayar" class="{{ $lbl }}">Tanggal Bayar</label>
                <input type="date" name="tanggal_bayar" id="tanggal_bayar" value="{{ old('tanggal_bayar', now()->format('Y-m-d')) }}" max="{{ now()->format('Y-m-d') }}" required
                    class="{{ $in }} tabular-nums @error('tanggal_bayar') border-status-error @enderror">
            </div>
            <div>
                <label for="catatan" class="{{ $lbl }}">Keterangan</label>
                <input type="text" name="catatan" id="catatan" value="{{ old('catatan') }}" placeholder="Contoh: Transfer BRI a.n. wali" class="{{ $in }}">
            </div>
        </div>

        <button type="submit" class="inline-flex min-h-[44px] w-full items-center justify-center rounded-md bg-brand-primary px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-brand-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary focus-visible:ring-offset-2">Catat Pembayaran</button>
    </form>

    {{-- Langkah 2: aksi verifikasi terpisah --}}
    <div class="flex flex-col gap-3 rounded-md border border-status-info/30 bg-status-info-bg p-4">
        <div class="flex flex-col gap-1">
            <h3 class="text-base font-semibold text-status-info">Langkah 2 — Verifikasi &amp; Kuota</h3>
            <p class="text-sm text-text-primary">Memotong 1 kursi kuota kelas secara atomik; tetap dapat dilakukan walau berkas fisik berstatus Kurang Berkas.</p>
        </div>

        @if ($bisaVerifikasi)
            <form method="POST" action="{{ route('admin.pendaftaran.verifikasi', $pendaftaran->no_pendaftaran) }}">
                @csrf
                <button type="submit" class="inline-flex min-h-[44px] w-full items-center justify-center gap-2 rounded-md bg-status-info px-5 py-2.5 text-sm font-semibold text-white transition-opacity hover:opacity-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-status-info focus-visible:ring-offset-2">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 3 5 5.5v5.8c0 4 2.9 7.6 7 8.7 4.1-1.1 7-4.7 7-8.7V5.5L12 3Z" />
                        <path d="m8.7 11.8 2.3 2.3 4.3-4.6" />
                    </svg>
                    <span>Verifikasi &amp; Pakai Kursi</span>
                </button>
            </form>
            <p class="text-xs text-text-muted">Mengubah status menjadi terverifikasi dan memakai satu kursi kelas {{ $pendaftaran->kelompok_belajar }}.</p>
        @elseif ($sudahTerverifikasi)
            <p class="text-sm text-text-primary">Pendaftar berstatus <strong class="font-semibold">{{ ucfirst(str_replace('_', ' ', $pendaftaran->status_pendaftaran)) }}</strong> — kursi kelas sudah terpakai, tidak perlu verifikasi ulang.</p>
        @else
            <p class="text-sm text-text-primary">Verifikasi bisa dilakukan setelah pembayaran pertama (<code class="font-mono text-xs">pembayaran_1</code>) dicatat.</p>
        @endif
    </div>
</section>
