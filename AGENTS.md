# AGENTS.md — Panduan Kerja AI untuk Proyek `web-daarussalam`

Dokumen ini adalah aturan main tetap untuk setiap agen AI (Hermes CLI/VS Code, Hermes Telegram Gateway, maupun asisten kode lainnya) yang bekerja pada repositori **Sistem CMS & PPDB/SPMB RA Daarussalam (`web-daarussalam`)**.

---

## 1. Protokol Wajib di Awal & Akhir Sesi

1. **Sebelum mulai bekerja:** Selalu baca `HANDOFF.md` dan `ROADMAP.md` untuk mengetahui cabang Git aktif, progres terakhir, dan tugas prioritas berikutnya. Jika menyentuh desain UI, baca juga `DESIGN.md` dan `.impeccable/design.json`.
2. **Saat ragu tentang alasan keputusan arsitektur:** Periksa `DECISIONS.md` dan `PRD.md` terlebih dahulu sebelum mengusulkan perubahan.
3. **Setelah menyelesaikan satu sesi atau gelombang perubahan:**
   - Jalankan validasi wajib (`npm run build` jika mengubah UI/aset, dan `php artisan test`).
   - Perbarui `HANDOFF.md` (status terbaru, hasil test, dan langkah berikutnya).
   - Centang (`[x]`) tugas yang telah selesai di `ROADMAP.md`.
4. - Untuk pengerjaan Fitur 5 (UI Polish), gunakan acuan `DESIGN.md`, `.impeccable/design.json`, serta skill `frontend-design`, `impeccable`, dan `web-design-guidelines`.
   - JANGAN menjalankan alur/skill `speckit-*` atau membuat folder `specs/` baru kecuali diminta secara eksplisit untuk perubahan backend, migrasi database, atau aturan bisnis inti.
---

## 2. Konteks Teknis Singkat

- **Stack:** Laravel 12, PHP 8.2+, MySQL 8.0 (InnoDB, *strict mode*), Blade Templates, Tailwind CSS 4.0 (`@theme`) + Vite, `barryvdh/laravel-dompdf`, `maatwebsite/excel`, Pest PHP.
- **Direktori Proyek:** `C:\Users\User\OneDrive\Documents\web-daarussalam`
- **Konfigurasi Lingkungan Lokal Penting:**
  - `.env` wajib memakai `CACHE_STORE=file` dan `QUEUE_CONNECTION=sync` (jangan membuat tabel `cache` atau `jobs` baru).
  - Database lokal: `web_daarussalam` di MySQL 8.0.

---

## 3. Enam Prinsip Konstitusi Proyek (TIDAK BOLEH DILANGGAR)

1. **Scope Discipline:** Dilarang menambah file, fitur, atau paket eksternal di luar spesifikasi (termasuk **dilarang memasang pustaka QR code**).
2. **Database Schema Integrity:** Basis data wajib tetap tepat **12 tabel relasional 3NF** (`users`, `profil_sekolah`, `kurikulum_materi`, `fasilitas`, `guru`, `berita_agenda`, `prestasi_siswa`, `tahun_ajaran`, `gelombang_ppdb`, `pendaftaran_siswa`, `orang_tua_siswa`, `pembayaran_ppdb`). Dilarang membuat migrasi tabel baru.
3. **Public Route Contract Stability:** 5 rute publik (`/`, `GET /daftar`, `POST /daftar`, `/cek-status`, `/cek-status/token/{no}`) beserta kontrak variabel Blade dan *rate limiter* tidak boleh diubah.
4. **Registration Business Rules:**
   - Usia minimal **48 bulan (4 tahun) per 1 Juli**, **tanpa batas atas penolakan** (anak usia 7+ tahun diterima).
   - Pilihan Kelompok Belajar A/B **fleksibel** (tidak dikunci oleh usia).
   - Cek status memakai **NIK Anak (16 digit) + 4 digit terakhir No. HP/WA** (bukan tanggal lahir), tersamarkan (UU PDP), dan menyembunyikan data *soft-deleted*.
   - Alur pembayaran 3 tahap (`pembayaran_1` dua langkah: catat nominal lalu verifikasi via `QuotaService::takeSeat()` + `lockForUpdate()`; `cicilan_2` & `pelunasan` tidak memotong kuota ulang atau menimpa status `diterima`).
5. **Security & UU PDP:** Otorisasi wajib melalui Gate/Policy (`AdminPolicy`, `KepsekPolicy`) dan `RoleMiddleware`; dilarang menulis pengecekan `if ($user->peran === ...)` di Controller.
6. **Test-First & Zero Regression:** Seluruh perubahan wajib mempertahankan kelulusan **197 pengujian Pest (1.055 assertions)** tanpa mengubah `UserSeeder.php` (yang sengaja *deferred* 0 record).

---

## 4. Guardrail Khusus UI Polish (Fitur 5 — Branch `ui-polish`)

- **Tema Warna Resmi (Permintaan Klien):** Primer **Deep Purple (`#593B59`)**, Hover **`#4A2F4A`**, Aksen **`#765575`**, Tint **`#F3EAF0`**, Rose **`#C98F9B`**, Canvas **`#FBF5F0`**, Card **`#FFFFFF`**. Dilarang memakai warna hijau sebagai warna primer maupun kelas `indigo` generik. Warna hijau (`#1F6A3F` / `#EAF6EE`) khusus untuk status semantik sukses/`diterima`.
- **Dilarang Mengubah Saat Edit Blade:** Nama `route()`, atribut `name` pada `<input>`/`<select>`/`<textarea>`, *action* form, logika Controller/Policy, batas *rate limiter*, serta teks validasi/status yang diuji oleh Pest.
- **Akses Kepala Sekolah pada Tabel Pendaftar:** Kolom **`Aksi` wajib tetap tampil** memuat tautan **"Lihat Detail"** (agar Kepsek dapat mengakses 1 aksi tulis eksklusif pengesahan `diterima` + penetapan kelas), sementara tombol tulis/hapus milik Admin TU disembunyikan.
- **Statistik Dasbor Wajib:** Pertahankan seluruh cakupan statistik sesuai 4 butir `DESIGN.md` §Dashboard Card: kuota Kelompok A/B, ringkasan `per_status`, rincian `per_status_berkas`, serta **2 metrik keuangan terpisah** (**Total Diterima** dan **Total Terverifikasi**).

---

## 5. Perintah Validasi Standar

```powershell
# Build aset frontend (wajib setelah edit CSS/Blade Tailwind 4)
npm run build

# Jalankan seluruh 197 pengujian otomatis Pest
php artisan test

# Bersihkan cache konfigurasi jika mengubah .env
php artisan config:clear
```