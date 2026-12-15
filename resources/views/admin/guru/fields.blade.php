<label>Nama lengkap<input required name="nama_lengkap" maxlength="255" value="{{ old('nama_lengkap', $item->nama_lengkap) }}"></label>
<label>Jabatan<input required name="jabatan" maxlength="100" value="{{ old('jabatan', $item->jabatan) }}"></label>
<label>Pendidikan terakhir<input name="pendidikan_terakhir" maxlength="100" value="{{ old('pendidikan_terakhir', $item->pendidikan_terakhir) }}"></label>
<label>Tugas kelas<input name="tugas_kelas" maxlength="50" value="{{ old('tugas_kelas', $item->tugas_kelas) }}"></label>
<label>Urutan<input required type="number" min="0" name="urutan" value="{{ old('urutan', $item->urutan ?? 0) }}"></label>
