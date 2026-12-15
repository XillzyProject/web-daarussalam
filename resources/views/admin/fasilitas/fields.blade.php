<label>Nama fasilitas<input required maxlength="255" name="nama_fasilitas" value="{{ old('nama_fasilitas', $item->nama_fasilitas) }}"></label>
<label>Deskripsi<textarea name="deskripsi">{{ old('deskripsi', $item->deskripsi) }}</textarea></label>
<label>Kondisi<input required maxlength="50" name="kondisi" value="{{ old('kondisi', $item->kondisi ?? 'baik') }}"></label>
