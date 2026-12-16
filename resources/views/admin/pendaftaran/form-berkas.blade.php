<section class="bg-white p-6 rounded-lg shadow-sm">
    <h2 class="text-sm font-semibold text-gray-700 mb-3">Verifikasi berkas</h2>
    <form method="POST" action="{{ route('admin.pendaftaran.berkas', $pendaftaran->no_pendaftaran) }}" class="space-y-3 text-sm">
        @csrf @method('PATCH')
        <select name="status_berkas" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
            <option value="belum_dicek" @selected($pendaftaran->status_berkas === 'belum_dicek')>Belum dicek</option>
            <option value="kurang_berkas" @selected($pendaftaran->status_berkas === 'kurang_berkas')>Kurang berkas</option>
            <option value="lengkap" @selected($pendaftaran->status_berkas === 'lengkap')>Lengkap</option>
        </select>
        <textarea name="catatan_kekurangan" rows="2" placeholder="Catatan kekurangan (wajib bila kurang berkas)"
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg">{{ old('catatan_kekurangan', $pendaftaran->catatan_kekurangan) }}</textarea>
        <button type="submit" class="w-full px-4 py-2 bg-gray-800 text-white text-sm rounded-lg hover:bg-gray-900">Simpan status berkas</button>
    </form>
</section>
