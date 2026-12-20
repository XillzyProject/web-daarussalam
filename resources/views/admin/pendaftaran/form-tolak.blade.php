@php
    $in = 'w-full rounded-md border border-border-control bg-surface-card px-3.5 py-2.5 text-sm text-text-primary placeholder:text-text-muted focus:border-brand-primary focus:outline-none focus:ring-2 focus:ring-brand-primary';
@endphp

<section aria-labelledby="heading-zona-negatif" class="flex flex-col gap-5 rounded-lg border border-status-error/30 bg-status-error-bg/40 p-5 lg:p-6">
    <h2 id="heading-zona-negatif" class="text-base font-semibold text-status-error">Tindakan Penolakan &amp; Pengunduran Diri</h2>

    <form method="POST" action="{{ route('admin.pendaftaran.tolak', $pendaftaran->no_pendaftaran) }}" class="flex flex-col gap-3">
        @csrf
        <div>
            <label for="alasan_penolakan" class="mb-1.5 block text-sm font-semibold text-text-primary">Alasan Penolakan <span class="text-status-error" aria-hidden="true">*</span></label>
            <textarea name="alasan_penolakan" id="alasan_penolakan" rows="2" required placeholder="Tuliskan alasan penolakan (wajib, min. 10 karakter)..."
                class="{{ $in }} border-status-error focus:border-status-error focus:ring-status-error">{{ old('alasan_penolakan') }}</textarea>
            @error('alasan_penolakan')
                <p class="mt-1.5 text-sm text-status-error">{{ $message }}</p>
            @enderror
        </div>
        <button type="submit" class="inline-flex min-h-[44px] w-full items-center justify-center rounded-md bg-status-error px-4 py-2.5 text-sm font-semibold text-white transition-opacity hover:opacity-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-status-error focus-visible:ring-offset-2">Tolak Pendaftar</button>
        <p class="text-sm text-text-muted">Melepas kursi kuota tanpa menghapus riwayat pembayaran.</p>
    </form>

    <hr class="border-status-error/25">

    <form method="POST" action="{{ route('admin.pendaftaran.destroy', $pendaftaran->no_pendaftaran) }}" class="flex flex-col gap-2.5"
        onsubmit="return confirm('Hapus data pendaftar ini? Kursi akan dilepas dan pendaftar hilang dari daftar.')">
        @csrf @method('DELETE')
        <button type="submit" class="inline-flex min-h-[44px] w-full items-center justify-center rounded-md border border-status-error bg-surface-card px-4 py-2.5 text-sm font-semibold text-status-error transition-colors hover:bg-status-error-bg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-status-error focus-visible:ring-offset-2">Hapus Data / Mengundurkan Diri (Soft Delete)</button>
        <p class="text-sm text-text-muted">Kursi kuota terlepas otomatis dan NIK anak dapat digunakan kembali untuk mendaftar ulang.</p>
    </form>
</section>
