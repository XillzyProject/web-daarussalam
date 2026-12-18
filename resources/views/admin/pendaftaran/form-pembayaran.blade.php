<section class="bg-surface-card p-6 rounded-lg shadow-sm border border-border-default">
    <h2 class="text-sm font-semibold text-text-primary mb-3">Catat pembayaran</h2>
    <form method="POST" action="{{ route('admin.pendaftaran.pembayaran.store', $pendaftaran->no_pendaftaran) }}" class="space-y-3 text-sm">
        @csrf
        <select name="kategori_pembayaran" aria-label="Kategori pembayaran" class="w-full min-h-[44px] px-3 py-2 border border-border-control rounded-md bg-surface-card focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary">
            <option value="pembayaran_1">Pembayaran 1 (min. Rp100.000)</option>
            <option value="cicilan_2">Cicilan 2</option>
            <option value="pelunasan">Pelunasan (tepat sisa tagihan)</option>
        </select>
        <input type="number" name="nominal" min="1" placeholder="Nominal (Rp)" class="w-full min-h-[44px] px-3 py-2 border border-border-control rounded-md bg-surface-card focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary" required>
        <select name="metode_bayar" aria-label="Metode pembayaran" class="w-full min-h-[44px] px-3 py-2 border border-border-control rounded-md bg-surface-card focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary">
            <option value="tunai">Tunai</option>
            <option value="transfer">Transfer</option>
        </select>
        <input type="date" name="tanggal_bayar" value="{{ now()->format('Y-m-d') }}" max="{{ now()->format('Y-m-d') }}" class="w-full min-h-[44px] px-3 py-2 border border-border-control rounded-md bg-surface-card focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary" required>
        <input type="text" name="catatan" placeholder="Catatan (opsional)" class="w-full min-h-[44px] px-3 py-2 border border-border-control rounded-md bg-surface-card focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary">
        <button type="submit" class="w-full min-h-[44px] px-4 py-2 bg-brand-primary text-white text-sm font-semibold rounded-md hover:bg-brand-hover">Simpan pembayaran</button>
    </form>
</section>
