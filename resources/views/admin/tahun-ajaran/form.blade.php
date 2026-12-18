@csrf
<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <label for="nama_tahun" class="block text-sm font-medium text-text-primary mb-1">Tahun ajaran</label>
        <input id="nama_tahun" name="nama_tahun" required placeholder="2028/2029" value="{{ old('nama_tahun', $item->nama_tahun ?? '') }}"
               class="w-full min-h-[44px] px-3 py-2 text-sm rounded-md border border-border-control bg-surface-card focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary">
    </div>
    <div>
        <label for="total_biaya" class="block text-sm font-medium text-text-primary mb-1">Total biaya (Rp)</label>
        <input id="total_biaya" type="number" min="0" required name="total_biaya" value="{{ old('total_biaya', $item->total_biaya ?? 1300000) }}"
               class="w-full min-h-[44px] px-3 py-2 text-sm rounded-md border border-border-control bg-surface-card focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary">
    </div>
    <div>
        <label for="kuota_kelas_a" class="block text-sm font-medium text-text-primary mb-1">Kuota kelas A</label>
        <input id="kuota_kelas_a" type="number" min="0" required name="kuota_kelas_a" value="{{ old('kuota_kelas_a', $item->kuota_kelas_a ?? 25) }}"
               class="w-full min-h-[44px] px-3 py-2 text-sm rounded-md border border-border-control bg-surface-card focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary">
    </div>
    <div>
        <label for="kuota_kelas_b" class="block text-sm font-medium text-text-primary mb-1">Kuota kelas B</label>
        <input id="kuota_kelas_b" type="number" min="0" required name="kuota_kelas_b" value="{{ old('kuota_kelas_b', $item->kuota_kelas_b ?? 55) }}"
               class="w-full min-h-[44px] px-3 py-2 text-sm rounded-md border border-border-control bg-surface-card focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary">
    </div>
</div>
<input type="hidden" name="is_active" value="0">
<label class="mt-4 flex items-start gap-3 min-h-[44px] text-sm text-text-primary">
    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $item->is_active ?? false)) class="mt-1 h-4 w-4 accent-brand-primary rounded border-border-control">
    <span>Aktifkan tahun ajaran ini dan nonaktifkan tahun lainnya</span>
</label>
<div class="mt-6 flex items-center gap-4 border-t border-border-default pt-5">
    <button type="submit" class="inline-flex items-center justify-center min-h-[44px] px-6 text-sm font-semibold rounded-md bg-brand-primary text-white hover:bg-brand-hover">Simpan</button>
    <a href="{{ route('admin.tahun-ajaran.index') }}" class="inline-flex items-center min-h-[44px] px-4 text-sm rounded-md bg-brand-tint text-brand-primary border border-accent-rose hover:bg-[#E8DDE2]">Batal</a>
</div>
