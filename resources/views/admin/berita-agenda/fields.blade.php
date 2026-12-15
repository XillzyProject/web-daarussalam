<label>Jenis
    <select required name="jenis">
        <option value="berita" @selected(old('jenis', $item->jenis) === 'berita')>Berita</option>
        <option value="agenda" @selected(old('jenis', $item->jenis) === 'agenda')>Agenda</option>
    </select>
</label>
<label>Judul<input required maxlength="255" name="judul" value="{{ old('judul', $item->judul) }}"></label>
<label>Ringkasan<textarea name="ringkasan">{{ old('ringkasan', $item->ringkasan) }}</textarea></label>
<label>Isi konten<textarea rows="8" name="isi_konten">{{ old('isi_konten', $item->isi_konten) }}</textarea></label>
<label>Tanggal kegiatan<input type="date" name="tanggal_kegiatan" value="{{ old('tanggal_kegiatan', $item->tanggal_kegiatan?->format('Y-m-d')) }}"></label>
<input type="hidden" name="is_published" value="0">
<label class="grid-cols-[auto_1fr]"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $item->is_published))> Terbitkan</label>
