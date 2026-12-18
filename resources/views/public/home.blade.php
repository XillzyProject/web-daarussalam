<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $profil_sekolah->nama_sekolah ?? 'RA Daarussalam' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="bg-brand-primary text-white">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-4 py-3">
            <a href="{{ route('public.home') }}" class="flex min-h-[44px] items-center gap-3">
                <img src="/assets/images/logo-ra-daarussalam.png" alt="Logo RA Daarussalam" class="h-10 w-10 rounded-md bg-white object-contain p-1">
                <span class="text-lg font-semibold">{{ $profil_sekolah->nama_sekolah ?? 'RA Daarussalam' }}</span>
            </a>
            <nav class="flex items-center gap-1 text-sm font-medium">
                <a href="#cek-status" class="inline-flex min-h-[44px] items-center rounded-md px-3 hover:bg-brand-hover">Cek Status</a>
                <a href="{{ route('public.daftar.index') }}" class="inline-flex min-h-[44px] items-center rounded-md bg-white px-4 font-semibold text-brand-primary hover:bg-brand-tint">Daftar</a>
            </nav>
        </div>
    </header>

    <section class="bg-gradient-to-b from-brand-tint to-surface-canvas">
        <div class="mx-auto grid max-w-6xl items-center gap-8 px-4 py-10 sm:py-14 lg:grid-cols-2">
            <div>
                @if ($tahun_ajaran)
                    <p class="text-sm font-semibold text-brand-accent">PPDB Tahun Ajaran {{ $tahun_ajaran->nama_tahun }}</p>
                @endif
                <h1 class="mt-2 text-4xl font-bold leading-tight tracking-tight text-brand-primary sm:text-5xl">
                    {{ $profil_sekolah->nama_sekolah ?? 'RA Daarussalam' }}
                </h1>
                <p class="mt-4 text-base text-text-muted">{{ $profil_sekolah->alamat ?? 'Jl. Raya Daarussalam No. 1, Cimahi' }}</p>

                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('public.daftar.index') }}" class="inline-flex min-h-[44px] items-center rounded-md bg-brand-primary px-6 py-2 font-semibold text-white hover:bg-brand-hover">Daftar Sekarang</a>
                    <a href="#cek-status" class="inline-flex min-h-[44px] items-center rounded-md border border-accent-rose bg-brand-tint px-4 py-2 font-semibold text-brand-primary hover:bg-[#E8DDE2]">Cek Status</a>
                </div>

                <dl class="mt-8 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-lg border border-border-default bg-surface-card p-4 shadow-sm">
                        <dt class="text-xs font-medium text-text-muted">Sisa kursi Kelas A</dt>
                        <dd class="mt-1 text-2xl font-bold text-brand-primary">{{ $remaining_seats['A'] ?? 0 }}</dd>
                    </div>
                    <div class="rounded-lg border border-border-default bg-surface-card p-4 shadow-sm">
                        <dt class="text-xs font-medium text-text-muted">Sisa kursi Kelas B</dt>
                        <dd class="mt-1 text-2xl font-bold text-brand-primary">{{ $remaining_seats['B'] ?? 0 }}</dd>
                    </div>
                </dl>
            </div>

            <figure class="m-0">
                <img src="/assets/images/illustrations/hero-ra-daarussalam.jpg" alt="Guru RA Daarussalam menyambut peserta didik menuju ruang kelas belajar" width="960" height="644" fetchpriority="high" class="w-full rounded-xl border border-border-default object-cover" style="aspect-ratio: 960 / 644;">
            </figure>
        </div>
    </section>

    <main class="mx-auto max-w-6xl px-4 py-8">
        @if (session('error'))
            <div class="mb-5 rounded-lg border border-[#F5C2C0] bg-[#FEECEB] p-4 text-sm text-status-error">{{ session('error') }}</div>
        @endif
        @if (session('success'))
            <div class="mb-5 rounded-lg border border-[#B7DFC4] bg-[#EAF6EE] p-4 text-sm text-status-success">
                <p class="text-base font-semibold">{{ session('success') }}</p>
                <p class="mt-1">Simpan nomor pendaftaran Anda untuk cek status.</p>
                <h3 class="mt-4 font-semibold">Instruksi Pembayaran</h3>
                <ul class="mt-1 list-disc space-y-1 pl-5">
                    <li>Pembayaran dilakukan di kantor TU RA Daarussalam setelah verifikasi berkas.</li>
                    <li>Biaya total Rp1.300.000, dapat diangsur maksimal 3 kali.</li>
                    <li>Angsuran pertama minimal Rp100.000.</li>
                </ul>
                <h3 class="mt-4 font-semibold">Panduan Unggah Dokumen</h3>
                <ul class="mt-1 list-disc space-y-1 pl-5">
                    <li>Kartu Keluarga (KK), Akta Kelahiran, KTP Ayah dan Ibu.</li>
                    <li>Berkas diserahkan atau diunggah saat verifikasi di kantor TU.</li>
                </ul>
            </div>
        @endif

        <!-- School Profile -->
        <section id="profil" class="mb-10">
            <h2 class="border-b border-border-default pb-2 text-2xl font-semibold text-brand-primary">Profil Sekolah</h2>
            <div class="mt-4 rounded-lg border border-border-default bg-surface-card p-5 shadow-sm">
                @if ($profil_sekolah)
                    <dl class="grid gap-3 sm:grid-cols-2">
                        <div><dt class="text-sm text-text-muted">Nama</dt><dd class="font-medium">{{ $profil_sekolah->nama_sekolah }}</dd></div>
                        <div><dt class="text-sm text-text-muted">NPSN</dt><dd class="font-medium">{{ $profil_sekolah->npsn ?? '-' }}</dd></div>
                        <div><dt class="text-sm text-text-muted">Alamat</dt><dd class="font-medium">{{ $profil_sekolah->alamat }}</dd></div>
                        <div><dt class="text-sm text-text-muted">Telepon</dt><dd class="font-medium">{{ $profil_sekolah->telepon ?? '-' }}</dd></div>
                        <div><dt class="text-sm text-text-muted">Email</dt><dd class="font-medium">{{ $profil_sekolah->email ?? '-' }}</dd></div>
                        <div><dt class="text-sm text-text-muted">Kepala Sekolah</dt><dd class="font-medium">{{ $profil_sekolah->kepala_sekolah ?? '-' }}</dd></div>
                    </dl>
                @else
                    <p class="text-sm text-text-muted">Data profil sekolah belum tersedia.</p>
                @endif
            </div>
        </section>

        <!-- Active Academic Year & Wave -->
        <section class="mb-10">
            <h2 class="border-b border-border-default pb-2 text-2xl font-semibold text-brand-primary">Informasi Pendaftaran</h2>
            <div class="mt-4 rounded-lg border border-border-default bg-surface-card p-5 shadow-sm">
                @if ($tahun_ajaran)
                    <dl class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <dt class="text-sm text-text-muted">Tahun Ajaran Aktif</dt>
                            <dd class="font-medium">{{ $tahun_ajaran->nama_tahun }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-text-muted">Gelombang Berlangsung</dt>
                            <dd class="font-medium">
                                @if ($gelombang)
                                    {{ $gelombang->nama_gelombang }}
                                    <span class="block text-sm font-normal text-text-muted">{{ $gelombang->tanggal_mulai }} s.d. {{ $gelombang->tanggal_selesai }}</span>
                                @else
                                    Tidak ada gelombang yang dibuka saat ini
                                @endif
                            </dd>
                        </div>
                    </dl>
                @else
                    <p class="text-sm text-text-muted">Tidak ada tahun ajaran aktif.</p>
                @endif
            </div>
        </section>

        <!-- Quota Status -->
        <section class="mb-10">
            <h2 class="border-b border-border-default pb-2 text-2xl font-semibold text-brand-primary">Sisa Kuota</h2>
            <div class="mt-4 rounded-lg border border-border-default bg-surface-card p-5 shadow-sm">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="rounded-lg border border-border-default bg-brand-tint p-4 text-center">
                        <div class="text-3xl font-bold text-brand-primary">{{ $remaining_seats['A'] ?? 0 }}</div>
                        <div class="mt-1 text-sm text-text-muted">Kelas A</div>
                    </div>
                    <div class="rounded-lg border border-border-default bg-brand-tint p-4 text-center">
                        <div class="text-3xl font-bold text-brand-primary">{{ $remaining_seats['B'] ?? 0 }}</div>
                        <div class="mt-1 text-sm text-text-muted">Kelas B</div>
                    </div>
                </div>
                @if ($tahun_ajaran && ($remaining_seats['A'] > 0 || $remaining_seats['B'] > 0))
                    <div class="mt-5 text-center">
                        <a href="{{ route('public.daftar.index') }}" class="inline-flex min-h-[44px] items-center rounded-md bg-brand-primary px-6 py-2 font-semibold text-white hover:bg-brand-hover">Daftar Sekarang</a>
                    </div>
                @elseif ($tahun_ajaran)
                    <p class="mt-5 text-center text-sm text-text-muted">Kuota penuh untuk kedua kelas.</p>
                @endif
            </div>
        </section>

        <!-- Cek Status -->
        <section id="cek-status" class="mb-10 scroll-mt-24">
            <div class="mx-auto max-w-3xl">
                <div class="overflow-hidden rounded-lg border border-border-default bg-surface-card shadow-md">
                    <div class="bg-brand-primary px-6 py-5 text-white">
                        <h2 class="text-2xl font-semibold">Cek Status Pendaftaran</h2>
                        <p class="mt-1 text-sm text-white/80">Masukkan NIK Anak dan 4 digit terakhir No. HP/WA yang terdaftar.</p>
                    </div>
                    <div class="p-6 sm:p-8">
                        @if ($errors->any())
                            <div role="alert" class="mb-5 rounded-lg border border-[#F5C2C0] bg-[#FEECEB] p-4 text-sm text-status-error">
                                <ul class="list-disc space-y-1 pl-5">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('public.cek-status.store') }}" class="grid gap-5">
                            @csrf

                            <div>
                                <label for="nik_anak" class="block text-sm font-medium">NIK Anak <span class="text-status-error" aria-hidden="true">*</span></label>
                                <input type="text" name="nik_anak" id="nik_anak" required maxlength="16" inputmode="numeric" placeholder="16 digit angka" autocomplete="off" value="{{ old('nik_anak') }}" class="mt-1.5 block min-h-[44px] w-full rounded-md border border-border-control bg-white px-3 py-2 font-mono text-base focus:border-brand-primary focus:outline-none focus:ring-2 focus:ring-brand-primary/25" @error('nik_anak') aria-invalid="true" @enderror>
                                <p class="mt-1 text-xs text-text-muted">Nomor Induk Kependudukan 16 digit</p>
                                @error('nik_anak')
                                    <p class="mt-1 text-xs text-status-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="no_hp_wa_last4" class="block text-sm font-medium">4 Digit Terakhir No. HP <span class="text-status-error" aria-hidden="true">*</span></label>
                                <input type="text" name="no_hp_wa_last4" id="no_hp_wa_last4" required maxlength="4" minlength="4" inputmode="numeric" placeholder="Contoh: 7890" autocomplete="off" value="{{ old('no_hp_wa_last4') }}" class="mt-1.5 block min-h-[44px] w-full rounded-md border border-border-control bg-white px-3 py-2 font-mono text-base focus:border-brand-primary focus:outline-none focus:ring-2 focus:ring-brand-primary/25" @error('no_hp_wa_last4') aria-invalid="true" @enderror>
                                <p class="mt-1 text-xs text-text-muted">4 digit terakhir nomor HP/WA yang terdaftar</p>
                                @error('no_hp_wa_last4')
                                    <p class="mt-1 text-xs text-status-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <button type="submit" class="inline-flex min-h-[44px] items-center justify-center rounded-md bg-brand-primary px-6 py-2 font-semibold text-white hover:bg-brand-hover">Cek Status</button>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        <!-- Kurikulum -->
        @if ($kurikulum_materi->count())
        <section class="mb-10">
            <h2 class="border-b border-border-default pb-2 text-2xl font-semibold text-brand-primary">Kurikulum & Materi</h2>
            <div class="mt-4 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($kurikulum_materi as $km)
                    <article class="rounded-lg border border-border-default bg-surface-card p-5 shadow-sm">
                        <h3 class="font-semibold">{{ $km->nama_materi }}</h3>
                        <p class="mt-1 text-sm text-text-muted">{{ $km->deskripsi }}</p>
                    </article>
                @endforeach
            </div>
        </section>
        @endif

        <!-- Fasilitas -->
        @if ($fasilitas->count())
        <section class="mb-10">
            <h2 class="border-b border-border-default pb-2 text-2xl font-semibold text-brand-primary">Fasilitas</h2>
            <div class="mt-4 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($fasilitas as $f)
                    <article class="rounded-lg border border-border-default bg-surface-card p-5 shadow-sm">
                        <h3 class="font-semibold">{{ $f->nama_fasilitas }}</h3>
                        <p class="mt-1 text-sm text-text-muted">{{ $f->keterangan ?? '' }}</p>
                    </article>
                @endforeach
            </div>
        </section>
        @endif

        <!-- Guru -->
        @if ($guru->count())
        <section class="mb-10">
            <h2 class="border-b border-border-default pb-2 text-2xl font-semibold text-brand-primary">Guru & Staf</h2>
            <div class="mt-4 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($guru as $g)
                    <article class="rounded-lg border border-border-default bg-surface-card p-5 shadow-sm">
                        <h3 class="font-semibold">{{ $g->nama_guru }}</h3>
                        <p class="mt-1 text-sm text-text-muted">{{ $g->jabatan ?? '' }} - {{ $g->pendidikan_terakhir ?? '' }}</p>
                    </article>
                @endforeach
            </div>
        </section>
        @endif

        <!-- Berita & Agenda -->
        @if ($berita_agenda->count())
        <section class="mb-10">
            <h2 class="border-b border-border-default pb-2 text-2xl font-semibold text-brand-primary">Berita & Agenda Terbaru</h2>
            <div class="mt-4 grid gap-4 md:grid-cols-2">
                @foreach ($berita_agenda as $ba)
                    <article class="rounded-lg border border-border-default bg-surface-card p-5 shadow-sm">
                        <h3 class="font-semibold">{{ $ba->judul }}</h3>
                        <p class="mt-1 text-sm text-text-muted">{{ $ba->tanggal_mulai?->format('d/m/Y') }} - {{ $ba->jenis }}</p>
                        <p class="mt-2 text-sm">{{ Str::limit($ba->konten, 150) }}</p>
                    </article>
                @endforeach
            </div>
        </section>
        @endif

        <!-- Prestasi Siswa -->
        @if ($prestasi_siswa->count())
        <section class="mb-10">
            <h2 class="border-b border-border-default pb-2 text-2xl font-semibold text-brand-primary">Prestasi Siswa</h2>
            <div class="mt-4 grid gap-4 md:grid-cols-2">
                @foreach ($prestasi_siswa as $ps)
                    <article class="rounded-lg border border-border-default bg-surface-card p-5 shadow-sm">
                        <h3 class="font-semibold">{{ $ps->nama_prestasi }}</h3>
                        <p class="mt-1 text-sm text-text-muted">{{ $ps->tingkat }} - {{ $ps->tahun }}</p>
                        <p class="mt-2 text-sm">{{ $ps->deskripsi }}</p>
                    </article>
                @endforeach
            </div>
        </section>
        @endif
    </main>

    <footer class="bg-brand-primary text-white">
        <div class="mx-auto grid max-w-6xl gap-6 px-4 py-8 sm:grid-cols-3">
            <div>
                <p class="font-semibold">{{ $profil_sekolah->nama_sekolah ?? 'RA Daarussalam' }}</p>
                <p class="mt-1 text-sm text-white/80">{{ $profil_sekolah->alamat ?? 'Jl. Raya Daarussalam No. 1, Cimahi' }}</p>
            </div>
            <div class="text-sm">
                <p class="font-semibold">Kontak</p>
                <p class="mt-1 text-white/80">{{ $profil_sekolah->telepon ?? '-' }}</p>
                <p class="text-white/80">{{ $profil_sekolah->email ?? '-' }}</p>
            </div>
            <nav class="flex flex-col gap-1 text-sm">
                <a href="{{ route('public.daftar.index') }}" class="inline-flex min-h-[44px] items-center text-white/90 hover:text-white">Formulir Pendaftaran</a>
                <a href="#cek-status" class="inline-flex min-h-[44px] items-center text-white/90 hover:text-white">Cek Status Pendaftaran</a>
            </nav>
        </div>
    </footer>
</body>
</html>
