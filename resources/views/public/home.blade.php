<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $profil_sekolah->nama_sekolah ?? 'RA Daarussalam' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @php
        $namaSekolah = $profil_sekolah->nama_sekolah ?? 'RA Daarussalam';
        $kuotaA = (int) ($tahun_ajaran->kuota_kelas_a ?? 0);
        $kuotaB = (int) ($tahun_ajaran->kuota_kelas_b ?? 0);
        $sisaA = (int) ($remaining_seats['A'] ?? 0);
        $sisaB = (int) ($remaining_seats['B'] ?? 0);
        $terisi = fn (int $kuota, int $sisa) => max(0, $kuota - $sisa);
        $persen = fn (int $kuota, int $sisa) => $kuota > 0 ? min(100, max(0, round((($kuota - $sisa) / $kuota) * 100))) : 0;
        $tanggal = fn ($value) => $value ? \Illuminate\Support\Carbon::parse($value)->locale('id')->translatedFormat('j M Y') : null;
        $materiPerKategori = $kurikulum_materi->groupBy('kategori');
        $labelKategori = [
            'kurikulum' => 'Kurikulum',
            'program_harian' => 'Program Harian',
            'ekstrakurikuler' => 'Ekstrakurikuler',
        ];
    @endphp

    <header class="border-b border-border-default bg-brand-primary text-white">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-4 py-3">
            <a href="{{ route('public.home') }}" class="flex min-h-[44px] items-center gap-3">
                <img src="/assets/images/logo-ra-daarussalam.png" alt="Logo {{ $namaSekolah }}" class="h-10 w-10 rounded-md bg-white object-contain p-1">
                <span class="text-lg font-semibold">{{ $namaSekolah }}</span>
            </a>
            <nav class="flex items-center gap-1 text-sm font-medium">
                <a href="#cek-status" class="inline-flex min-h-[44px] items-center rounded-md px-3 hover:bg-brand-hover">Cek Status</a>
                <a href="{{ route('public.daftar.index') }}" class="inline-flex min-h-[44px] items-center rounded-md bg-white px-4 font-semibold text-brand-primary hover:bg-brand-tint">Daftar</a>
            </nav>
        </div>
    </header>

    <section class="bg-gradient-to-b from-brand-tint to-surface-canvas">
        <div class="mx-auto grid max-w-6xl items-center gap-10 px-4 py-10 sm:py-14 lg:grid-cols-[1.05fr_1fr]">
            <div>
                <h1 class="text-4xl font-bold leading-[1.1] tracking-tight text-brand-primary sm:text-5xl">
                    Pendaftaran Murid Baru
                </h1>
                <p class="mt-3 text-lg font-semibold text-brand-primary">{{ $namaSekolah }}@if ($tahun_ajaran) &middot; PPDB {{ $tahun_ajaran->nama_tahun }}@endif</p>
                <p class="mt-2 max-w-xl text-base leading-relaxed text-text-muted">
                    @if ($profil_sekolah?->visi)
                        {{ $profil_sekolah->visi }}
                    @elseif ($profil_sekolah?->alamat)
                        {{ $profil_sekolah->alamat }}
                    @endif
                </p>

                @if ($tahun_ajaran)
                    <div class="mt-6 text-sm text-text-muted">
                        <p class="font-semibold text-brand-primary">PPDB {{ $tahun_ajaran->nama_tahun }}</p>
                        <p class="mt-1">
                            @if ($gelombang)
                                {{ $gelombang->nama_gelombang }} dibuka {{ $tanggal($gelombang->tanggal_mulai) }}&ndash;{{ $tanggal($gelombang->tanggal_selesai) }}
                            @else
                                Belum ada gelombang dibuka
                            @endif
                        </p>
                    </div>
                @endif

                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('public.daftar.index') }}" class="inline-flex min-h-[44px] items-center rounded-md bg-brand-primary px-6 py-2 font-semibold text-white hover:bg-brand-hover">Daftar Sekarang</a>
                    <a href="#cek-status" class="inline-flex min-h-[44px] items-center rounded-md border border-accent-rose bg-brand-tint px-4 py-2 font-semibold text-brand-primary hover:bg-[#E8DDE2]">Cek Status</a>
                </div>

                <dl class="mt-8 grid gap-x-6 gap-y-5 sm:grid-cols-2">
                    @foreach ([['A', $sisaA, $kuotaA], ['B', $sisaB, $kuotaB]] as [$kelas, $sisa, $kuota])
                        <div>
                            <div class="flex items-baseline justify-between gap-2">
                                <dt class="text-sm font-medium text-text-muted">Terisi Kelas {{ $kelas }}</dt>
                                <dd class="text-sm text-text-muted"><span class="text-2xl font-bold text-brand-primary">{{ $terisi($kuota, $sisa) }}</span>@if ($kuota > 0)<span class="text-base font-medium"> dari {{ $kuota }}</span><span class="font-medium"> &middot; sisa {{ $sisa }}</span>@endif</dd>
                            </div>
                            @if ($kuota > 0)
                                <div class="mt-2 h-2 overflow-hidden rounded-full bg-brand-primary/10 ring-1 ring-inset ring-brand-primary/10" role="img" aria-label="Kursi Kelas {{ $kelas }} terisi {{ $persen($kuota, $sisa) }} persen, sisa {{ $sisa }}">
                                    <div class="h-full rounded-full {{ $sisa <= 0 ? 'bg-status-error' : 'bg-brand-accent' }}" style="width: {{ $persen($kuota, $sisa) }}%"></div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </dl>
            </div>

            <figure class="m-0">
                <img src="/assets/images/illustrations/hero-ra-daarussalam.jpg" alt="Guru RA Daarussalam menyambut peserta didik menuju ruang kelas belajar" width="960" height="644" fetchpriority="high" class="w-full rounded-xl border border-border-default object-cover shadow-sm" style="aspect-ratio: 960 / 644;">
            </figure>
        </div>
    </section>

    @if ($tahun_ajaran)
        <section class="bg-brand-primary text-white" aria-label="Ringkasan PPDB">
            <div class="mx-auto grid max-w-6xl gap-6 px-4 py-6 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-white/60">Tahun ajaran</p>
                    <p class="mt-1 font-semibold">{{ $tahun_ajaran->nama_tahun }}</p>
                </div>
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-white/60">Gelombang berlangsung</p>
                    <p class="mt-1 font-semibold">{{ $gelombang->nama_gelombang ?? 'Belum dibuka' }}</p>
                </div>
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-white/60">Total biaya pendidikan</p>
                    <p class="mt-1 font-semibold">Rp{{ number_format((int) $tahun_ajaran->total_biaya, 0, ',', '.') }}</p>
                </div>
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-white/60">Telepon kantor TU</p>
                    <p class="mt-1 font-semibold">@if ($profil_sekolah?->no_telepon)<a href="tel:{{ preg_replace('/[^0-9+]/', '', $profil_sekolah->no_telepon) }}" class="hover:underline">{{ $profil_sekolah->no_telepon }}</a>@else '-'@endif</p>
                </div>
            </div>
        </section>
    @endif

    <main class="mx-auto max-w-6xl px-4 py-10">
        @if (session('error'))
            <div class="mb-8 rounded-lg border border-[#F5C2C0] bg-[#FEECEB] p-4 text-sm text-status-error">{{ session('error') }}</div>
        @endif
        @if (session('success'))
            <div class="mb-8 rounded-lg border border-[#B7DFC4] bg-[#EAF6EE] p-4 text-sm text-status-success">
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

        <section id="profil" class="scroll-mt-24">
            <div class="grid items-start gap-8 lg:grid-cols-[1fr_1.15fr]">
                <figure class="m-0">
                    <img src="/assets/images/illustrations/gedung-ra-daarussalam.jpg" alt="Gedung RA Daarussalam" width="960" height="640" loading="lazy" class="w-full rounded-xl border border-border-default object-cover" style="aspect-ratio: 3 / 2;">
                </figure>
                <div>
                    <h2 class="text-2xl font-bold tracking-tight text-brand-primary sm:text-3xl">Tentang {{ $namaSekolah }}</h2>
                    @if ($profil_sekolah?->sejarah)
                        <p class="mt-3 text-sm leading-relaxed text-text-muted">{{ $profil_sekolah->sejarah }}</p>
                    @endif

                    @if ($profil_sekolah?->misi)
                        @php($butirMisi = preg_split('/\s*\d+\.\s*/', trim($profil_sekolah->misi), -1, PREG_SPLIT_NO_EMPTY))
                        <div class="mt-6">
                            <h3 class="text-sm font-semibold text-text-primary">Misi</h3>
                            @if (count($butirMisi) > 1)
                                <ol class="mt-2 list-decimal space-y-1 pl-5 text-sm leading-relaxed text-text-muted">
                                    @foreach ($butirMisi as $butir)
                                        <li>{{ $butir }}</li>
                                    @endforeach
                                </ol>
                            @else
                                <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-text-muted">{{ $profil_sekolah->misi }}</p>
                            @endif
                        </div>
                    @endif

                    @if ($profil_sekolah)
                        <dl class="mt-6 grid gap-x-6 gap-y-3 border-t border-border-default pt-5 text-sm sm:grid-cols-2">
                            <div class="flex justify-between gap-3 sm:block">
                                <dt class="text-text-muted">NPSN</dt>
                                <dd class="font-medium sm:mt-0.5">{{ $profil_sekolah->npsn ?? '-' }}</dd>
                            </div>
                            <div class="flex justify-between gap-3 sm:block">
                                <dt class="text-text-muted">NSM</dt>
                                <dd class="font-medium sm:mt-0.5">{{ $profil_sekolah->nsm ?? '-' }}</dd>
                            </div>
                            <div class="flex justify-between gap-3 sm:block">
                                <dt class="text-text-muted">Akreditasi</dt>
                                <dd class="font-medium sm:mt-0.5">{{ $profil_sekolah->akreditasi ?? '-' }}</dd>
                            </div>
                            <div class="flex justify-between gap-3 sm:block">
                                <dt class="text-text-muted">Jam operasional</dt>
                                <dd class="font-medium sm:mt-0.5">{{ $profil_sekolah->jam_operasional ?? '-' }}</dd>
                            </div>
                            <div class="flex justify-between gap-3 sm:col-span-2 sm:block">
                                <dt class="text-text-muted">Alamat</dt>
                                <dd class="text-right font-medium sm:mt-0.5 sm:text-left">{{ $profil_sekolah->alamat ?? '-' }}</dd>
                            </div>
                        </dl>
                    @else
                        <p class="mt-4 text-sm text-text-muted">Data profil sekolah belum tersedia.</p>
                    @endif
                </div>
            </div>
        </section>

        <section id="cek-status" class="mt-12 scroll-mt-24 rounded-xl border border-border-default bg-brand-tint/60 p-4 sm:p-8">
            <div class="mx-auto max-w-3xl">
                <h2 class="text-2xl font-bold tracking-tight text-brand-primary">Cek Status Pendaftaran</h2>
                <p class="mt-1 text-sm text-text-muted">Masukkan NIK Anak dan 4 digit terakhir No. HP/WA yang terdaftar.</p>

                <div class="mt-5 rounded-lg border border-border-default bg-surface-card p-5 shadow-sm sm:p-6">
                    @if ($errors->any())
                        <div role="alert" class="mb-5 rounded-lg border border-[#F5C2C0] bg-[#FEECEB] p-4 text-sm text-status-error">
                            <ul class="list-disc space-y-1 pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('public.cek-status.store') }}" class="grid gap-5 sm:grid-cols-2">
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

                        <div class="sm:col-span-2">
                            <button type="submit" class="inline-flex min-h-[44px] items-center justify-center rounded-md bg-brand-primary px-6 py-2 font-semibold text-white hover:bg-brand-hover">Cek Status</button>
                        </div>
                    </form>
                </div>
            </div>
        </section>

        @if ($kurikulum_materi->count())
            <section class="mt-12">
                <h2 class="text-2xl font-bold tracking-tight text-brand-primary sm:text-3xl">Kurikulum &amp; Program</h2>
                <div class="mt-6 grid gap-6 md:grid-cols-3">
                    @foreach ($labelKategori as $kategori => $label)
                        @if ($materiPerKategori->has($kategori))
                            <div class="rounded-xl border border-border-default bg-surface-card p-5">
                                <h3 class="text-sm font-semibold uppercase tracking-wide text-brand-accent">{{ $label }}</h3>
                                <dl class="mt-3 divide-y divide-border-default">
                                    @foreach ($materiPerKategori[$kategori] as $km)
                                        <div class="py-3 first:pt-0 last:pb-0">
                                            <dt class="font-medium text-text-primary">{{ $km->judul }}</dt>
                                            @if ($km->jadwal_atau_usia)
                                                <dd class="mt-0.5 font-mono text-xs text-text-muted">{{ $km->jadwal_atau_usia }}</dd>
                                            @endif
                                            @if ($km->deskripsi)
                                                <dd class="mt-1 text-sm leading-relaxed text-text-muted">{{ $km->deskripsi }}</dd>
                                            @endif
                                        </div>
                                    @endforeach
                                </dl>
                            </div>
                        @endif
                    @endforeach
                </div>
            </section>
        @endif

        @if ($fasilitas->count())
            <section class="mt-12">
                <h2 class="text-2xl font-bold tracking-tight text-brand-primary sm:text-3xl">Fasilitas</h2>
                <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($fasilitas as $f)
                        <article class="overflow-hidden rounded-xl border border-border-default bg-surface-card">
                            @if ($f->foto_path)
                                <img src="{{ asset($f->foto_path) }}" alt="{{ $f->nama_fasilitas }}" loading="lazy" class="h-40 w-full object-cover">
                            @endif
                            <div class="p-5">
                                <h3 class="font-semibold text-text-primary">{{ $f->nama_fasilitas }}</h3>
                                @if ($f->deskripsi)
                                    <p class="mt-1 text-sm leading-relaxed text-text-muted">{{ $f->deskripsi }}</p>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        @if ($guru->count())
            <section class="mt-12">
                <h2 class="text-2xl font-bold tracking-tight text-brand-primary sm:text-3xl">Guru &amp; Tenaga Pendidik</h2>
                <ul class="mt-6 grid gap-x-8 gap-y-5 sm:grid-cols-2">
                    @foreach ($guru as $g)
                        <li class="flex items-start gap-4 border-b border-border-default pb-5">
                            <span aria-hidden="true" class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-brand-tint text-base font-semibold text-brand-primary">
                                {{ Str::upper(Str::substr($g->nama_lengkap, 0, 1)) }}
                            </span>
                            <div>
                                <p class="font-semibold text-text-primary">{{ $g->nama_lengkap }}</p>
                                <p class="text-sm text-text-muted">{{ $g->jabatan }}@if ($g->pendidikan_terakhir) &middot; {{ $g->pendidikan_terakhir }}@endif</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif

        @if ($berita_agenda->count())
            <section class="mt-12">
                <h2 class="text-2xl font-bold tracking-tight text-brand-primary sm:text-3xl">Berita &amp; Agenda</h2>
                <div class="mt-6 grid gap-5 md:grid-cols-2">
                    @foreach ($berita_agenda as $ba)
                        <article class="rounded-xl border border-border-default bg-surface-card p-5">
                            <p class="text-xs font-semibold uppercase tracking-wide text-brand-accent">
                                {{ ucfirst($ba->jenis) }}@if ($ba->tanggal_kegiatan) &middot; {{ $ba->tanggal_kegiatan->format('d/m/Y') }}@endif
                            </p>
                            <h3 class="mt-2 font-semibold text-text-primary">{{ $ba->judul }}</h3>
                            @if ($ba->ringkasan)
                                <p class="mt-1 text-sm leading-relaxed text-text-muted">{{ $ba->ringkasan }}</p>
                            @elseif ($ba->isi_konten)
                                <p class="mt-1 text-sm leading-relaxed text-text-muted">{{ Str::limit(strip_tags($ba->isi_konten), 160) }}</p>
                            @endif
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        @if ($prestasi_siswa->count())
            <section class="mt-12">
                <h2 class="text-2xl font-bold tracking-tight text-brand-primary sm:text-3xl">Prestasi Siswa</h2>
                <ul class="mt-6 divide-y divide-border-default border-y border-border-default">
                    @foreach ($prestasi_siswa as $ps)
                        <li class="flex flex-wrap items-baseline justify-between gap-x-4 gap-y-1 py-4">
                            <div>
                                <p class="font-semibold text-text-primary">{{ $ps->nama_kegiatan }}</p>
                                <p class="text-sm text-text-muted">{{ $ps->nama_peraih }} &middot; {{ $ps->tingkat }} {{ $ps->tahun }}</p>
                            </div>
                            <span class="rounded-full bg-brand-tint px-3 py-1 text-xs font-semibold text-brand-primary">{{ $ps->peringkat }}</span>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif
    </main>

    <footer class="mt-4 bg-brand-primary text-white">
        <div class="mx-auto grid max-w-6xl gap-8 px-4 py-10 sm:grid-cols-2 lg:grid-cols-3">
            <div>
                <p class="font-semibold">{{ $namaSekolah }}</p>
                <p class="mt-2 max-w-xs text-sm leading-relaxed text-white/80">{{ $profil_sekolah->alamat ?? 'Jl. Raya Daarussalam No. 1, Cimahi' }}</p>
            </div>
            <div class="text-sm">
                <p class="font-semibold">Kontak</p>
                <p class="mt-2 text-white/80">{{ $profil_sekolah->no_telepon ?? '-' }}</p>
                <p class="text-white/80">{{ $profil_sekolah->email ?? '-' }}</p>
                @if ($profil_sekolah?->jam_operasional)
                    <p class="mt-1 text-white/60">{{ $profil_sekolah->jam_operasional }}</p>
                @endif
            </div>
            <nav class="flex flex-col gap-1 text-sm">
                <p class="font-semibold">Tautan</p>
                <a href="{{ route('public.daftar.index') }}" class="inline-flex min-h-[44px] items-center text-white/90 hover:text-white">Formulir Pendaftaran</a>
                <a href="#cek-status" class="inline-flex min-h-[44px] items-center text-white/90 hover:text-white">Cek Status Pendaftaran</a>
            </nav>
        </div>
    </footer>
</body>
</html>
