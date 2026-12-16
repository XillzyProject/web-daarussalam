# Quickstart — Validasi Fitur 4 (PPDB Admin Operations)

**Feature**: `004-ppdb-admin-operations` | Panduan menjalankan & membuktikan fitur bekerja. Detail aturan ada di [data-model.md](./data-model.md); kontrak rute di [contracts/http-routes.md](./contracts/http-routes.md). Tidak ada kode implementasi di sini.

## Prasyarat

- Windows + XAMPP, MySQL/MariaDB dijalankan manual:
  ```bash
  cd /c/xampp/mysql/bin && ./mysqld.exe --defaults-file="C:/xampp/mysql/bin/my.ini" --standalone --console
  ```
- PHP 8.2 di `PATH` (`php -v`), Composer sudah terpasang, `.env` menunjuk database dev (`raadarsh_ppdb`).
- Database uji `raadarsh_ppdb_test` sudah ada; koneksi test lewat TCP `127.0.0.1` (pipe `\\.\pipe\MySQL` bikin `2002`).

## 1. Siapkan skema & data awal

```bash
php artisan migrate:fresh --seed
```
Harapan: 12 tabel, tahun ajaran aktif dengan kuota 25/55 dan `total_biaya = 1300000`, akun `admin` + `kepsek` dari `UserSeeder`, gelombang contoh dari `GelombangPpdbSeeder`.

> Fitur ini menambah satu kolom nullable `alasan_penolakan` pada migrasi `pendaftaran_siswa` (tanpa file migrasi baru). `migrate:fresh` wajib sekali agar kolom ada.

## 2. Jalankan seluruh test

```bash
php vendor/bin/pest
```
Harapan: suite lama tetap hijau (164 test sebelum fitur) **plus** test baru:

```bash
php vendor/bin/pest --group=bb09,bb10,bb11,bb12
```

| Group | File | Yang dibuktikan |
|---|---|---|
| `bb09` | `database/tests/Feature/Feature4/PendaftaranManagementTest.php` | input luring `jalur_daftar=offline`, normalisasi WA `+62`, NIK/KK 16 digit, usia <48 bulan ditolak, NIK aktif ganda lintas gelombang ditolak, nomor `PPDB-YYYY-XXXXX` |
| `bb10` | `.../PembayaranVerificationTest.php` | `pembayaran_1` → `terverifikasi` + kursi berkurang 1; `cicilan_2`/`pelunasan` tidak mengubah status/kursi; tahap ke-4 & nominal melebihi sisa ditolak; verifikasi saat kuota penuh → kursi tidak terlampaui |
| `bb11` | `.../SoftDeleteSeatReleaseTest.php` | hapus lunak → `deleted_at` terisi, `is_active = NULL`, sisa kursi +1, hilang dari daftar/cari/ekspor, NIK sama bisa daftar ulang; hapus kedua → 404 |
| `bb12` | `.../ReportingDashboardAccessTest.php` | Kepsek baca 200 & tulis 403; Kepsek setujui `diterima`; Admin tidak boleh setujui; ekspor PDF/Excel hanya baris sesuai filter; PDF formulir tepat 1 halaman A4; dasbor dua angka uang |

## 3. Cek manual lewat browser

```bash
php artisan serve
```

| Langkah | URL / aksi | Harapan |
|---|---|---|
| 1 | login `admin` → `/admin/dashboard` | kartu statistik: total pendaftar, per status, per gelombang, dua angka uang, sisa kursi A/B |
| 2 | `/admin/pendaftaran` | tabel + filter (cari, status, status berkas, gelombang, jalur); tombol ekspor PDF/Excel mempertahankan filter aktif |
| 3 | `/admin/pendaftaran/create` → simpan | pendaftar baru `jalur_daftar = offline`, nomor `PPDB-2026-xxxxx`, muncul di daftar |
| 4 | rincian → ubah kelas A→B (B penuh) | pesan error, tidak ada perubahan data, kursi kedua kelas tetap konsisten |
| 5 | rincian → catat `pembayaran_1` Rp100.000 lalu "Verifikasi" | status `terverifikasi`, sisa kursi kelas turun 1 |
| 6 | rincian → catat `cicilan_2` lalu `pelunasan` | status & sisa kursi tidak berubah; tahap ke-4 ditolak |
| 7 | rincian → tolak pendaftar tanpa alasan | 422 "alasan penolakan wajib"; dengan alasan → `ditolak`, kursi kembali |
| 8 | rincian → hapus | hilang dari daftar, sisa kursi +1; buka URL lama → 404 |
| 9 | login `kepsek` → `/admin/pendaftaran` | daftar & rincian terbaca, tombol tulis tidak tampil, setujui `diterima` tersedia |
| 10 | login `kepsek` → akses langsung URL tulis (mis. `POST .../verifikasi`) | 403 |
| 11 | rincian → PDF formulir | 1 halaman A4 |

## 4. Definisi "selesai" untuk fitur ini

- [ ] `php vendor/bin/pest` hijau seluruhnya (tanpa test yang di-skip)
- [ ] `--group=bb09,bb10,bb11,bb12` hijau
- [ ] `php artisan migrate:fresh --seed` bersih (12 tabel, tanpa file migrasi baru)
- [ ] Tidak ada berkas diubah/dibuat di luar `app/`, `database/`, `routes/`, `resources/views/admin/`
- [ ] Rute publik (`/`, `/daftar`, `/cek-status`, `/cek-status/token/{no}`) tetap sama persis
