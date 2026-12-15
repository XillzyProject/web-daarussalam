<label>Nama kegiatan<input required maxlength="255" name="nama_kegiatan" value="{{ old('nama_kegiatan', $item->nama_kegiatan) }}"></label>
<label>Tingkat<input required maxlength="50" name="tingkat" value="{{ old('tingkat', $item->tingkat) }}"></label>
<label>Peringkat<input required maxlength="50" name="peringkat" value="{{ old('peringkat', $item->peringkat) }}"></label>
<label>Tahun<input required type="number" min="1901" max="2155" name="tahun" value="{{ old('tahun', $item->tahun ?? now()->year) }}"></label>
<label>Nama peraih<input required maxlength="255" name="nama_peraih" value="{{ old('nama_peraih', $item->nama_peraih) }}"></label>
<label>Deskripsi<textarea name="deskripsi">{{ old('deskripsi', $item->deskripsi) }}</textarea></label>
