# ROADMAP.md — Peta Jalan Proyek `web-daarussalam`

## Fase 1 — Fondasi Backend & Fitur Inti (Selesai — Converged)

- [x] **Fitur 1:** Skema 12 tabel MySQL 8.0 (3NF), Eloquent Models, Seeders (`UserSeeder` *deferred*), dan Auth RBAC (`admin` vs `kepsek`).
- [x] **Fitur 2:** CRUD 6 modul CMS (`profil_sekolah`, `kurikulum_materi`, `fasilitas`, `guru`, `berita_agenda`, `prestasi_siswa`), Tahun Ajaran, 3 Gelombang, `QuotaService` (`lockForUpdate()`), dan Ringkasan CMS Kepala Sekolah.
- [x] **Fitur 3:** Portal Publik (`/`), Pendaftaran Daring 4 Tahap (`/daftar`), validasi usia ≥ 48 bulan per 1 Juli tanpa batas atas, sanitasi HP, *shared public rate limiter*, dan Cek Status UU PDP (`/cek-status`).
- [x] **Fitur 4:** Operasional PPDB Admin TU, input luring, berkas susulan, pembayaran 3 tahap (alur 2 langkah `pembayaran_1`), penolakan (`ditolak` + `alasan_penolakan`), *soft delete* kuota, pengesahan eksklusif Kepala Sekolah, statistik (`T048` `per_status_berkas`, 2 metrik keuangan), `T049` (`verified_at`/`approved_at`), `T050` (ekspor kosong), Formulir PDF 1 halaman A4, dan ekspor PDF/Excel.
- [x] **Verifikasi Backend:** 197 pengujian Pest (1.055 *assertions*) lulus di MySQL 8.0.46; 0 *gap findings*.

---

## Fase 2 — Persiapan UI Polish & Infrastruktur Kerja (Selesai)

- [x] Audit paket *front-end* rekan (`ppdb-ra-daarussalam-v1.zip`) — diputuskan hanya adopsi aset visual resmi secara selektif.
- [x] Instalasi skill Hermes (`frontend-design`, `web-design-guidelines`, `impeccable@4.13.16` + `impeccable-design-hook`).
- [x] Pembuatan cabang `ui-polish` dan pemasangan dependensi `npm install`.
- [x] Revisi final `PRD.md`, `PROJECT.md`, `DESIGN.md`, dan `.impeccable/design.json` dengan warna primer **Deep Purple (`#593B59`)**.
- [x] Konfigurasi Hermes ke `agentrouter.org` (`deepseek-v4.1-flash`) dan pemasangan `Hermes_Gateway` Telegram.
- [x] Pembaruan Proposal Skripsi ke `v15` (tabel hitam-putih, RAB Rp150.000, sinkronisasi Bab III & Lampiran III).

---

## Fase 3 — Fitur 5: UI Polish (Branch `ui-polish`)

### Gelombang 1: Portal Publik (`resources/views/public/`)
- [x] Salin aset visual resmi (9 berkas: font Plus Jakarta Sans, logo RA, foto hero/gedung, 5 ilustrasi fasilitas) ke `public/assets/` dan `public/uploads/illustrations/`.
- [x] Konfigurasi token `@theme` Deep Purple (`#593B59`) dan font `Plus Jakarta Sans` pada `resources/css/app.css` (Tailwind 4.0 + Vite).
- [x] Redesign & polish 4 halaman publik (`/`, `/daftar`, `/cek-status`, `/cek-status/token/{no}`): Tailwind utility + token Deep Purple, section `#cek-status` baru di beranda, error validasi redirect `back()`, kontainer `max-w-3xl`.
- [x] Verifikasi Gelombang 1: `npm run build` sukses & `php artisan test` tetap **197 passed**; sudah di-commit (`cefe04f` docs, `7fc7440` feat ui) — sisa: cek mobile fisik.

### Gelombang 2: Dashboard Back-Office (`resources/views/admin/`)
- [x] Satukan layout Admin TU & Kepala Sekolah ke Tailwind CSS 4.0 + Vite dengan tema Deep Purple (`#593B59`): `admin/layouts/app.blade.php` (CDN dihapus, `@vite`, nav + pill peran), `admin/auth/login.blade.php`, dasbor Admin TU & Kepsek, CMS Kepsek, `pendaftaran/{index,show,create,edit,form}`, `pembayaran/rekap` — 0 `indigo-*` dan 0 CDN.
- [x] Rapikan kartu statistik dasbor (kuota A/B, status pendaftaran, `per_status_berkas`, **Total Diterima**, **Total Terverifikasi**).
- [x] Rapikan tabel pendaftar & filter: kolom **Bayar** (badge dari accessor `status_bayar` di model, controller tak diubah), NIK sub-teks font-mono, **Aksi → Lihat Detail** tetap tampil untuk Kepala Sekolah; badge **Mode Baca** (CMS/pembayaran) dan **Akses Pimpinan** (daftar/rincian pendaftar).
- [x] Verifikasi Gelombang 2: `npm run build` sukses, `php artisan test` tetap **197 passed**, uji login kedua peran di peramban — ter-commit `c1aca90`.
- [x] **Gelombang 3 (bugfix & audit):** P0 — `tahun-ajaran/index` & `gelombang/index` dibungkus `admin.layouts.app` (sebelumnya HTML mentah tanpa nav); PDF form/list/rekap diwarnai Deep Purple (tetap 1 halaman A4, tanpa `@vite`); focus ring `brand-primary/25`→penuh (kontras ≥3:1) di 14 view; step dot `/daftar` 44 px + judul "Langkah N dari 4"; filter pendaftar responsif 1/2/4 kolom; disabled select, empty state, CTA "Atur Tahun Ajaran", menu "Kelola Pembayaran" → `admin.pembayaran.rekap`.
- [x] Verifikasi Gelombang 3: `npm run build` + `php artisan test` **197 passed (1.055 assertions)** — ter-commit `6444460` & ter-push ke `origin/ui-polish`; seluruh Fitur 5 (Gelombang 1–3) selesai.
- [ ] Smoke test visual Fitur 5 oleh pemilik proyek (desktop + HP) — prasyarat sebelum merge `ui-polish` ke cabang utama.

---

## Fase 4 — Smoke Test, Deployment & Evaluasi Skripsi

- [ ] Gabungkan (merge/PR) cabang `ui-polish` ke cabang utama setelah seluruh uji lulus.
- [ ] *Smoke test* menyeluruh di lokal (`php artisan serve`) untuk seluruh alur Publik, Admin TU, dan Kepala Sekolah.
- [ ] Publikasi ke *shared hosting* + domain (`.my.id` / `.web.id`) + SSL HTTPS (termasuk unggah `public/build/`, `.env` produksi, `migrate --force`, dan pembuatan akun riil Admin TU & Kepsek).
- [ ] Eksekusi & dokumentasi 16 skenario Black Box Testing (`BB-01` s.d. `BB-16`).
- [ ] Pelaksanaan UAT via Google Form (2 Pengelola Internal + 10 Perwakilan Orang Tua) dan perhitungan skor normalisasi Riduwan.
- [ ] *(Opsional)* Pembaruan dokumen skripsi `v16` (tambah `verified_at` & `approved_at` di Tabel 8) serta penyusunan Bab IV dan Bab V.