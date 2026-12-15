<label>Kategori
    <select required name="kategori">
        @foreach (['kurikulum' => 'Kurikulum', 'program_harian' => 'Program harian', 'ekstrakurikuler' => 'Ekstrakurikuler'] as $value => $label)
            <option value="{{ $value }}" @selected(old('kategori', $item->kategori) === $value)>{{ $label }}</option>
        @endforeach
    </select>
</label>
<label>Judul<input required maxlength="255" name="judul" value="{{ old('judul', $item->judul) }}"></label>
<label>Deskripsi<textarea name="deskripsi">{{ old('deskripsi', $item->deskripsi) }}</textarea></label>
<label>Jadwal atau usia<input maxlength="255" name="jadwal_atau_usia" value="{{ old('jadwal_atau_usia', $item->jadwal_atau_usia) }}"></label>
<label>Urutan<input type="number" required min="0" name="urutan" value="{{ old('urutan', $item->urutan ?? 0) }}"></label>
<input type="hidden" name="is_active" value="0">
<label class="grid-cols-[auto_1fr]"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $item->is_active ?? true))> Aktif</label>
