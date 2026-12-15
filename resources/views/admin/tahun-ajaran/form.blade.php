@csrf
@foreach ($errors->all() as $error)
    <p role="alert">{{ $error }}</p>
@endforeach
<p><label>Tahun ajaran <input name="nama_tahun" required placeholder="2028/2029" value="{{ old('nama_tahun', $item->nama_tahun ?? '') }}"></label></p>
<p><label>Kuota kelas A <input type="number" min="0" required name="kuota_kelas_a" value="{{ old('kuota_kelas_a', $item->kuota_kelas_a ?? 25) }}"></label></p>
<p><label>Kuota kelas B <input type="number" min="0" required name="kuota_kelas_b" value="{{ old('kuota_kelas_b', $item->kuota_kelas_b ?? 55) }}"></label></p>
<p><label>Total biaya (Rp) <input type="number" min="0" required name="total_biaya" value="{{ old('total_biaya', $item->total_biaya ?? 1300000) }}"></label></p>
<input type="hidden" name="is_active" value="0">
<p><label><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $item->is_active ?? false))> Aktifkan tahun ajaran ini dan nonaktifkan tahun lainnya</label></p>
<button type="submit">Simpan</button>
<a href="{{ route('admin.tahun-ajaran.index') }}">Batal</a>
