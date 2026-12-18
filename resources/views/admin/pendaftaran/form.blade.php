@php($row = $pendaftaran ?? null)
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label class="block text-sm font-medium text-text-primary mb-1">Tahun ajaran</label>
            <select name="tahun_ajaran_id" class="w-full min-h-[44px] px-3 py-2 border border-border-control rounded-md bg-surface-card focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary disabled:bg-surface-canvas disabled:text-text-muted disabled:cursor-not-allowed disabled:opacity-75" @disabled($row)>
                @foreach ($daftarTahun as $tahun)
                    <option value="{{ $tahun->id }}" @selected(old('tahun_ajaran_id', $row?->tahun_ajaran_id ?? optional($tahunAktif)->id) == $tahun->id)>
                        {{ $tahun->nama_tahun }}{{ $tahun->is_active ? ' (aktif)' : '' }}
                    </option>
                @endforeach
            </select>
            @if ($row)<input type="hidden" name="tahun_ajaran_id" value="{{ $row->tahun_ajaran_id }}">@endif
        </div>
        <div>
            <label class="block text-sm font-medium text-text-primary mb-1">Gelombang</label>
            <select name="gelombang_id" class="w-full min-h-[44px] px-3 py-2 border border-border-control rounded-md bg-surface-card focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary disabled:bg-surface-canvas disabled:text-text-muted disabled:cursor-not-allowed disabled:opacity-75" @disabled($row)>
                @foreach ($daftarGelombang as $gelombang)
                    <option value="{{ $gelombang->id }}" @selected(old('gelombang_id', $row?->gelombang_id ?? '') == $gelombang->id)>
                        {{ optional($gelombang->tahunAjaran)->nama_tahun }} — {{ $gelombang->nama_gelombang }}
                    </option>
                @endforeach
            </select>
            @if ($row)<input type="hidden" name="gelombang_id" value="{{ $row->gelombang_id }}">@endif
        </div>
        <div>
            <label class="block text-sm font-medium text-text-primary mb-1">Kelas</label>
            <select name="kelompok_belajar" class="w-full min-h-[44px] px-3 py-2 border border-border-control rounded-md bg-surface-card focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary">
                <option value="A" @selected(old('kelompok_belajar', $row?->kelompok_belajar) === 'A')>Kelas A</option>
                <option value="B" @selected(old('kelompok_belajar', $row?->kelompok_belajar) === 'B')>Kelas B</option>
            </select>
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium text-text-primary mb-1">Nama lengkap</label>
        <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $row?->nama_lengkap) }}" class="w-full min-h-[44px] px-3 py-2 border border-border-control rounded-md bg-surface-card focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary" required>
    </div>
    <div>
        <label class="block text-sm font-medium text-text-primary mb-1">Nama panggilan</label>
        <input type="text" name="nama_panggilan" value="{{ old('nama_panggilan', $row?->nama_panggilan) }}" class="w-full min-h-[44px] px-3 py-2 border border-border-control rounded-md bg-surface-card focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary" required>
    </div>
    <div>
        <label class="block text-sm font-medium text-text-primary mb-1">NIK anak (16 angka)</label>
        <input type="text" name="nik_anak" maxlength="16" value="{{ old('nik_anak', $row?->nik_anak) }}" class="w-full min-h-[44px] px-3 py-2 border border-border-control rounded-md bg-surface-card focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary" required>
    </div>
    <div>
        <label class="block text-sm font-medium text-text-primary mb-1">No. akta lahir</label>
        <input type="text" name="no_akta_lahir" value="{{ old('no_akta_lahir', $row?->no_akta_lahir) }}" class="w-full min-h-[44px] px-3 py-2 border border-border-control rounded-md bg-surface-card focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary" required>
    </div>
    <div>
        <label class="block text-sm font-medium text-text-primary mb-1">Tempat lahir</label>
        <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $row?->tempat_lahir) }}" class="w-full min-h-[44px] px-3 py-2 border border-border-control rounded-md bg-surface-card focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary" required>
    </div>
    <div>
        <label class="block text-sm font-medium text-text-primary mb-1">Tanggal lahir</label>
        <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', optional($row?->tanggal_lahir)->format('Y-m-d')) }}" class="w-full min-h-[44px] px-3 py-2 border border-border-control rounded-md bg-surface-card focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary" required>
    </div>
    <div>
        <label class="block text-sm font-medium text-text-primary mb-1">Jenis kelamin</label>
        <select name="jenis_kelamin" class="w-full min-h-[44px] px-3 py-2 border border-border-control rounded-md bg-surface-card focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary">
            <option value="L" @selected(old('jenis_kelamin', $row?->jenis_kelamin) === 'L')>Laki-laki</option>
            <option value="P" @selected(old('jenis_kelamin', $row?->jenis_kelamin) === 'P')>Perempuan</option>
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium text-text-primary mb-1">Ukuran seragam</label>
        <select name="ukuran_seragam" class="w-full min-h-[44px] px-3 py-2 border border-border-control rounded-md bg-surface-card focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary">
            @foreach (['S', 'M', 'L', 'XL'] as $ukuran)
                <option value="{{ $ukuran }}" @selected(old('ukuran_seragam', $row?->ukuran_seragam) === $ukuran)>{{ $ukuran }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium text-text-primary mb-1">Anak ke-</label>
        <input type="number" name="anak_ke" min="1" value="{{ old('anak_ke', $row?->anak_ke) }}" class="w-full min-h-[44px] px-3 py-2 border border-border-control rounded-md bg-surface-card focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary" required>
    </div>
    <div>
        <label class="block text-sm font-medium text-text-primary mb-1">Jumlah saudara</label>
        <input type="number" name="jumlah_saudara" min="0" max="20" value="{{ old('jumlah_saudara', $row?->jumlah_saudara) }}" class="w-full min-h-[44px] px-3 py-2 border border-border-control rounded-md bg-surface-card focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary" required>
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-text-primary mb-1">Alamat lengkap</label>
        <textarea name="alamat_lengkap" rows="2" class="w-full min-h-[44px] px-3 py-2 border border-border-control rounded-md bg-surface-card focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary" required>{{ old('alamat_lengkap', $row?->alamat_lengkap) }}</textarea>
    </div>

    <div class="md:col-span-2 border-t border-border-default pt-4 mt-2">
        <h2 class="text-sm font-semibold text-text-primary mb-3">Data orang tua / wali</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">No. KK (16 angka)</label>
                <input type="text" name="no_kk" maxlength="16" value="{{ old('no_kk', $row?->orangTua?->no_kk) }}" class="w-full min-h-[44px] px-3 py-2 border border-border-control rounded-md bg-surface-card focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">No. HP / WhatsApp</label>
                <input type="text" name="no_hp_wa" value="{{ old('no_hp_wa', $row?->orangTua?->no_hp_wa) }}" placeholder="08xxxxxxxxxx atau +62…" class="w-full min-h-[44px] px-3 py-2 border border-border-control rounded-md bg-surface-card focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Nama ayah</label>
                <input type="text" name="nama_ayah" value="{{ old('nama_ayah', $row?->orangTua?->nama_ayah) }}" class="w-full min-h-[44px] px-3 py-2 border border-border-control rounded-md bg-surface-card focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">NIK ayah (16 angka)</label>
                <input type="text" name="nik_ayah" maxlength="16" value="{{ old('nik_ayah', $row?->orangTua?->nik_ayah) }}" class="w-full min-h-[44px] px-3 py-2 border border-border-control rounded-md bg-surface-card focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Pekerjaan ayah</label>
                <input type="text" name="pekerjaan_ayah" value="{{ old('pekerjaan_ayah', $row?->orangTua?->pekerjaan_ayah) }}" class="w-full min-h-[44px] px-3 py-2 border border-border-control rounded-md bg-surface-card focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Penghasilan ayah</label>
                <select name="penghasilan_ayah" class="w-full min-h-[44px] px-3 py-2 border border-border-control rounded-md bg-surface-card focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary">
                    @foreach (['<1jt', '1-2jt', '2-3jt', '3-5jt', '>5jt'] as $opsi)
                        <option value="{{ $opsi }}" @selected(old('penghasilan_ayah', $row?->orangTua?->penghasilan_ayah) === $opsi)>{{ $opsi }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Nama ibu</label>
                <input type="text" name="nama_ibu" value="{{ old('nama_ibu', $row?->orangTua?->nama_ibu) }}" class="w-full min-h-[44px] px-3 py-2 border border-border-control rounded-md bg-surface-card focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">NIK ibu (16 angka)</label>
                <input type="text" name="nik_ibu" maxlength="16" value="{{ old('nik_ibu', $row?->orangTua?->nik_ibu) }}" class="w-full min-h-[44px] px-3 py-2 border border-border-control rounded-md bg-surface-card focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Pekerjaan ibu</label>
                <input type="text" name="pekerjaan_ibu" value="{{ old('pekerjaan_ibu', $row?->orangTua?->pekerjaan_ibu) }}" class="w-full min-h-[44px] px-3 py-2 border border-border-control rounded-md bg-surface-card focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Penghasilan ibu</label>
                <select name="penghasilan_ibu" class="w-full min-h-[44px] px-3 py-2 border border-border-control rounded-md bg-surface-card focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary">
                    @foreach (['<1jt', '1-2jt', '2-3jt', '3-5jt', '>5jt'] as $opsi)
                        <option value="{{ $opsi }}" @selected(old('penghasilan_ibu', $row?->orangTua?->penghasilan_ibu) === $opsi)>{{ $opsi }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
</div>
