<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $profil_sekolah->nama_sekolah ?? 'RA Daarussalam' }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: system-ui, sans-serif; line-height: 1.6; color: #333; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        header { background: #2c5f2d; color: white; padding: 30px 20px; text-align: center; border-radius: 8px 8px 0 0; }
        header h1 { font-size: 2rem; margin-bottom: 10px; }
        header p { opacity: 0.9; }
        .card { background: white; border-radius: 8px; padding: 20px; margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .card h2 { color: #2c5f2d; border-bottom: 2px solid #2c5f2d; padding-bottom: 10px; margin-bottom: 15px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 15px; }
        .stat { text-align: center; padding: 15px; background: #f8f9fa; border-radius: 6px; }
        .stat .number { font-size: 2rem; font-weight: bold; color: #2c5f2d; }
        .stat .label { font-size: 0.9rem; color: #666; }
        .btn { display: inline-block; padding: 12px 24px; background: #2c5f2d; color: white; text-decoration: none; border-radius: 6px; font-weight: 600; transition: background 0.2s; }
        .btn:hover { background: #1e4a1f; }
        .btn:disabled { background: #ccc; cursor: not-allowed; }
        .alert { padding: 15px; border-radius: 6px; margin-bottom: 20px; }
        .alert-error { background: #fee; color: #c00; border: 1px solid #fcc; }
        .alert-success { background: #efe; color: #080; border: 1px solid #cfc; }
        .section { margin-bottom: 30px; }
        .list-item { padding: 10px 0; border-bottom: 1px solid #eee; }
        .list-item:last-child { border-bottom: none; }
        .meta { color: #666; font-size: 0.9rem; }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>{{ $profil_sekolah->nama_sekolah ?? 'RA Daarussalam' }}</h1>
            <p>{{ $profil_sekolah->alamat ?? 'Jl. Raya Daarussalam No. 1, Cimahi' }}</p>
        </header>

        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif
        @if (session('success'))
            <div class="alert alert-success">
                <p><strong>{{ session('success') }}</strong></p>
                <p>Simpan nomor pendaftaran Anda untuk cek status.</p>
                <h3>Instruksi Pembayaran</h3>
                <ul>
                    <li>Pembayaran dilakukan di kantor TU RA Daarussalam setelah verifikasi berkas.</li>
                    <li>Biaya total Rp1.300.000, dapat diangsur maksimal 3 kali.</li>
                    <li>Angsuran pertama minimal Rp100.000.</li>
                </ul>
                <h3>Panduan Unggah Dokumen</h3>
                <ul>
                    <li>Kartu Keluarga (KK), Akta Kelahiran, KTP Ayah dan Ibu.</li>
                    <li>Berkas diserahkan atau diunggah saat verifikasi di kantor TU.</li>
                </ul>
            </div>
        @endif

        <!-- School Profile -->
        <section class="section">
            <div class="card">
                <h2>Profil Sekolah</h2>
                @if ($profil_sekolah)
                    <div class="list-item">
                        <strong>Nama:</strong> {{ $profil_sekolah->nama_sekolah }}
                    </div>
                    <div class="list-item">
                        <strong>NPSN:</strong> {{ $profil_sekolah->npsn ?? '-' }}
                    </div>
                    <div class="list-item">
                        <strong>Alamat:</strong> {{ $profil_sekolah->alamat }}
                    </div>
                    <div class="list-item">
                        <strong>Telepon:</strong> {{ $profil_sekolah->telepon ?? '-' }}
                    </div>
                    <div class="list-item">
                        <strong>Email:</strong> {{ $profil_sekolah->email ?? '-' }}
                    </div>
                    <div class="list-item">
                        <strong>Kepala Sekolah:</strong> {{ $profil_sekolah->kepala_sekolah ?? '-' }}
                    </div>
                @else
                    <p class="meta">Data profil sekolah belum tersedia.</p>
                @endif
            </div>
        </section>

        <!-- Active Academic Year & Wave -->
        <section class="section">
            <div class="card">
                <h2>Informasi Pendaftaran</h2>
                @if ($tahun_ajaran)
                    <div class="list-item">
                        <strong>Tahun Ajaran Aktif:</strong> {{ $tahun_ajaran->nama_tahun }}
                    </div>
                    @if ($gelombang)
                        <div class="list-item">
                            <strong>Gelombang Berlangsung:</strong> {{ $gelombang->nama_gelombang }}
                            <span class="meta">({{ $gelombang->tanggal_mulai }} s.d. {{ $gelombang->tanggal_selesai }})</span>
                        </div>
                    @else
                        <div class="list-item">
                            <strong>Gelombang:</strong> Tidak ada gelombang yang dibuka saat ini
                        </div>
                    @endif
                @else
                    <p class="meta">Tidak ada tahun ajaran aktif.</p>
                @endif
            </div>
        </section>

        <!-- Quota Status -->
        <section class="section">
            <div class="card">
                <h2>Sisa Kuota</h2>
                <div class="grid">
                    <div class="stat">
                        <div class="number">{{ $remaining_seats['A'] ?? 0 }}</div>
                        <div class="label">Kelas A</div>
                    </div>
                    <div class="stat">
                        <div class="number">{{ $remaining_seats['B'] ?? 0 }}</div>
                        <div class="label">Kelas B</div>
                    </div>
                </div>
                @if ($tahun_ajaran && ($remaining_seats['A'] > 0 || $remaining_seats['B'] > 0))
                    <div style="margin-top: 15px; text-align: center;">
                        <a href="{{ route('public.daftar.index') }}" class="btn">Daftar Sekarang</a>
                    </div>
                @elseif ($tahun_ajaran)
                    <p class="meta" style="text-align: center; margin-top: 15px;">Kuota penuh untuk kedua kelas.</p>
                @endif
            </div>
        </section>

        <!-- Kurikulum -->
        @if ($kurikulum_materi->count())
        <section class="section">
            <div class="card">
                <h2>Kurikulum & Materi</h2>
                @foreach ($kurikulum_materi as $km)
                    <div class="list-item">
                        <strong>{{ $km->nama_materi }}</strong>
                        <span class="meta">{{ $km->deskripsi }}</span>
                    </div>
                @endforeach
            </div>
        </section>
        @endif

        <!-- Fasilitas -->
        @if ($fasilitas->count())
        <section class="section">
            <div class="card">
                <h2>Fasilitas</h2>
                <div class="grid">
                    @foreach ($fasilitas as $f)
                        <div class="stat">
                            <div class="number">{{ $f->nama_fasilitas }}</div>
                            <div class="label">{{ $f->keterangan ?? '' }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        @endif

        <!-- Guru -->
        @if ($guru->count())
        <section class="section">
            <div class="card">
                <h2>Guru & Staf</h2>
                @foreach ($guru as $g)
                    <div class="list-item">
                        <strong>{{ $g->nama_guru }}</strong>
                        <span class="meta">{{ $g->jabatan ?? '' }} - {{ $g->pendidikan_terakhir ?? '' }}</span>
                    </div>
                @endforeach
            </div>
        </section>
        @endif

        <!-- Berita & Agenda -->
        @if ($berita_agenda->count())
        <section class="section">
            <div class="card">
                <h2>Berita & Agenda Terbaru</h2>
                @foreach ($berita_agenda as $ba)
                    <div class="list-item">
                        <strong>{{ $ba->judul }}</strong>
                        <span class="meta">{{ $ba->tanggal_mulai?->format('d/m/Y') }} - {{ $ba->jenis }}</span>
                        <p>{{ Str::limit($ba->konten, 150) }}</p>
                    </div>
                @endforeach
            </div>
        </section>
        @endif

        <!-- Prestasi Siswa -->
        @if ($prestasi_siswa->count())
        <section class="section">
            <div class="card">
                <h2>Prestasi Siswa</h2>
                @foreach ($prestasi_siswa as $ps)
                    <div class="list-item">
                        <strong>{{ $ps->nama_prestasi }}</strong>
                        <span class="meta">{{ $ps->tingkat }} - {{ $ps->tahun }}</span>
                        <p>{{ $ps->deskripsi }}</p>
                    </div>
                @endforeach
            </div>
        </section>
        @endif
    </div>
</body>
</html>