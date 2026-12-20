@php
    $row = $pendaftaran ?? null;

    // Mode Edit: controller hanya mengirim $pendaftaran (relasi tahunAjaran & gelombang sudah dimuat),
    // sedangkan mode Create mengirim daftar lengkap. Keduanya dinormalkan di sini.
    $daftarTahun = $daftarTahun ?? ($row ? collect([$row->tahunAjaran])->filter()->values() : collect());
    $daftarGelombang = $daftarGelombang ?? ($row ? collect([$row->gelombang])->filter()->values() : collect());
    $tahunAktif = $tahunAktif ?? null;

    $in = 'w-full min-h-[44px] rounded-md border border-border-control bg-surface-card px-3.5 py-2 text-sm text-text-primary placeholder:text-text-muted tabular-nums focus:border-brand-primary focus:outline-none focus:ring-2 focus:ring-brand-primary';
    $inDis = ' disabled:bg-surface-canvas disabled:text-text-muted disabled:cursor-not-allowed disabled:opacity-75';
    $lbl = 'mb-1.5 block text-sm font-semibold text-text-primary';
    $lblDis = 'mb-1.5 block text-sm font-semibold text-text-muted';
    $err = 'mt-1.5 text-sm text-status-error';
    $lingkaran = 'flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand-primary text-sm font-semibold text-white tabular-nums';
    $judulSeksi = 'text-lg font-semibold text-text-primary';
@endphp

{{-- SEKSI 1: PENEMPATAN PENDAFTARAN --}}
<section aria-labelledby="seksi-1" class="flex flex-col gap-5">
    <div class="flex items-center gap-3">
        <span class="{{ $lingkaran }}" aria-hidden="true">1</span>
        <h2 id="seksi-1" class="{{ $judulSeksi }}">Penempatan Pendaftaran</h2>
    </div>

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
        <div>
            <label for="tahun_ajaran_id" class="{{ $row ? $lblDis : $lbl }}">Tahun ajaran</label>
            <select name="tahun_ajaran_id" id="tahun_ajaran_id" class="{{ $in }}{{ $inDis }}" @disabled($row)>
                @foreach ($daftarTahun as $tahun)
                    <option value="{{ $tahun->id }}" @selected(old('tahun_ajaran_id', $row?->tahun_ajaran_id ?? optional($tahunAktif)->id) == $tahun->id)>
                        {{ $tahun->nama_tahun }}{{ $tahun->is_active ? ' (aktif)' : '' }}
                    </option>
                @endforeach
            </select>
            @if ($row)<input type="hidden" name="tahun_ajaran_id" value="{{ $row->tahun_ajaran_id }}">@endif
            @if ($row)<p class="mt-1.5 text-xs text-text-muted">Terkunci saat mode Edit.</p>@endif
            @error('tahun_ajaran_id')
                <p class="{{ $err }}">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="gelombang_id" class="{{ $row ? $lblDis : $lbl }}">Gelombang</label>
            <select name="gelombang_id" id="gelombang_id" class="{{ $in }}{{ $inDis }}" @disabled($row)>
                @foreach ($daftarGelombang as $gelombang)
                    <option value="{{ $gelombang->id }}" @selected(old('gelombang_id', $row?->gelombang_id ?? '') == $gelombang->id)>
                        {{ optional($gelombang->tahunAjaran)->nama_tahun }} — {{ $gelombang->nama_gelombang }}
                    </option>
                @endforeach
            </select>
            @if ($row)<input type="hidden" name="gelombang_id" value="{{ $row->gelombang_id }}">@endif
            @if ($row)<p class="mt-1.5 text-xs text-text-muted">Terkunci saat mode Edit.</p>@endif
            @error('gelombang_id')
                <p class="{{ $err }}">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="kelompok_belajar" class="{{ $lbl }}">Kelompok Belajar Pilihan <span class="font-normal text-text-muted">(fleksibel tanpa mengunci usia)</span></label>
            <select name="kelompok_belajar" id="kelompok_belajar" class="{{ $in }}">
                <option value="A" @selected(old('kelompok_belajar', $row?->kelompok_belajar ?? 'A') === 'A')>Kelompok A</option>
                <option value="B" @selected(old('kelompok_belajar', $row?->kelompok_belajar ?? 'A') === 'B')>Kelompok B</option>
            </select>
            <p class="mt-1.5 text-xs text-text-muted">Kelas A/B bebas dipilih sesuai kesiapan anak, tidak dikunci oleh usia.</p>
            @error('kelompok_belajar')
                <p class="{{ $err }}">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="jalur_tampil" class="{{ $lblDis }}">Jalur Pendaftaran</label>
            <input type="text" id="jalur_tampil" value="Offline (Walk-in TU)" disabled
                class="min-h-[44px] w-full rounded-md border border-border-default bg-surface-canvas px-3.5 py-2 text-sm text-text-muted opacity-75 disabled:cursor-not-allowed">
        </div>

        <div class="md:col-span-2">
            <label for="token_tampil" class="{{ $lblDis }}">Nomor Token</label>
            <input type="text" id="token_tampil" value="{{ $row ? $row->no_pendaftaran : 'Otomatis dibuat saat simpan' }}" disabled
                class="min-h-[44px] w-full rounded-md border border-border-default bg-surface-canvas px-3.5 py-2 font-mono text-xs tabular-nums text-text-muted opacity-75 disabled:cursor-not-allowed">
        </div>
    </div>
</section>

<hr class="border-border-default">

{{-- SEKSI 2: BIODATA CALON PESERTA DIDIK --}}
<section aria-labelledby="seksi-2" class="flex flex-col gap-5">
    <div class="flex items-center gap-3">
        <span class="{{ $lingkaran }}" aria-hidden="true">2</span>
        <h2 id="seksi-2" class="{{ $judulSeksi }}">Biodata Calon Peserta Didik</h2>
    </div>

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
        <div>
            <label for="nama_lengkap" class="{{ $lbl }}">Nama lengkap <span class="text-status-error" aria-hidden="true">*</span></label>
            <input type="text" name="nama_lengkap" id="nama_lengkap" required placeholder="Sesuai Akta Kelahiran" value="{{ old('nama_lengkap', $row?->nama_lengkap) }}" class="{{ $in }}">
            @error('nama_lengkap')
                <p class="{{ $err }}">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="nama_panggilan" class="{{ $lbl }}">Nama panggilan <span class="text-status-error" aria-hidden="true">*</span></label>
            <input type="text" name="nama_panggilan" id="nama_panggilan" required placeholder="Nama sehari-hari" value="{{ old('nama_panggilan', $row?->nama_panggilan) }}" class="{{ $in }}">
            @error('nama_panggilan')
                <p class="{{ $err }}">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="nik_anak" class="{{ $lbl }}">NIK anak (16 angka) <span class="text-status-error" aria-hidden="true">*</span></label>
            <input type="text" name="nik_anak" id="nik_anak" maxlength="16" inputmode="numeric" required placeholder="3201xxxxxxxxxxxx" value="{{ old('nik_anak', $row?->nik_anak) }}" class="{{ $in }} font-mono">
            @error('nik_anak')
                <p class="{{ $err }}">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="no_akta_lahir" class="{{ $lbl }}">No. akta lahir <span class="text-status-error" aria-hidden="true">*</span></label>
            <input type="text" name="no_akta_lahir" id="no_akta_lahir" required placeholder="Contoh: 3201-LT-xxxx" value="{{ old('no_akta_lahir', $row?->no_akta_lahir) }}" class="{{ $in }} font-mono">
            @error('no_akta_lahir')
                <p class="{{ $err }}">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="tempat_lahir" class="{{ $lbl }}">Tempat lahir <span class="text-status-error" aria-hidden="true">*</span></label>
            <input type="text" name="tempat_lahir" id="tempat_lahir" required placeholder="Contoh: Bogor" value="{{ old('tempat_lahir', $row?->tempat_lahir) }}" class="{{ $in }}">
            @error('tempat_lahir')
                <p class="{{ $err }}">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="tanggal_lahir" class="{{ $lbl }}">Tanggal lahir <span class="text-status-error" aria-hidden="true">*</span></label>
            <input type="date" name="tanggal_lahir" id="tanggal_lahir" required aria-describedby="hint_tanggal_lahir" value="{{ old('tanggal_lahir', optional($row?->tanggal_lahir)->format('Y-m-d')) }}" class="{{ $in }}">
            <p id="hint_tanggal_lahir" class="mt-1.5 text-xs text-text-muted">Minimal usia 48 bulan per 1 Juli, tanpa batas usia maksimum.</p>
            @error('tanggal_lahir')
                <p class="{{ $err }}">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="jenis_kelamin" class="{{ $lbl }}">Jenis kelamin <span class="text-status-error" aria-hidden="true">*</span></label>
            <select name="jenis_kelamin" id="jenis_kelamin" required class="{{ $in }}">
                <option value="L" @selected(old('jenis_kelamin', $row?->jenis_kelamin) === 'L')>Laki-laki</option>
                <option value="P" @selected(old('jenis_kelamin', $row?->jenis_kelamin) === 'P')>Perempuan</option>
            </select>
            @error('jenis_kelamin')
                <p class="{{ $err }}">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="ukuran_seragam" class="{{ $lbl }}">Ukuran seragam <span class="text-status-error" aria-hidden="true">*</span></label>
            <select name="ukuran_seragam" id="ukuran_seragam" required class="{{ $in }}">
                @foreach (['S' => 'S (Kecil)', 'M' => 'M (Sedang)', 'L' => 'L (Besar)', 'XL' => 'XL (Ekstra Besar)'] as $ukuran => $labelUkuran)
                    <option value="{{ $ukuran }}" @selected(old('ukuran_seragam', $row?->ukuran_seragam) === $ukuran)>{{ $labelUkuran }}</option>
                @endforeach
            </select>
            @error('ukuran_seragam')
                <p class="{{ $err }}">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label for="anak_ke" class="{{ $lbl }}">Anak ke- <span class="text-status-error" aria-hidden="true">*</span></label>
                <input type="number" name="anak_ke" id="anak_ke" min="1" required value="{{ old('anak_ke', $row?->anak_ke) }}" class="{{ $in }}">
                @error('anak_ke')
                    <p class="{{ $err }}">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="jumlah_saudara" class="{{ $lbl }}">Jumlah saudara <span class="text-status-error" aria-hidden="true">*</span></label>
                <input type="number" name="jumlah_saudara" id="jumlah_saudara" min="0" max="20" required value="{{ old('jumlah_saudara', $row?->jumlah_saudara) }}" class="{{ $in }}">
                @error('jumlah_saudara')
                    <p class="{{ $err }}">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="md:col-span-2">
            <label for="alamat_lengkap" class="{{ $lbl }}">Alamat lengkap <span class="text-status-error" aria-hidden="true">*</span></label>
            <textarea name="alamat_lengkap" id="alamat_lengkap" rows="2" required placeholder="Jalan, RT/RW, Desa/Kelurahan, Kecamatan, Kabupaten/Kota" class="{{ $in }}">{{ old('alamat_lengkap', $row?->alamat_lengkap) }}</textarea>
            @error('alamat_lengkap')
                <p class="{{ $err }}">{{ $message }}</p>
            @enderror
        </div>
    </div>
</section>

<hr class="border-border-default">

{{-- SEKSI 3: DATA ORANG TUA / WALI --}}
<section aria-labelledby="seksi-3" class="flex flex-col gap-6">
    <div class="flex items-center gap-3">
        <span class="{{ $lingkaran }}" aria-hidden="true">3</span>
        <h2 id="seksi-3" class="{{ $judulSeksi }}">Data Orang Tua / Wali</h2>
    </div>

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
        <div>
            <label for="no_kk" class="{{ $lbl }}">No. KK (16 angka) <span class="text-status-error" aria-hidden="true">*</span></label>
            <input type="text" name="no_kk" id="no_kk" maxlength="16" inputmode="numeric" required placeholder="3201xxxxxxxxxxxx" value="{{ old('no_kk', $row?->orangTua?->no_kk) }}" class="{{ $in }} font-mono">
            @error('no_kk')
                <p class="{{ $err }}">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="no_hp_wa" class="{{ $lbl }}">No. HP / WhatsApp <span class="text-status-error" aria-hidden="true">*</span></label>
            <input type="text" name="no_hp_wa" id="no_hp_wa" required placeholder="08xxxxxxxxxx atau +62…" value="{{ old('no_hp_wa', $row?->orangTua?->no_hp_wa) }}" class="{{ $in }} font-mono">
            <p class="mt-1.5 text-xs text-text-muted">Otomatis dinormalisasi ke format 08xx.</p>
            @error('no_hp_wa')
                <p class="{{ $err }}">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="flex flex-col gap-4 border-t border-border-default pt-4">
        <h3 class="text-xs font-semibold uppercase tracking-wide text-brand-accent">Data Ayah Kandung / Wali</h3>
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div>
                <label for="nama_ayah" class="{{ $lbl }}">Nama lengkap ayah <span class="text-status-error" aria-hidden="true">*</span></label>
                <input type="text" name="nama_ayah" id="nama_ayah" required value="{{ old('nama_ayah', $row?->orangTua?->nama_ayah) }}" class="{{ $in }}">
                @error('nama_ayah')
                    <p class="{{ $err }}">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="nik_ayah" class="{{ $lbl }}">NIK ayah (16 angka) <span class="text-status-error" aria-hidden="true">*</span></label>
                <input type="text" name="nik_ayah" id="nik_ayah" maxlength="16" inputmode="numeric" required value="{{ old('nik_ayah', $row?->orangTua?->nik_ayah) }}" class="{{ $in }} font-mono">
                @error('nik_ayah')
                    <p class="{{ $err }}">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="pekerjaan_ayah" class="{{ $lbl }}">Pekerjaan ayah <span class="text-status-error" aria-hidden="true">*</span></label>
                <input type="text" name="pekerjaan_ayah" id="pekerjaan_ayah" required placeholder="Karyawan / Wiraswasta" value="{{ old('pekerjaan_ayah', $row?->orangTua?->pekerjaan_ayah) }}" class="{{ $in }}">
                @error('pekerjaan_ayah')
                    <p class="{{ $err }}">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="penghasilan_ayah" class="{{ $lbl }}">Penghasilan ayah <span class="text-status-error" aria-hidden="true">*</span></label>
                <select name="penghasilan_ayah" id="penghasilan_ayah" required class="{{ $in }}">
                    @foreach (['<1jt' => '< 1 Juta', '1-2jt' => '1 - 2 Juta', '2-3jt' => '2 - 3 Juta', '3-5jt' => '3 - 5 Juta', '>5jt' => '> 5 Juta'] as $opsi => $labelOpsi)
                        <option value="{{ $opsi }}" @selected(old('penghasilan_ayah', $row?->orangTua?->penghasilan_ayah) === $opsi)>{{ $labelOpsi }}</option>
                    @endforeach
                </select>
                @error('penghasilan_ayah')
                    <p class="{{ $err }}">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>

    <div class="flex flex-col gap-4 border-t border-border-default pt-4">
        <h3 class="text-xs font-semibold uppercase tracking-wide text-brand-accent">Data Ibu Kandung / Wali</h3>
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div>
                <label for="nama_ibu" class="{{ $lbl }}">Nama lengkap ibu <span class="text-status-error" aria-hidden="true">*</span></label>
                <input type="text" name="nama_ibu" id="nama_ibu" required value="{{ old('nama_ibu', $row?->orangTua?->nama_ibu) }}" class="{{ $in }}">
                @error('nama_ibu')
                    <p class="{{ $err }}">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="nik_ibu" class="{{ $lbl }}">NIK ibu (16 angka) <span class="text-status-error" aria-hidden="true">*</span></label>
                <input type="text" name="nik_ibu" id="nik_ibu" maxlength="16" inputmode="numeric" required value="{{ old('nik_ibu', $row?->orangTua?->nik_ibu) }}" class="{{ $in }} font-mono">
                @error('nik_ibu')
                    <p class="{{ $err }}">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="pekerjaan_ibu" class="{{ $lbl }}">Pekerjaan ibu <span class="text-status-error" aria-hidden="true">*</span></label>
                <input type="text" name="pekerjaan_ibu" id="pekerjaan_ibu" required placeholder="IRT / Karyawan" value="{{ old('pekerjaan_ibu', $row?->orangTua?->pekerjaan_ibu) }}" class="{{ $in }}">
                @error('pekerjaan_ibu')
                    <p class="{{ $err }}">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="penghasilan_ibu" class="{{ $lbl }}">Penghasilan ibu <span class="text-status-error" aria-hidden="true">*</span></label>
                <select name="penghasilan_ibu" id="penghasilan_ibu" required class="{{ $in }}">
                    @foreach (['<1jt' => '< 1 Juta', '1-2jt' => '1 - 2 Juta', '2-3jt' => '2 - 3 Juta', '3-5jt' => '3 - 5 Juta', '>5jt' => '> 5 Juta'] as $opsi => $labelOpsi)
                        <option value="{{ $opsi }}" @selected(old('penghasilan_ibu', $row?->orangTua?->penghasilan_ibu) === $opsi)>{{ $labelOpsi }}</option>
                    @endforeach
                </select>
                @error('penghasilan_ibu')
                    <p class="{{ $err }}">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>
</section>

<hr class="border-border-default">

{{-- SEKSI 4: PERNYATAAN & AKSI --}}
<section aria-labelledby="seksi-4" class="flex flex-col gap-5">
    <div class="flex items-center gap-3">
        <span class="{{ $lingkaran }}" aria-hidden="true">4</span>
        <h2 id="seksi-4" class="{{ $judulSeksi }}">Pernyataan &amp; Simpan Data</h2>
    </div>

    <label for="pernyataan_luring" class="inline-flex min-h-[44px] cursor-pointer items-start gap-3">
        <input type="checkbox" id="pernyataan_luring" checked class="mt-0.5 h-5 w-5 shrink-0 rounded-sm border border-border-control accent-brand-primary focus:ring-2 focus:ring-brand-primary">
        <span class="text-sm text-text-primary">Data luring ini telah dicatat sesuai berkas fisik dan keterangan orang tua/wali yang hadir di ruang TU RA Daarussalam.</span>
    </label>

    <div class="flex flex-col-reverse items-stretch justify-between gap-3 border-t border-border-default pt-4 sm:flex-row sm:items-center">
        <a href="{{ $cancelUrl ?? route('admin.pendaftaran.index') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-md border border-border-control bg-surface-card px-6 py-2.5 text-sm font-semibold text-text-primary transition-colors hover:bg-brand-tint focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary focus-visible:ring-offset-2">Batal</a>
        <button type="submit" class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-md bg-brand-primary px-6 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-brand-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary focus-visible:ring-offset-2">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 4.5h11l3 3V20H5zM8 4.5V9h7M8 20v-5h8v5" />
            </svg>
            <span>{{ $submitLabel ?? 'Simpan Pendaftaran Luring' }}</span>
        </button>
    </div>
</section>
