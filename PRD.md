# Product Requirements Document (PRD)
## Sistem Informasi Pengelolaan Konten (CMS) dan Penerimaan Peserta Didik Baru (PPDB/SPMB) Berbasis Web — RA Daarussalam

| Atribut Dokumen | Keterangan |
| :--- | :--- |
| **Nama Produk / Repositori** | Sistem CMS & PPDB/SPMB RA Daarussalam (`web-daarussalam`) |
| **Versi PRD** | **v3.1 (Final Synchronized — Primary Brand Deep Purple `#593B59`, Post-Convergence Fitur 1–4 & Pra-Eksekusi Fitur 5 UI Polish)** |
| **Tanggal Pembaruan** | 18 Desember 2026 |
| **Pemilik Proyek / Pengembang** | M. Naufal Kasyfa Jamal (NIM: I.2310695 — FILKOM Universitas Djuanda) |
| **Objek Penelitian** | Raudhatul Athfal (RA) Daarussalam — Yayasan Pondok Pesantren Al-Huda, Bojonggede, Kab. Bogor |
| **Status Saat Ini** | **Fitur 1–4 Converged** (197 tes Pest / 1.055 *assertions* lulus); **Fitur 5 (UI Polish)** siap eksekusi di cabang `ui-polish` |
| **Acuan Sinkronisasi** | Proposal Skripsi `v15`, `specs/001–004`, `PROJECT.md`, `DESIGN.md` (Deep Purple), dan `.impeccable/design.json` |

---

## 1. Ringkasan Eksekutif & Akar Masalah

RA Daarussalam (NSM `101232010146`, NPSN `69733124`, Terakreditasi B) melayani 108 siswa pada TA 2024/2025 dan 105 siswa pada TA 2025/2026 pada 5 rombongan belajar dengan tenaga administrasi tunggal (1 Operator TU menggunakan 1 laptop, 1 printer A4, dan Wi-Fi). Operasional sebelumnya memisahkan publikasi profil di brosur cetak/media sosial serta memadukan Google Form datar (tanpa validasi sisi server, mewajibkan petunjuk `'08`) dengan formulir kertas 37 kolom dan buku kuitansi/Excel terpisah yang memicu *double input*, pendaftar ganda lintas gelombang, estimasi galat data/berkas ±2%, serta waktu rekap manual ±7 hari.

Produk ini menghadirkan **layanan sisi server (back-end) dan portal web terpadu berbasis Laravel 12 + MySQL 8.0 (12 tabel 3NF)** yang menyatukan 6 modul CMS sekolah dengan transaksi PPDB/SPMB *hybrid* (pendaftaran daring 4 tahap tanpa akun login, integrasi jalur datang langsung/`offline`, verifikasi berkas fisik tatap muka dengan dukungan berkas susulan, cetak Formulir PDF 1 halaman A4, pencatatan pembayaran maksimal 3 angsuran, pengendalian kuota *auto-close* berbasis `lockForUpdate()`, perlindungan privasi UU PDP, dan pemisahan wewenang ketat Admin TU vs. Kepala Sekolah).

---

## 2. Profil Objek & Parameter Operasional RA Daarussalam

| Parameter | Nilai Resmi Tervalidasi |
| :--- | :--- |
| **Identitas Lembaga** | RA Daarussalam, Yayasan Pondok Pesantren Al-Huda (Ketua: H. Jundan Jamal); NSM `101232010146`; NPSN `69733124`; Terakreditasi B |
| **Alamat & Kontak** | Jl. Tugu Pahlawan, Kp. Muara RT 02 RW 11, Desa/Kec. Bojonggede, Kab. Bogor, Jawa Barat 16922; WA `+62 857-1400-6700` / `0857 8249 1127`; Email `ra.daarussalamoke@gmail.com` |
| **SDM & Rombongan Belajar** | 12 SDM inti (Kepala RA: Ibu Nurasiah, TU/Bendahara: Ibu Ning Hajriawati, 10 guru termasuk Waka RA Ibu Darwiyah, S.Pd.) pada 5 rombel (1 Kelompok A; 4 Kelompok B: B1–B4) |
| **Kurikulum & Aktivitas** | Metode CBSA + Kurikulum Merdeka (Kepdirjen Pendis No. 3302/2024); Senin–Jumat pukul 08.00–10.30 WIB; 5 kategori materi; 4 ekstrakurikuler aktual (Drumband, Mewarnai, Tahfidz, Menari); 11 agenda tahunan |
| **Jadwal 3 Gelombang / TA** | Gelombang 1 (Oktober–Desember), Gelombang 2 (Januari–Maret), Gelombang 3 (April–Juli) |
| **Kuota Awal Murid Baru** | Kelompok A = **25 kursi**; Kelompok B = **55 kursi** (total **80 murid baru** lintas 3 gelombang; dapat diubah manual oleh Admin TU dengan pengaman server). Kenaikan kelas internal A→B (25 siswa) di luar ruang lingkup modul PPDB |
| **Syarat Usia & Kelas** | Minimal **4 tahun (48 bulan)** per acuan **1 Juli**; **tanpa batas atas penolakan** (anak usia > 6 tahun termasuk 7 tahun tetap diterima); pilihan Kelompok A/B **fleksibel** (usia 4–<5 thn rekomendasi A, ≥5 thn rekomendasi B, tidak dikunci server) |
| **Pembiayaan TA 2027/2028** | Total **Rp1.300.000**: Biaya Pendaftaran Rp100.000 (minimal Pembayaran 1), Uang Seragam Rp550.000, Perlengkapan 1 Tahun Rp450.000, Uang Bangunan Rp100.000, SPP Juli Rp100.000 — maksimal **3 kali pembayaran** sejak pembayaran pertama |
| **Syarat Berkas Fisik** | Fotokopi Akta Kelahiran, fotokopi Kartu Keluarga (KK), dan 2 lembar pasfoto *close-up* 4R diserahkan tatap muka di ruang TU (tidak ada unggah berkas daring; mendukung berkas susulan) |

---

## 3. Persona Pengguna & Matriks Hak Akses (RBAC — Konstitusi V.3)

Seluruh otorisasi ditegakkan melalui **Laravel Gate dan Policy (`AdminPolicy`, `KepsekPolicy`)** serta `RoleMiddleware`; dilarang menulis pengecekan peran manual `if ($user->peran === ...)` di dalam Controller.

| Modul / Fitur | Wali Murid (Publik Tanpa Login) | Admin TU (`peran = 'admin'`) | Kepala Sekolah (`peran = 'kepsek'`) |
| :--- | :---: | :---: | :---: |
| Portal Publik & 6 Modul CMS (Tampilan Publik) | Baca | Baca | Baca |
| Pendaftaran Daring 4 Tahap (`/daftar`) | Tulis (Throttled) | — | — |
| Cek Status Tersamarkan & Token (`/cek-status`) | Baca (2 Faktor UU PDP) | — | — |
| CRUD 6 Modul CMS (Profil, Kurikulum, Fasilitas, Guru, Berita/Agenda, Prestasi) | — | **Penuh (CRUD)** | **Hanya-Baca (Ringkasan CMS; Tulis → 405/403)** |
| Konfigurasi Tahun Ajaran, 3 Gelombang & Ubah Kuota Manual | — | **Penuh (CRUD)** | Hanya-Baca / Ditolak Tulis |
| Input Pendaftar Luring (`offline` / *Walk-in*) | — | **Tulis** | Ditolak (403) |
| Daftar Pendaftar, Pencarian, Filter & Detail Siswa | — | **Baca & Edit** | **Baca (Akses "Lihat Detail")** |
| Ceklis Berkas Fisik/Susulan, Catatan Kekurangan & Ukuran Seragam | — | **Tulis** | Hanya-Baca |
| Pencatatan Pembayaran (3 Tahap) & Verifikasi `pembayaran_1` | — | **Tulis** | Hanya-Baca |
| Penolakan Pendaftar (`ditolak` + `alasan_penolakan`) & *Soft Delete* Mundur | — | **Tulis** | Ditolak (403) |
| **Pengesahan Akhir `diterima` & Penetapan Kelas (`kelompok_tetap`)** | — | **Ditolak (403)** | **Eksklusif Tulis (1 Aksi Tunggal)** |
| Cetak Formulir Pendaftaran PDF 1 Halaman A4 | — | **Cetak** | **Cetak / Baca** |
| Dasbor Statistik (Kuota, `per_status_berkas`, 2 Metrik Keuangan) & Ekspor PDF/Excel | — | **Baca & Ekspor** | **Baca & Ekspor** |

---

## 4. Arsitektur Teknis, Stack & Guardrail Konstitusi

### 4.1 Stack Teknologi & Konfigurasi Operasional
* **Backend:** PHP 8.2+, Laravel 12 (MVC: Models, Controllers, Form Requests, Services, Policies, Middleware).
* **Basis Data:** MySQL 8.0 (InnoDB, *strict mode*, normalisasi 3NF tepat 12 tabel).
* **Frontend (Fitur 5):** Blade Templates, Tailwind CSS 4.0 (`@theme` tokens) + Vite (`npm run build` wajib dijalankan dan folder `public/build/` diikutsertakan saat publikasi ke *shared hosting*).
* **Dokumen & Pengujian:** `barryvdh/laravel-dompdf` (Formulir A4 1 halaman, bukti token ringkas, laporan PDF), `maatwebsite/excel` (ekspor `.xlsx`), dan **Pest (berbasis PHPUnit)**.
* **Konfigurasi `.env` Wajib:**
  * `CACHE_STORE=file` dan `QUEUE_CONNECTION=sync` (menghindari galat tabel `cache` tidak ditemukan karena proyek sengaja menjaga tepat 12 tabel domain).
  * Zona waktu bisnis: `config/app.php` sengaja tetap `'timezone' => 'UTC'`; setiap perbandingan tanggal (gelombang, acuan usia 1 Juli) wajib memanggil `now('Asia/Jakarta')` eksplisit di Controller/Service. `APP_LOCALE` tetap `en` (belum ada direktori `lang/`; pesan validasi yang diuji Pest memakai teks aktual). Saat produksi wajib `APP_ENV=production`, `APP_DEBUG=false`, dan HTTPS/SSL.
* **Kebijakan Integrasi Aset Pihak Ketiga (`ppdb-ra-daarussalam-v1.zip`):** Kode *backend* dan skema 9 tabel pada paket lama **tidak digunakan**; hanya aset visual resmi (logo RA Daarussalam, foto gedung/hero, dan foto ilustrasi fasilitas) yang dapat disalin secara selektif ke direktori aset proyek.

### 4.2 Enam Prinsip Konstitusi Proyek (Wajib Dijaga pada Semua Perubahan)
1. **Scope Discipline:** Tidak menambah berkas, dependensi (mis. pustaka QR code), atau fitur di luar spesifikasi.
2. **Database Schema Integrity:** Tepat **12 tabel 3NF**; tidak membuat migrasi tabel baru.
3. **Public Route Contract Stability:** 5 rute publik dan variabel Blade kontrak tidak boleh berubah.
4. **Registration Business Rules:** Seluruh validasi usia, NIK unik lintas gelombang, alur 2 langkah pembayaran, dan `lockForUpdate()` dipaksakan di lapisan Service/FormRequest dan teruji otomatis.
5. **Security & UU PDP:** Otorisasi eksklusif lewat Gate/Policy, proteksi CSRF/ORM/Bcrypt, *rate limiting* publik, dan *data masking* sesuai UU No. 27 Tahun 2022.
6. **Test-First & Reporting:** Seluruh perubahan UI/kode wajib mempertahankan **100% kelulusan 197 pengujian Pest (1.055 *assertions*)**.

---

## 5. Arsitektur Basis Data Relasional (12 Tabel MySQL 8.0 — 3NF)

| Kelompok | No | Nama Tabel | Kunci, Constraint & Kolom Kritis Terbaru |
| :--- | :---: | :--- | :--- |
| **Auth RBAC** | 1 | `users` | `id` (PK), `nama`, `email` (UK), `password` (Bcrypt), `peran` (`admin`/`kepsek`), `email_verified_at`, `remember_token`, timestamps. *(Seeder awal sengaja 0 record / deferred untuk keamanan produksi)* |
| **CMS (6 Tabel)** | 2 | `profil_sekolah` | Identitas resmi (`nsm`, `npsn`, `akreditasi`, yayasan, visi, misi, tujuan, metode, `waktu_belajar_ra`, alamat, email, WA, `logo_path`), `updated_by` (FK → `users`). |
| | 3 | `kurikulum_materi` | 5 kategori (`perilaku`, `kemampuan_dasar`, `materi_khusus_ibadah`, `bimbingan_pra_sd`, `ekstrakurikuler`), `nama_materi`, `deskripsi`, `urutan`, `is_active`, `user_id`. |
| | 4 | `fasilitas` | Tabel terpisah dari guru; `nama_fasilitas`, `deskripsi`, `foto_path`, `urutan`, `is_active`, `user_id`. |
| | 5 | `guru` | Tabel terpisah dari fasilitas; `nama_guru`, `jabatan`, `kualifikasi_pendidikan`, `foto_path`, `urutan`, `is_active`, `user_id`. |
| | 6 | `berita_agenda` | `judul`, `slug` (UK otomatis), jenis/tipe (11 agenda tahunan, berita, pengumuman), `ringkasan`, `isi_konten`, `gambar_sampul`, tanggal, `status_tayang` (`draft`/`published`), `user_id`. |
| | 7 | `prestasi_siswa` | `nama_lomba`, `peringkat_juara`, `tingkat` (`sekolah` s.d. `nasional`), `tahun`, `penyelenggara`, `foto_dokumentasi`, `user_id`. |
| **Konfigurasi PPDB (2 Tabel)** | 8 | `tahun_ajaran` | **Entitas induk 3NF & target tunggal `lockForUpdate()`**: `nama_tahun_ajaran` (UK), `tanggal_acuan_usia` (1 Juli), `biaya_pendaftaran` (100000), `total_biaya_masuk` (1300000), `kuota_kelompok_a` (25), `kuota_kelompok_b` (55), **`kelas_a_buka`** (BOOL, default 1), **`kelas_b_buka`** (BOOL, default 1), `is_active`, `created_by`. |
| | 9 | `gelombang_ppdb` | **Entitas anak 3NF**: `tahun_ajaran_id` (FK), nomor gelombang `1`/`2`/`3` (`UNIQUE(tahun_ajaran_id, gelombang)`), `tanggal_buka`, `tanggal_tutup` (validasi tidak tumpang tindih antar-gelombang), status aktif/buka (bawaan *seeder* tertutup). |
| **Transaksi PPDB (3 Tabel)** | 10 | `pendaftaran_siswa` | `no_pendaftaran` (UK `PPDB-YYYY-XXXXX`), `tahun_ajaran_id` & `gelombang_id` (FK restrict delete), `jalur_daftar` (`online`/`offline`), `nik_anak` (`CHAR(16)`, **`UNIQUE(nik_anak, tahun_ajaran_id, is_active)`**), 37+ atribut biodata & 5 atribut baru (`no_akta_kelahiran`, `ukuran_seragam`, dll.), `usia_tahun_juli`, `usia_bulan_juli`, `kelompok_pilihan`, `kelompok_tetap`, `cek_akta`/`cek_kk`/`cek_foto_4r`, `status_berkas_fisik` (`belum_diserahkan`, `kurang_berkas`, `lengkap`), `catatan_kekurangan`, `tanggal_penyerahan`, `status_bayar` (`belum_bayar`, `cicilan`, `lunas`; **computed accessor** di `App\Models\PendaftaranSiswa`, bukan kolom fisik DB — menjaga kepatuhan 3NF), `status_pendaftaran` (`menunggu_verifikasi`, `terverifikasi`, `diterima`, `ditolak`), **`alasan_penolakan`**, `verified_by`, **`verified_at`**, `approved_by`, **`approved_at`**, `is_active` (`TINYINT` nullable default 1 → `NULL` saat *soft delete*), `deleted_at` (`SoftDeletes`). |
| | 11 | `orang_tua_siswa` | Relasi 1:1 `pendaftaran_id` (FK UK cascade delete), `no_kk` (`CHAR(16)`, disimpan satu kali), biodata lengkap Ayah & Ibu (termasuk `nik_ayah`, `nik_ibu`, pendidikan, pekerjaan, penghasilan, alamat), `no_hp_wa` ternormalisasi (`08xx`), `no_hp_ibu`, `telepon_rumah`. |
| | 12 | `pembayaran_ppdb` | Riwayat transaksi 0..3 baris per pendaftar: `pendaftaran_id` (FK), `dicatat_oleh` (FK → `users`), `kategori_pembayaran` (`pembayaran_1`, `cicilan_2`, `pelunasan`) dengan **`UNIQUE(pendaftaran_id, kategori_pembayaran)`**, `nominal_bayar`, **`metode_bayar`** (`tunai`/`transfer`), `tanggal_bayar`, `keterangan`. |

---

## 6. Kontrak Rute Publik (Terkunci — Konstitusi III)

| No | Endpoint | Metode | Proteksi & Validasi | Perilaku & Keluaran Server |
| :---: | :--- | :---: | :--- | :--- |
| 1 | `/` | `GET` | Publik | Merender beranda `public.home` berisi data 6 modul CMS, status tahun ajaran/gelombang aktif, dan ketersediaan kuota Kelas A/B (tetap render aman meski belum ada tahun ajaran aktif). |
| 2 | `/daftar` | `GET` | Publik | Membuka formulir 4 tahap apabila terdapat tahun ajaran aktif, gelombang buka (inklusif zona `Asia/Jakarta`), dan minimal satu kelas terbuka; jika tidak memenuhi, *redirect* dengan pesan informatif. |
| 3 | `/daftar` | `POST` | CSRF + *Shared Public Rate Limiter* | Sanitasi nomor HP & NIK, validasi 16 digit, cek `persetujuan_data`, cek usia ≥ 48 bulan per 1 Juli, cek kelas terbuka, simpan atomik `DB::transaction()` ke `pendaftaran_siswa` & `orang_tua_siswa`, terbitkan `no_pendaftaran`. |
| 4 | `/cek-status` | `POST` | CSRF + *Shared Public Rate Limiter* | Hanya `POST` (tidak ada rute `GET /cek-status`; formulir Cek Status `#cek-status` dirender di beranda `/`). Menerima pasangan `nik_anak` (16 digit) + `no_hp_wa_last4` (4 digit terakhir `no_hp_wa`); mengembalikan tampilan status tersamarkan UU PDP (nama panggilan/inisial, status berkas + catatan susulan, status bayar, total bayar, sisa tagihan, token) atau pesan tidak ditemukan yang seragam; **tidak pernah** menampilkan data *soft-deleted*. |
| 5 | `/cek-status/token/{no}` | `GET` | *Shared Public Rate Limiter* | Menampilkan/mengunduh bukti nomor token pendaftaran tersamarkan untuk nomor pendaftaran aktif yang valid; menolak/menyembunyikan nomor tidak dikenal atau terhapus lunak. |

---

## 7. Kebutuhan Fungsional Lengkap (FR-01 s.d. FR-16)

| Kode | Modul / Fitur | Ringkasan Spesifikasi Sisi Server | Status |
| :--- | :--- | :--- | :---: |
| **FR-01** | Autentikasi & RBAC | Login email/password (Bcrypt), *redirect* ke dasbor sesuai peran, pemisahan akses lewat Gate/Policy & `RoleMiddleware`. | Selesai |
| **FR-02** | CMS Profil & Jadwal | Sunting 1 baris profil resmi RA (NSM, NPSN, akreditasi, visi, misi, tujuan, jadwal, kontak, logo); cegah duplikasi baris profil. | Selesai |
| **FR-03** | CMS Kurikulum & Materi | CRUD materi pembelajaran dalam 5 kategori termasuk 4 ekstrakurikuler aktual dengan validasi kategori ketat. | Selesai |
| **FR-04** | CMS Fasilitas & Guru | CRUD sarana prasarana (`fasilitas`) dan data pendidik/staf (`guru`) secara terpisah dengan proteksi unggahan gambar (gagal ganti file menjaga berkas lama). | Selesai |
| **FR-05** | CMS Berita & 11 Agenda | CRUD berita/pengumuman/agenda dengan generasi `slug` unik otomatis bertingkat (`increment`) dan penugasan `user_id` di server. | Selesai |
| **FR-06** | CMS Prestasi Siswa | CRUD katalog prestasi lomba berdasarkan peringkat, tingkat (`sekolah`–`nasional`), tahun, dan dokumentasi. | Selesai |
| **FR-07** | Tahun Ajaran, 3 Gelombang & Kuota Manual | Kelola tahun ajaran aktif, 3 gelombang non-tumpang-tindih (boleh jeda/hari berikutnya), serta ubah kuota manual oleh Admin TU dengan `lockForUpdate()`, *floor validation* (`>=` siswa aktif `terverifikasi`/`diterima`), dan sinkronisasi `kelas_a_buka`/`kelas_b_buka`. | Selesai |
| **FR-08** | Pendaftaran Daring 4 Tahap | Formulir *multi-step* tanpa akun login, simpan atomik `DB::transaction()` (rollback penuh bila simpan `orang_tua_siswa` gagal), label `jalur_daftar = 'online'`. | Selesai |
| **FR-09** | Validasi NIK, Sanitasi HP & Usia | `UNIQUE(nik_anak, tahun_ajaran_id, is_active)` anti-duplikat lintas gelombang, sanitasi HP (`'08`/`+62`/`62`/spasi/strip → `08xx`), tolak usia < 48 bulan per 1 Juli, terima usia ≥ 48 bulan termasuk 7 tahun dengan kelas A/B fleksibel, dukung `jumlah_saudara = 0`. | Selesai |
| **FR-10** | Cek Status & Bukti Token (UU PDP) | Verifikasi 2 faktor (`nik_anak` + 4 digit akhir `no_hp_wa`), *data masking*, pesan gagal seragam, sembunyikan *soft-deleted*, dilindungi *shared rate limiter* per IP. | Selesai |
| **FR-11** | Input Pendaftar Luring (*Walk-in*) | Formulir tambah pendaftar di Dashboard Admin TU berlabel `jalur_daftar = 'offline'` dengan aturan validasi NIK, HP, usia, dan kuota yang identik. | Selesai |
| **FR-12** | Berkas Fisik/Susulan, Seragam & PDF A4 | Catat ceklis 3 berkas (Akta, KK, Foto 4R), `status_berkas_fisik`, `catatan_kekurangan` (independen dari status bayar), `ukuran_seragam`, koreksi data, serta cetak **Formulir Pendaftaran PDF tepat 1 halaman A4**. | Selesai |
| **FR-13** | Pembayaran 3 Tahap (`pembayaran_ppdb`) | Catat transaksi (`tunai`/`transfer`) maksimal 3 tahap dengan **alur 2 langkah khusus `pembayaran_1`** (catat nominal dulu agar aman dikoreksi, lalu aksi verifikasi memotong kuota); `cicilan_2` dan `pelunasan` tidak mengubah status pendaftaran maupun kuota. | Selesai |
| **FR-14** | Kuota *Auto-Close*, Penolakan & *Soft Delete* | `QuotaService::takeSeat()` & `releaseSeat()` dengan `lockForUpdate()` di baris `tahun_ajaran`; auto-close `kelas_a_buka`/`kelas_b_buka`; tolak pendaftar (`ditolak` + `alasan_penolakan` wajib) melepas kursi tanpa menghapus bayar; *soft delete* (`deleted_at`, `is_active = NULL`, tanpa *restore*) melepas kursi dan membuka daftar ulang NIK. | Selesai |
| **FR-15** | Pengesahan Akhir & Penetapan Kelas | Kewenangan tunggal eksklusif Kepala Sekolah mengubah status menjadi `diterima` (`approved_by`, `approved_at`) termasuk siswa berkas susulan, serta memindahkan `kelompok_tetap` secara atomik (lepas kursi lama, ambil kursi baru bila tersedia). | Selesai |
| **FR-16** | Dasbor Statistik, Filter & Ekspor | Dasbor menampilkan kuota, status pendaftaran, **`per_status_berkas`**, dan **2 metrik keuangan terpisah** (**Total Diterima** vs. **Total Terverifikasi**); pencarian & filter daftar aktif; ekspor PDF & Excel (`.xlsx`) sinkron dengan filter dan tetap valid saat data kosong. | Selesai |

---

## 8. Aturan Bisnis Kritis (Detail Teknis)

### 8.1 Alur Pembayaran 3 Tahap & Verifikasi Dua Langkah
| Tahap (`kategori_pembayaran`) | Aturan Nominal | Validasi Server & DB | Dampak Kuota & Status |
| :--- | :--- | :--- | :--- |
| **1. `pembayaran_1`** *(Biaya Pendaftaran)* | Min. Rp100.000; maks. Rp1.300.000 (lunas langsung) | **Langkah 1 (Catat):** Simpan nominal & `metode_bayar` (`tunai`/`transfer`) pada `pembayaran_ppdb`; kesalahan input nominal dapat dikoreksi sebelum verifikasi. **Langkah 2 (Verifikasi):** Aksi terpisah memverifikasi pendaftar (tetap boleh saat `kurang_berkas`). Dijaga `UNIQUE(pendaftaran_id, kategori_pembayaran)`. | Aksi verifikasi memanggil `QuotaService::takeSeat()` (`lockForUpdate` di `tahun_ajaran`), memotong tepat 1 kursi, mengisi `verified_by` & `verified_at`, mengubah `status_pendaftaran` → `terverifikasi`, dan menyinkronkan `status_bayar` (`cicilan`/`lunas`). Verifikasi ulang pendaftar yang sudah menempati kursi tidak memotong kursi kedua. |
| **2. `cicilan_2`** *(Cicilan Kedua)* | Bebas: `> 0` dan `<=` sisa tagihan | Hanya aktif jika `pembayaran_1` tercatat dan belum lunas; tolak nominal `<= 0` atau melebihi sisa tagihan. | Hanya menambah riwayat bayar dan hitung ulang sisa tagihan; **tidak memotong kuota ulang** dan **tidak menimpa `status_pendaftaran`** (melindungi status `diterima`). Jika pas sisa tagihan, `status_bayar` → `lunas`. |
| **3. `pelunasan`** *(Pembayaran Ketiga)* | **Wajib tepat sama** dengan sisa tagihan | Tolak nominal kurang atau lebih dari sisa tagihan; percobaan transaksi ke-4 ditolak di server dan level ENUM/UNIQUE MySQL. | Akumulasi mencapai Rp1.300.000 (`sisa = 0`), `status_bayar` → `lunas`, tanpa menyentuh kuota maupun `status_pendaftaran`. |

### 8.2 Pelepasan Kuota (Penolakan vs. Pengunduran Diri)
* **Penolakan (`status_pendaftaran = 'ditolak'`):** Hanya dapat dilakukan Admin TU dengan **`alasan_penolakan` wajib diisi**. Jika pendaftar sudah menempati kursi (`terverifikasi`/`diterima`), kursi otomatis dilepaskan via `releaseSeat()`, data tetap terlihat pada riwayat status ditolak, dan seluruh catatan di `pembayaran_ppdb` dipertahankan sebagai jejak audit.
* **Pengunduran Diri (*Soft Delete*):** Mengisi `deleted_at` dan mengubah `is_active = NULL` (tanpa fitur *restore*). Jika pendaftar menempati kursi, tepat 1 kursi dilepaskan dan `kelas_a_buka`/`kelas_b_buka` disinkronkan ulang. Pendaftar hilang dari daftar aktif, cek status publik, dan ekspor; penghapusan ganda mengembalikan *not found* tanpa menggelembungkan kuota; NIK yang sama langsung dapat mendaftar kembali pada tahun ajaran yang sama.
* **Pemisahan Angka Keuangan Dasbor:** Dasbor menampilkan **Total Diterima** (akumulasi seluruh catatan pembayaran pada tahun ajaran aktif) secara terpisah dari **Total Terverifikasi** (khusus pendaftar berstatus aktif `terverifikasi`/`diterima`).

---

## 9. Kebutuhan Non-Fungsional & Keamanan

* **Keamanan Aplikasi:** Proteksi CSRF pada seluruh form tulis, pencegahan SQL Injection via Eloquent ORM/Query Builder terparameterisasi, *hashing* kata sandi Bcrypt, dan *shared public rate limiter* per IP (mengembalikan HTTP `429` saat melewati ambang batas, pulih setelah jendela waktu berakhir) sesuai konfigurasi aktual `AppServiceProvider`.
* **Kepatuhan UU PDP (UU No. 27 Tahun 2022):** Akses publik `/cek-status` memakai 2 faktor independen (NIK + 4 digit akhir HP), penyamaran data (*data masking* tanpa mengekspos NIK utuh, No. KK, alamat rumah, maupun penghasilan orang tua), pesan kesalahan generik anti-*enumeration*, dan cetak Formulir PDF penuh hanya bagi staf terautentikasi.
* **Integritas & Konkurensi:** Transaksi ACID (`DB::transaction()`), *pessimistic row locking* (`SELECT ... FOR UPDATE` pada baris `tahun_ajaran` teruji lintas 2 koneksi MySQL paralel), dan jejak audit operator (`verified_by`, `verified_at`, `approved_by`, `approved_at`, `dicatat_oleh`).
* **Aksesibilitas & Kinerja:** Tata letak responsif *mobile-first*, target sentuh minimal **44px × 44px**, kontras warna minimal **WCAG AA (4,5:1)**, serta cetak Formulir PDF tervalidasi pas **1 halaman A4** untuk printer ruang TU.

---

## 10. Spesifikasi Desain UI/UX (Fitur 5 — UI Polish, Branch `ui-polish`)

### 10.1 Sistem Desain — Tema Primer Ungu (Permintaan Klien RA Daarussalam)
* **Teknologi Styling:** Penyatuan seluruh tampilan `resources/views/public/` dan `resources/views/admin/` menggunakan **Tailwind CSS 4.0 (`@theme`) + Vite** dan font **Plus Jakarta Sans** (fallback `system-ui, sans-serif`).
* **Palet Warna Resmi (Selaras Seragam & Identitas RA Daarussalam):**
  * **Primer:** **Deep Purple** (`--color-brand-primary: #593B59`), Hover (`--color-brand-hover: #4A2F4A`), Aksen Ungu (`--color-brand-accent: #765575`), Tint Ungu Lembut (`--color-brand-tint: #F3EAF0`), Aksen Rose (`--color-accent-rose: #C98F9B`).
  * **Permukaan & Teks:** Warm Cream Canvas (`#FBF5F0`), Card (`#FFFFFF`), Text Primary (`#202A35`), Text Muted (`#556270`), Border (`#E8DDE2`), Border Kontrol (`#766B74`).
  * **Semantik Status (Hijau khusus status sukses/diterima, bukan warna primer):** `menunggu_verifikasi` (`bg-[#FDF4E3] text-[#7D5000]`), `terverifikasi` (`bg-[#EAF2FA] text-[#1E4B7A]`), `diterima` (`bg-[#EAF6EE] text-[#1F6A3F]`), `ditolak` (`bg-[#FEECEB] text-[#B42318]`).
* **Aturan Kontainer & Komponen Kritis:**
  * Lebar kontainer: `/daftar`, `/cek-status`, & `/cek-status/token/{no}` = `max-w-3xl`; beranda `/` = `max-w-6xl`; Dashboard Admin/Kepsek = `max-w-7xl`. Formulir Cek Status (`#cek-status`) ditempatkan pada beranda `/` dengan tautan navigasi `#cek-status`.
  * **Step Indicator (`/daftar`):** Lingkaran non-aktif `bg-[#E8DDE2]` wajib memakai teks **`text-[#4A4449]`** (kontras 7,17:1 — WCAG AA/AAA); aktif `#593B59` (Deep Purple); selesai `#1F6A3F` (hijau semantik).
  * **Result Card (`/cek-status`):** Badge token teks `PPDB-YYYY-XXXXX` berwarna Deep Purple tint (`bg-[#F3EAF0] text-[#593B59] border-[#C98F9B]`) tanpa pustaka/ikon QR code.
  * **Tabel Pendaftar & Navigasi Kepala Sekolah:** Kolom tabel mencakup `Token`, `Nama Anak` (NIK sebagai sub-teks `font-mono`), `Kelas`, `Gelombang`, `Jalur`, `Berkas`, `Bayar` (badge dari kolom `status_bayar`), `Status`, `Aksi`. Untuk akun `kepsek`, kolom **`Aksi` tetap tampil** khusus tautan **"Lihat Detail"** (menuju aksi pengesahan `diterima`), sementara tombol tulis/hapus milik Admin disembunyikan. Badge navigasi Kepsek menampilkan **"Mode Baca"** pada halaman *read-only* (6 ringkasan CMS & pembayaran) dan **"Akses Pimpinan"** pada halaman pendaftar.
  * **Guardrail Edit Blade:** Dilarang mengubah nama `route()`, atribut `name` pada `<input>`/`<select>`, logika Controller/Policy, batas *rate limiter*, maupun teks validasi/status yang diuji Pest.

### 10.2 Rencana Eksekusi Fitur 5
1. **Gelombang 1 — Portal Publik (`resources/views/public/`):** Terapkan alur `/frontend-design` → `/impeccable critique` → `/impeccable polish` → `/web-design-guidelines`, jalankan `npm run build` dan `php artisan test` (wajib 197 lulus), uji desktop & mobile, lalu *commit*.
2. **Gelombang 2 — Dashboard Back-Office (`resources/views/admin/`):** Samakan desain dasbor Admin TU & Kepala Sekolah (termasuk kartu `per_status_berkas` dan dua kartu keuangan terpisah), jalankan `npm run build` dan `php artisan test` (wajib 197 lulus), uji dua peran di peramban, lalu *commit*.

---

## 11. Status Roadmap, Rencana Pengujian & Publikasi

### 11.1 Status Pengembangan per Fitur
| Fase / Fitur | Ruang Lingkup | Status | Bukti Verifikasi |
| :--- | :--- | :---: | :--- |
| **Fitur 1** | 12 Tabel 3NF, Models, Seeders, Auth RBAC | **Converged** | Lulus seluruh test Schema, Index, FK, Validation, Auth, Seeder |
| **Fitur 2** | 6 Modul CMS, Tahun Ajaran, 3 Gelombang, `QuotaService` (`lockForUpdate`), Ringkasan Kepsek | **Converged** | Lulus test CRUD CMS, RBAC 403/405, Konkurensi 2 koneksi MySQL |
| **Fitur 3** | Portal Publik (`/`), Pendaftaran 4 Tahap (`/daftar`), Rate Limit, Cek Status UU PDP | **Converged** | Lulus test usia 48 bln & 7 thn, sanitasi HP, *masking* & throttle |
| **Fitur 4** | Operasional PPDB Admin TU, Pembayaran 2 Langkah + 3 Tahap, Penolakan, Soft Delete, Approval Kepsek, Statistik (`T048–T050`), PDF 1 Hal A4 & Excel | **Converged** | **197 tests / 1.055 assertions lulus** (MySQL 8.0, 0 *gap findings*) |
| **Fitur 5** | UI Polish Portal Publik & Dashboard Admin/Kepsek (`ui-polish`, Tailwind 4 + Vite, Deep Purple) | **Siap Eksekusi** | `PROJECT.md`, `DESIGN.md`, `design.json`, dan `PRD.md` versi final terverifikasi |

### 11.2 Pengujian Akademik & Evaluasi Akhir (Bab IV)
* **Pengujian Otomatis (Pest):** Mempertahankan kelulusan 100% pada 197 kasus uji otomatis setelah setiap gelombang perubahan UI.
* **Black Box Testing (16 Skenario `BB-01` s.d. `BB-16`):** Menguji Equivalence Partitioning & Boundary Value Analysis mencakup RBAC, 6 modul CMS, ubah kuota manual + *floor validation*, anti-duplikasi NIK lintas gelombang, sanitasi HP, batas usia 3 thn 11 bln / 4 thn 0 bln / 7 thn 0 bln, cek status UU PDP + input `offline`, berkas susulan + PDF 1 halaman A4, pembayaran 1 & lunas langsung, *auto-close* kursi 25/55, *soft delete* + daftar ulang + ekspor, *throttle* HTTP `429`, konkurensi `lockForUpdate()`, kelas fleksibel + pengesahan Kepsek, serta batas cicilan maksimal 3 kali.
* **User Acceptance Test (UAT — Google Form Skala Likert 1–5):**
  * **Pengelola Internal (2 responden — Sampling Jenuh):** Kepala Sekolah & Operator TU (8 butir pernyataan *back-office*).
  * **Perwakilan Orang Tua (10 responden — Purposive Sampling):** 5 wali Kelompok A & 5 wali Kelompok B (5 butir pernyataan portal publik).
  * **Kriteria Keberhasilan (Normalisasi Riduwan):** Minimal kategori **Layak (≥ 61,00%)**, target optimal **Sangat Layak (≥ 81,00%)**.
* **Checklist Publikasi (*Deployment* ke Shared Hosting):**
  1. Jalankan `npm run build` di lokal dan pastikan direktori `public/build/` terunggah ke server.
  2. Konfigurasi `.env` produksi (`APP_ENV=production`, `APP_DEBUG=false`, `CACHE_STORE=file`, `QUEUE_CONNECTION=sync`, kredensial MySQL 8.0, HTTPS/SSL).
  3. Jalankan `php artisan migrate --force`, jalankan *seeder* data awal, buat akun riil Admin TU & Kepala Sekolah dengan kata sandi kuat, serta jalankan `php artisan config:cache` dan `php artisan route:cache`.
