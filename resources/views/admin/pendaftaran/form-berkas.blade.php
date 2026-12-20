@php
    $in = 'w-full min-h-[44px] rounded-md border border-border-control bg-surface-card px-3.5 py-2 text-sm text-text-primary placeholder:text-text-muted focus:border-brand-primary focus:outline-none focus:ring-2 focus:ring-brand-primary';
    $lbl = 'mb-1.5 block text-sm font-semibold text-text-primary';
    $berkasBadge = [
        'belum_dicek' => ['label' => 'Belum Dicek', 'class' => 'bg-brand-tint text-brand-primary'],
        'kurang_berkas' => ['label' => 'Kurang Berkas / Susulan', 'class' => 'bg-status-warning-bg text-status-warning'],
        'lengkap' => ['label' => 'Lengkap', 'class' => 'bg-status-success-bg text-status-success'],
    ];
    $badge = $berkasBadge[$pendaftaran->status_berkas] ?? ['label' => ucfirst(str_replace('_', ' ', $pendaftaran->status_berkas)), 'class' => 'bg-brand-tint text-brand-primary'];
    $berkasLengkap = $pendaftaran->status_berkas === 'lengkap';
    $cek = fn (string $name) => old($name, $berkasLengkap);
@endphp

<section aria-labelledby="heading-berkas-fisik" class="flex flex-col gap-5 rounded-lg border border-border-default bg-surface-card p-5 lg:p-6">
    <div class="flex flex-wrap items-start justify-between gap-3 border-b border-border-default pb-4">
        <div class="flex flex-col gap-1">
            <h2 id="heading-berkas-fisik" class="text-lg font-semibold text-text-primary">Verifikasi Berkas Fisik &amp; Seragam</h2>
            <p class="text-sm text-text-muted">Kelengkapan berkas dicatat terpisah dari status pembayaran.</p>
        </div>
        <span class="inline-flex shrink-0 items-center rounded-full px-3 py-1 text-xs font-semibold {{ $badge['class'] }}">{{ $badge['label'] }}</span>
    </div>

    <form method="POST" action="{{ route('admin.pendaftaran.berkas', $pendaftaran->no_pendaftaran) }}" class="flex flex-col gap-5">
        @csrf @method('PATCH')

        <fieldset class="flex flex-col gap-1">
            <legend class="pb-1 text-sm font-semibold text-text-primary">Ceklis Berkas Fisik di Ruang TU</legend>
            @foreach ([['cek_akta', 'Fotokopi Akta Kelahiran'], ['cek_kk', 'Fotokopi Kartu Keluarga (KK)'], ['cek_pasfoto', '2 Lembar Pasfoto 4R']] as [$namaCek, $labelCek])
                <label for="{{ $namaCek }}" class="inline-flex min-h-[44px] cursor-pointer items-center gap-3">
                    <input type="checkbox" name="{{ $namaCek }}" id="{{ $namaCek }}" value="1" @checked($cek($namaCek))
                        class="h-5 w-5 shrink-0 rounded-sm border border-border-control accent-brand-primary focus:ring-2 focus:ring-brand-primary">
                    <span class="text-sm text-text-primary">{{ $labelCek }}</span>
                </label>
            @endforeach
            <p class="text-xs text-text-muted">Ceklis ini panduan visual di ruang TU; status yang tersimpan mengikuti pilihan Status Berkas Fisik di bawah.</p>
        </fieldset>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label for="status_berkas" class="{{ $lbl }}">Status Berkas Fisik</label>
                <select name="status_berkas" id="status_berkas" aria-label="Status berkas fisik" class="{{ $in }} @error('status_berkas') border-status-error @enderror">
                    <option value="belum_dicek" @selected(old('status_berkas', $pendaftaran->status_berkas) === 'belum_dicek')>Belum Dicek / Belum Diserahkan</option>
                    <option value="kurang_berkas" @selected(old('status_berkas', $pendaftaran->status_berkas) === 'kurang_berkas')>Kurang Berkas / Susulan</option>
                    <option value="lengkap" @selected(old('status_berkas', $pendaftaran->status_berkas) === 'lengkap')>Lengkap</option>
                </select>
                @error('status_berkas')
                    <p class="mt-1.5 text-sm text-status-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="ukuran_seragam_tampil" class="{{ $lbl }} text-text-muted">Ukuran Seragam</label>
                <select id="ukuran_seragam_tampil" aria-label="Ukuran seragam (ubah lewat Ubah data)" disabled
                    class="min-h-[44px] w-full rounded-md border border-border-default bg-surface-canvas px-3.5 py-2 text-sm text-text-muted opacity-75 disabled:cursor-not-allowed">
                    @foreach (['S' => 'S (Kecil)', 'M' => 'M (Sedang)', 'L' => 'L (Besar)', 'XL' => 'XL (Ekstra Besar)'] as $kode => $labelUkuran)
                        <option value="{{ $kode }}" @selected($pendaftaran->ukuran_seragam === $kode)>{{ $labelUkuran }}</option>
                    @endforeach
                </select>
                <p class="mt-1.5 text-xs text-text-muted">Ubah ukuran seragam lewat tombol <strong class="font-semibold text-text-primary">Ubah data</strong>.</p>
            </div>
        </div>

        <div>
            <label for="catatan_kekurangan" class="{{ $lbl }}">Catatan Kekurangan Berkas</label>
            <textarea name="catatan_kekurangan" id="catatan_kekurangan" rows="2" placeholder="Catatan kekurangan (wajib bila kurang berkas)"
                class="w-full rounded-md border border-border-control bg-surface-card px-3.5 py-2.5 text-sm text-text-primary placeholder:text-text-muted focus:border-brand-primary focus:outline-none focus:ring-2 focus:ring-brand-primary @error('catatan_kekurangan') border-status-error @enderror">{{ old('catatan_kekurangan', $pendaftaran->catatan_kekurangan) }}</textarea>
            @error('catatan_kekurangan')
                <p class="mt-1.5 text-sm text-status-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-end">
            <button type="submit" class="inline-flex min-h-[44px] w-full items-center justify-center rounded-md bg-brand-primary px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-brand-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary focus-visible:ring-offset-2 sm:w-auto">Simpan Status Berkas</button>
        </div>
    </form>
</section>
