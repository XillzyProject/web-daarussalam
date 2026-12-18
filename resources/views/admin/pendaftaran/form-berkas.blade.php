<section class="bg-surface-card p-6 rounded-lg shadow-sm border border-border-default">
    <h2 class="text-sm font-semibold text-text-primary mb-3">Verifikasi berkas</h2>
    <form method="POST" action="{{ route('admin.pendaftaran.berkas', $pendaftaran->no_pendaftaran) }}" class="space-y-3 text-sm">
        @csrf @method('PATCH')
        <select name="status_berkas" aria-label="Status berkas fisik" class="w-full min-h-[44px] px-3 py-2 border border-border-control rounded-md bg-surface-card focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary">
            <option value="belum_dicek" @selected($pendaftaran->status_berkas === 'belum_dicek')>Belum dicek</option>
            <option value="kurang_berkas" @selected($pendaftaran->status_berkas === 'kurang_berkas')>Kurang berkas</option>
            <option value="lengkap" @selected($pendaftaran->status_berkas === 'lengkap')>Lengkap</option>
        </select>
        <textarea name="catatan_kekurangan" rows="2" placeholder="Catatan kekurangan (wajib bila kurang berkas)"
                  class="w-full px-3 py-2 border border-border-control rounded-md bg-surface-card focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary">{{ old('catatan_kekurangan', $pendaftaran->catatan_kekurangan) }}</textarea>
        <button type="submit" class="w-full min-h-[44px] px-4 py-2 bg-brand-primary text-white text-sm font-semibold rounded-md hover:bg-brand-hover">Simpan status berkas</button>
    </form>
</section>
