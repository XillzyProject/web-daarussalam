# Product

## Platform
web

## Stack
Laravel 12, PHP 8.2+, MySQL 8.0 (InnoDB), Tailwind CSS 4.0 + Vite, Blade templates

## Users
- **Primary**: Orang tua/wali murid calon peserta didik berusia minimal 4 tahun (48 bulan) per 1 Juli **tanpa batas atas** (anak usia di atas 6 tahun termasuk 7 tahun tetap diterima) di Bojonggede yang mengakses CMS & PPDB RA Daarussalam
- **Secondary**: Admin TU (`admin`) dan Kepala Sekolah (`kepsek`) untuk administrasi CMS, verifikasi pendaftaran, pencatatan pembayaran, pemantauan statistik, pengesahan kelulusan, dan ekspor laporan

## Product Purpose
Sistem informasi CMS dan PPDB/SPMB terpadu untuk RA Daarussalam yang mencakup:
- Portal publik dengan 6 modul CMS dan pendaftaran online 4 tahap tanpa login (serta tanpa unggah berkas)
- Cek status pendaftaran dan bukti token tersamarkan sesuai prinsip UU PDP (NIK Anak + 4 digit terakhir No. HP/WA)
- Dashboard terpisah untuk Admin TU dan Kepala Sekolah sesuai Gate/Policy
- Cetak Formulir Pendaftaran PDF 1 halaman A4, bukti token ringkas, serta ekspor laporan PDF dan Excel (`.xlsx`)

## Positioning
CMS dan PPDB/SPMB online terintegrasi dengan metode CBSA (Cara Belajar Siswa Aktif) dan Kurikulum Merdeka untuk RA Daarussalam, menghilangkan pengisian ulang formulir kertas melalui alur hybrid (pendaftaran online tanpa akun + verifikasi berkas fisik tatap muka di sekolah, mendukung berkas susulan).

## Operating Context
- Laravel 12 MVC dengan MySQL 8.0 berstandar 3NF (12 tabel)
- Rate limiting pada rute publik mengikuti konfigurasi aktual di `AppServiceProvider` (jangan mengubah batas throttle agar `PublicRateLimitTest` tetap lulus)
- Data masking sesuai UU No. 27 Tahun 2022 (UU PDP) untuk pelindungan data pribadi anak dan keluarga
- Soft delete pada pendaftaran (`deleted_at` terisi, `is_active = NULL`, tanpa fitur restore) agar kursi kuota terlepas otomatis dan NIK dapat mendaftar ulang pada tahun ajaran yang sama
- Build aset frontend menggunakan Tailwind CSS 4.0 + Vite (`npm run build` wajib dijalankan dan folder `public/build/` disertakan sebelum deploy ke shared hosting)

## Capabilities and Constraints
- 6 modul CMS: `profil_sekolah`, `kurikulum_materi`, `fasilitas`, `guru`, `berita_agenda`, `prestasi_siswa`
- Pendaftaran online multi-tahap (4 tahap) tanpa akun login dan tanpa unggah berkas
- Validasi usia minimal 48 bulan (4 tahun) per 1 Juli tanpa batas atas penolakan; pemilihan Kelompok Belajar A/B bersifat fleksibel (usia hanya panduan rekomendasi awal, tidak mengunci pilihan kelas)
- Cek status via **NIK Anak (16 digit) + 4 digit terakhir No. HP/WA terdaftar** (bukan tanggal lahir); menyembunyikan data yang telah di-soft-delete serta tidak mengekspos NIK utuh maupun Nomor KK
- Nomor/token pendaftaran format `PPDB-YYYY-XXXXX` (ditampilkan sebagai kode/badge teks dan bukti cetak PDF ringkas; **tidak menggunakan pustaka/generator QR code**)
- Input pendaftar luring (walk-in `offline`) oleh Admin TU
- Alur pembayaran 3 tahap (maksimal 3 angsuran, metode `tunai`/`transfer`): khusus `pembayaran_1` memakai alur 2 langkah terpisah (catat nominal dulu, lalu aksi verifikasi yang memanggil `QuotaService::takeSeat()` via `lockForUpdate()` meski berkas fisik masih kurang/menyusul), sedangkan `cicilan_2` dan `pelunasan` mencatat pembayaran tanpa memotong kuota ulang ataupun menimpa status `diterima`
- Penolakan pendaftar (`status_pendaftaran = ditolak`) mewajibkan `alasan_penolakan`, melepas kursi kuota bila sempat terpakai, dan tetap menjaga riwayat `pembayaran_ppdb`
- Dashboard statistik menampilkan status kuota Kelas A/B, rincian `per_status_berkas`, serta **dua metrik keuangan terpisah**: **Total Diterima** (seluruh catatan pembayaran tahun ajaran aktif) dan **Total Terverifikasi** (khusus pendaftar berstatus `terverifikasi`/`diterima`)
- Ekspor laporan PDF dan Excel (`.xlsx`) mengikuti filter daftar aktif

## Roles & Permissions
- **Admin TU (`admin`)**: Memegang seluruh aksi operasional CMS (6 modul), konfigurasi Tahun Ajaran & 3 Gelombang, ubah kuota manual (dengan floor validation & sinkronisasi `kelas_a_buka`/`kelas_b_buka`), input pendaftar luring, pencatatan berkas fisik/susulan dan ukuran seragam, pencatatan & verifikasi pembayaran (maks. 3 tahap), penolakan pendaftar, soft delete pengunduran diri, cetak Formulir PDF A4, serta ekspor laporan. Dilarang mengakses aksi pengesahan akhir Kepala Sekolah.
- **Kepala Sekolah (`kepsek`)**: Mode hanya-baca (read-only) untuk seluruh 6 ringkasan CMS, dasbor statistik, riwayat pembayaran, dan ekspor laporan PDF/Excel; memegang **tepat 1 aksi tulis eksklusif**, yaitu mengesahkan status akhir pendaftar menjadi `diterima` dan menetapkan kelas akhir (`kelompok_tetap`) melalui halaman rincian pendaftar.

## Parameters PPDB
- 3 gelombang pendaftaran per tahun ajaran (Gelombang 1 Okt–Des, Gelombang 2 Jan–Mar, Gelombang 3 Apr–Jul)
- Syarat usia: minimal 4 tahun (48 bulan) pada acuan 1 Juli, tanpa batas atas penolakan (usia 7 tahun tetap diterima)
- Pilihan kelas: Kelompok Belajar A dan Kelompok Belajar B bersifat fleksibel (usia 4–<5 tahun direkomendasikan A, >=5 tahun direkomendasikan B, namun tidak dikunci oleh sistem)
- Total biaya masuk: Rp1.300.000 (minimal pembayaran awal Rp100.000, maksimal 3 angsuran sejak pembayaran pertama)
- Kuota awal: Kelompok A = 25 kursi, Kelompok B = 55 kursi (total 80 murid baru lintas 3 gelombang; dapat disesuaikan manual oleh Admin TU dengan pengaman server)
- Dukungan input pendaftar luring (`offline`) oleh Admin TU

## Brand Commitments
- RA Daarussalam — Yayasan Pondok Pesantren Al-Huda, Kecamatan Bojonggede, Kabupaten Bogor
- NSM: 101232010146, NPSN: 69733124, Terakreditasi B
- Metode CBSA (Cara Belajar Siswa Aktif) dengan perpaduan Kurtilas dan Kurikulum Merdeka
- Kuota awal: Kelompok A = 25 kursi, Kelompok B = 55 kursi

## Evidence on Hand
- README.md dan spesifikasi `specs/001` s.d. `specs/004` lengkap (seluruh Fitur 1–4 berstatus Converged)
- Views Blade aktif ada di `resources/views/public/` (portal publik) dan `resources/views/admin/` (dashboard Admin TU & Kepsek)
- Pengujian otomatis Pest ada di `tests/Feature/` dan `database/tests/Feature/Feature2..4/` (**197 tests, 1.055 assertions lulus**)
- Aset visual resmi: logo RA Daarussalam, font Plus Jakarta Sans, foto gedung/hero, dan ilustrasi fasilitas

## Product Principles
1. Hilangkan pengisian ulang formulir kertas melalui formulir daring 4 tahap dan cetak Formulir PDF 1 halaman A4 di TU
2. Lindungi data pribadi anak & keluarga melalui verifikasi 2 faktor (NIK + 4 digit akhir No. HP) dan data masking sesuai UU 27/2022
3. Pertahankan verifikasi berkas fisik tatap muka di sekolah dengan pemisahan status berkas susulan dari status pembayaran
4. Pisahkan hak akses dan antarmuka secara jelas sesuai peran (`admin` vs `kepsek`) mengikuti Gate/Policy
5. Pertahankan seluruh kontrak rute, atribut form, teks validasi/status, dan 197 pengujian otomatis Pest (Test-First)
6. Gunakan Tailwind CSS 4.0 + Vite untuk konsistensi desain antarmuka publik dan back-office