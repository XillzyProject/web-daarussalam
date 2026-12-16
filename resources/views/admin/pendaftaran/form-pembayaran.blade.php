<section class="bg-white p-6 rounded-lg shadow-sm">
    <h2 class="text-sm font-semibold text-gray-700 mb-3">Catat pembayaran</h2>
    <form method="POST" action="{{ route('admin.pendaftaran.pembayaran.store', $pendaftaran->no_pendaftaran) }}" class="space-y-3 text-sm">
        @csrf
        <select name="kategori_pembayaran" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
            <option value="pembayaran_1">Pembayaran 1 (min. Rp100.000)</option>
            <option value="cicilan_2">Cicilan 2</option>
            <option value="pelunasan">Pelunasan (tepat sisa tagihan)</option>
        </select>
        <input type="number" name="nominal" min="1" placeholder="Nominal (Rp)" class="w-full px-3 py-2 border border-gray-300 rounded-lg" required>
        <select name="metode_bayar" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
            <option value="tunai">Tunai</option>
            <option value="transfer">Transfer</option>
        </select>
        <input type="date" name="tanggal_bayar" value="{{ now()->format('Y-m-d') }}" max="{{ now()->format('Y-m-d') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg" required>
        <input type="text" name="catatan" placeholder="Catatan (opsional)" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
        <button type="submit" class="w-full px-4 py-2 bg-gray-800 text-white text-sm rounded-lg hover:bg-gray-900">Simpan pembayaran</button>
    </form>
</section>
