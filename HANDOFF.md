# HANDOFF.md — Status Terkini & Langkah Berikutnya

> **Terakhir diperbarui:** 20 Desember 2026  
> **Cabang Git Aktif:** `ui-polish` (berbasis `persiapan-spek` yang sudah *Converged*)  
> **Status Pengujian Terakhir:** **197 passed (1.055 assertions)** di MySQL 8.0.46 (*strict mode*)

---

## 1. Ringkasan Kondisi Saat Ini

### Selesai & Terverifikasi
- **Audit Konflik Dokumen vs Kode (A1–A5, B1–B3, D1–D3) — dieksekusi 18 Des 2026:**
  - Token diseragamkan ke format kode `PPDB-YYYY-XXXXX` (5 digit, tanpa `RA`) di `PRD.md`, `DESIGN.md`, `PROJECT.md`, `DECISIONS.md`, `.impeccable/design.json`.
  - `PRD.md`: `/cek-status` ditetapkan `POST`-only dengan formulir `#cek-status` di beranda; catatan zona waktu (`config/app.php` tetap `UTC`, pemanggil wajib `now('Asia/Jakarta')`) ditambahkan; lebar kontainer diselaraskan.
  - `PublicHomeController:31` & `PublicRegistrationController:143` → `now('Asia/Jakarta')`.
  - `.env.example` → `CACHE_STORE=file`, `QUEUE_CONNECTION=sync`; `README.md` → Node ≥20.19 (Vite 7), `npm run build` wajib, 13 berkas migrasi, pohon tes aktual; `DESIGN.md` → `#D5C8CE` dihapus, token `--color-accent-rose-soft: #F4E3E7` ditambahkan; `AGENTS.md` §4 → 4 cakupan statistik.
- **Fitur 5 — UI Polish Gelombang 1 (Portal Publik) — selesai & ter-commit (`cefe04f`, `7fc7440`):**
  - `resources/css/app.css`: `@theme` Deep Purple (`#593B59`, `#4A2F4A`, `#765575`, `#F3EAF0`, `#C98F9B`, `#F4E3E7`, `#FBF5F0`, kanvas/kartu, teks, border, 4 warna status) + `@font-face` Plus Jakarta Sans + base body.
  - 9 aset v1 disalin ke `public/assets/{fonts,images,images/illustrations}` & `public/uploads/illustrations/`.
  - 4 view publik (`home`, `daftar`, `cek-status`, `token`) ditulis ulang dengan utility Tailwind + `@vite`; inline CSS hijau & CDN dihapus. Beranda kini punya section `#cek-status` (form `POST /cek-status`, error validasi `back()` + `@error`, tautan nav `#cek-status`), kontainer token `max-w-3xl`. Nama `route()`, atribut `name`, action form, teks validasi tidak diubah.
  - `tests/TestCase.php`: `$this->withoutVite()` agar tes tidak bergantung manifest build.
  - Terverifikasi di peramban (`php artisan serve` port 8123): beranda, anchor `#cek-status`, submit tidak valid → redirect `/` dengan daftar error, `/daftar` 4 tahap + validasi klien.
- **Adopsi Desain Stitch AI — Batch 1 (Portal Publik) — selesai (20 Des 2026):**
  - Sumber: `C:\Users\User\OneDrive\Documents\stitch-daarussalam\layar-01..03` (desktop 1440 + mobile 375). Tidak ada `cdn.tailwindcss.com`, Google Fonts eksternal, Material Symbols, ikon/QR code, dummy data statis, `indigo-*`, atau warna hijau primer yang ikut masuk; semua warna dipetakan ke token `@theme` Deep Purple dan tetap `@vite(['resources/css/app.css', 'resources/js/app.js'])`.
  - `public/home.blade.php`: navbar putih sticky (logo + "Yayasan Al-Huda · Bojonggede", anchor `Profil`/`Program`/`Fasilitas`/`Guru`/`Cek Status`, tombol `Daftar Sekarang`), drawer mobile (button `aria-expanded` + `aria-controls`, link menutup drawer), hero 12 kolom (badge eyebrow, h1 display, CTA, strip kuota dua progressbar `role="progressbar"`), pita ungu 4 kolom info PPDB, `#profil` 5/7 kolom + NSM/NPSN/akreditasi, pita `#cek-status` latar `#F3EAF0` dengan satu kartu form putih (grid 12 kolom: NIK 5 + 4 digit HP 4 + tombol 3), Kurikulum adaptif (1 kategori → grid 4 kolom; >1 → 3 kolom ber-border atas bergantian), Fasilitas galeri `4:3`, Guru kartu potret 3 kolom, Berita editorial `16:10`, Prestasi daftar editorial 12 kolom, footer 3 kolom + bar copyright.
  - `public/daftar.blade.php`: tajuk editorial (badge gelombang, h1, banner "Tanpa Akun Login & Tanpa Unggah Berkas"), **connected stepper** 4 tahap (dot 44px, garis penghubung, legenda Aktif/Tahap Selesai/Belum Diisi), kartu form putih dengan header "Tahap N" + label "Langkah N dari 4", tombol full-width di mobile, footer ringkas. **Perbaikan fungsional:** menambahkan checkbox `persetujuan_data` (sebelumnya tidak ada di view padahal wajib di `StorePendaftaranRequest` → submit dari browser selalu gagal) dan `novalidate` + validasi klien yang mengenali checkbox/`change`, sehingga tidak ada console error "invalid form control not focusable". JS `showStep(1..4)`, `validateStep`, `nextStep`, `prevStep` dipertahankan; nama `name`, `id`, `old()`, `@error`, `route()`, `@csrf` tidak diubah. Tanpa field unggah berkas; tidak ada batas usia atas; pilihan Kelas A/B tetap fleksibel.
  - `public/cek-status.blade.php` (Layar 3): tajuk editorial UU PDP, kartu hasil `shadow-md` berisi badge token `PPDB-YYYY-XXXXX`, badge status semantik, dl 4 kolom (nama, NIK tersamar, tahun & gelombang, kelompok), blok Status Berkas Fisik + Status Pembayaran, blok Informasi Orang Tua tersamarkan, aksi "Cek Data Lain" + "Lihat Detail Lengkap" (tanpa QR code / unduh PDF palsu).
  - `public/token.blade.php`: kartu detail senada — badge token + status, dl ringkas, Data Calon Peserta Didik, Data Orang Tua tersamarkan (No. KK, NIK, HP/WA, alamat tersamar), Pembayaran; kontainer `max-w-3xl`.
  - `resources/css/app.css`: tambah token `--color-status-*-bg` (`#EAF6EE`, `#EAF2FA`, `#FDF4E3`, `#FEECEB`) dan `--color-step-inactive-text: #4A4449`.
  - Verifikasi: `npm run build` ✓, `php artisan test` **197 passed (1.055 assertions)**; peramban 1280px & 375px — 0 overflow horizontal, 0 gambar rusak, 0 error konsol; langkah 1→4 `/daftar` berjalan (validasi klien, stepper aktif/selesai, blokir submit tanpa persetujuan), submit sukses mendapat `PPDB-2027-00004` (record uji dihapus lagi setelah verifikasi), `#cek-status` salah → flash "Data tidak ditemukan", benar → hasil dengan NIK tersamar; halaman token tidak membocorkan NIK/KK utuh. Server uji sudah dimatikan.
- **Fitur 5 — Perombakan visual beranda publik (`resources/views/public/home.blade.php`) — selesai (19 Des 2026):**
  - Navbar: anchor `Profil`, `Program`, `Fasilitas`, `Guru` + `Cek Status` + tombol `Daftar` (desktop), menu mobile `<details>`/`<summary>` tanpa JS; semua target 44px.
  - Hero: badge eyebrow (Akreditasi · PPDB TA · NPSN) di atas `h1`, strip kartu kuota Kelas A/B (`tabular-nums`, "sisa N", progress bar); split hero + strip ungu ringkasan dipertahankan.
  - `#cek-status`: satu pita `#F3EAF0` full-bleed, split kiri judul + 3 poin (2 faktor NIK+4 digit HP, UU PDP, token/berkas) / kanan satu kartu putih form (`sm:grid-cols-[1.6fr_1fr_auto]`, tombol sejajar input); pembungkus kartu ganda dibuang.
  - Kurikulum adaptif: 1 kategori → `grid-cols-1 sm:grid-cols-2 lg:grid-cols-4`; >1 kategori → `md:grid-cols-2 lg:grid-cols-3`. Guru → kartu potret 3 kolom (avatar inisial ungu / `foto_path`, pill jabatan + kualifikasi). Fasilitas → galeri `aspect-[4/3]` 2 kolom. Berita → kartu gambar `16/10` `md:grid-cols-2`. Prestasi → daftar editorial bergaris. Ritme latar canvas/putih/ungu selang-seling.
  - Footer 3 kolom (logo+ringkasan, kontak+jam layanan, tautan cepat + `route('login')` "Masuk staf") + bar copyright tipis.
  - Nama `route()`, atribut `name` form, action form, teks validasi/status, dan controller/routes tidak diubah. `npm run build` ✓, `php artisan test` **197 passed (1.055 assertions)**, verifikasi peramban 1280px & 375px (0 overflow horizontal, 0 gambar rusak).
  - **Data demo lokal (DB saja, TIDAK di-commit, seeder tidak disentuh):** profil resmi (Jl. Tugu Pahlawan Bojonggede, `+62 857-1400-6700`, `ra.daarussalamoke@gmail.com`, sejarah Yayasan Pondok Pesantren Al-Huda), 3 kategori Kurikulum (12 materi), 4 Fasilitas (`fasilitas-*.jpg`), 4 Berita, 4 Prestasi. Skrip idempoten: `C:\Users\User\AppData\Local\hermes\cache\scratch\seed_demo_home.php` (jalankan `php artisan tinker --execute="require '<path>';"`). Di mesin lain beranda kosong sampai CMS diisi.
- **Fitur 5 — UI Polish Gelombang 3 (bugfix, PDF, audit) — selesai & ter-commit (`6444460`), ter-push ke `origin/ui-polish`:**
  - **P0 layout**: `admin/tahun-ajaran/index.blade.php` & `admin/gelombang/index.blade.php` sebelumnya dirender tanpa `@extends('admin.layouts.app')` (HTML mentah tanpa nav/kontainer); kini dibungkus layout + `@section('title')`/`@section('content')`.
  - PDF 3 template (`exports/registration-form`, `exports/registration-list`, `admin/exports/pembayaran-rekap`) dipetakan ke Deep Purple (0 sisa biru `#2563EB`/`#1E40AF`/`#DBEAFE`/`#BFDBFE`/`#F0F9FF`, 0 `#333`); tetap CSS inline tanpa `@vite`, `registration-form` tetap **1 halaman A4** (diverifikasi via PdfExportService: 882 kB/1 hlm, list 880 kB/1 hlm, rekap 878 kB/1 hlm).
  - Aksesibilitas: `focus:ring-brand-primary/25` (kontras 1,54:1 pada putih) → `focus:ring-brand-primary` penuh di 14 view; checkbox CMS dikecualikan dari aturan 44px; checkbox gelombang `h-4`→`h-5`; step dot `/daftar` `h-9`→`h-11` (44px) + judul tahap menjadi "Langkah N dari 4: …".
  - Bugfix visual: `<select>` ber-`@disabled` di `pendaftaran/form` diberi gaya disabled; filter `pendaftaran/index` `grid-cols-2`→`grid-cols-1 sm:grid-cols-2 md:grid-cols-4` (tidak terpotong di 375 px); "Lihat Detail" selalu bergaris bawah; empty state `ppdb-stats` + CTA "Atur Tahun Ajaran" (khusus Admin TU) dan `pembayaran/rekap` `py-8`; menu dasbor "Kelola Pembayaran" diarahkan ke `admin.pembayaran.rekap` (sebelumnya salah ke `admin.pendaftaran.index`); duplikasi label "PPDB …" di beranda dihapus; nilai token `break-words` agar NIK/No. HP panjang tidak meluber.
  - **Backlog audit (sengaja TIDAK diubah karena terkunci tes):** enum mentah `belum_dicek` (`ReportingDashboardAccessTest:72`) dan `pembayaran_1` (`PendaftaranManagementTest:112`) wajib tetap tampil; label filter cukup `aria-label`; total rekap di dalam area scroll tabel dibiarkan.
- **Fitur 5 — UI Polish Gelombang 2 (Back-Office `resources/views/admin/`) — selesai & ter-commit (`c1aca90`):**
  - `admin/layouts/app.blade.php`: CDN Tailwind dihapus → `@vite`, token Deep Purple, pill peran, nav memakai `route()` (bug lama `/admin/pembayaran/rekap` → `route('admin.pembayaran.rekap')`).
  - `admin/auth/login.blade.php`, dasbor Admin TU & Kepala Sekolah, `kepsek/cms/index`, `partials/ppdb-stats`, `pendaftaran/{index,show,create,edit,form}`, `pembayaran/rekap`, `profil-sekolah/cms/{list,form}` dimigrasikan; tidak ada lagi `indigo-*` maupun CDN di `resources/views` (kecuali `welcome.blade.php` bawaan Laravel yang tidak dirutekan).
  - D1: kolom **Bayar** memakai accessor computed `status_bayar` di `App\Models\PendaftaranSiswa` (nilai `belum_bayar`/`cicilan`/`lunas` dari relasi `pembayaran` + `tahunAjaran->total_biaya`; bukan kolom fisik DB, menjaga 3NF). `PendaftaranController@index` menambah `'pembayaran'` di `with([...])` agar tidak N+1. NIK jadi sub-teks `font-mono text-xs` di bawah Nama Anak.
  - D2: tautan aksi "Rincian" → **Lihat Detail**; kolom Aksi tetap ada untuk Kepala Sekolah hanya berisi "Lihat Detail".
  - D3: teks "Tampilan baca saja untuk Kepala Sekolah." dipertahankan; badge pill **Mode Baca** di ringkasan CMS Kepsek + rekap pembayaran (non-admin), **Akses Pimpinan** di daftar & rincian pendaftar (non-admin).
  - 4 cakupan statistik dasbor dipertahankan (kuota A/B, `per_status`, `per_status_berkas`, Total Diterima vs Total Terverifikasi).
  - Verifikasi: `npm run build` 589 ms (`app-BhnL-e6X.css` 69.94 kB), `php artisan test` **197 passed (1.055 assertions)**, peramban login Admin TU & Kepala Sekolah (0 CDN, 0 `indigo-*`, aset build HTTP 200; data uji sementara sudah dihapus).
- **Backend Fitur 1–4 (Converged):** Seluruh 12 tabel 3NF, 6 modul CMS, pendaftaran daring 4 tahap, cek status UU PDP (NIK + 4 digit akhir HP), operasional Admin TU (input luring, berkas susulan, pembayaran 3 tahap dengan alur 2 langkah `pembayaran_1`, tolak dengan `alasan_penolakan`, *soft delete* kuota), pengesahan Kepala Sekolah, statistik (`per_status_berkas`, *Total Diterima* vs *Total Terverifikasi*), cetak Formulir PDF 1 halaman A4, serta ekspor PDF/Excel telah tuntas (`T048`, `T049`, `T050` selesai; 0 *gap findings*).
- **Perbaikan Lingkungan Lokal:** `.env` diarahkan ke `CACHE_STORE=file` dan `QUEUE_CONNECTION=sync` agar `/login` tidak mencari tabel `cache`. Akun uji lokal (`admin@daarussalam.test` & `kepsek@daarussalam.test`, sandi `password123`) dibuat langsung via Tinker tanpa menyentuh `UserSeeder.php`.
- **Sinkronisasi Dokumen Acuan (Tema Deep Purple):** `PRD.md`, `PROJECT.md`, `DESIGN.md`, dan `.impeccable/design.json` telah diperbarui menggunakan warna primer **Deep Purple (`#593B59`)** sesuai permintaan klien dan diselaraskan 100% dengan backend Fitur 1–4.
- **Proposal Skripsi:** Versi `v15` selesai (tabel hitam-putih + header abu-abu muda, RAB Rp150.000 tanpa konsumsi, Bab III & Lampiran III sinkron Fitur 1–4).
- **Hermes & Remote Telegram:** Terhubung ke `agentrouter.org` (`custom:AgentRouter_openai`, model `deepseek-v4.1-flash`) dan `Hermes_Gateway` aktif sebagai Windows Scheduled Task.

### Belum Dikerjakan
- **Smoke test visual Fitur 5 (oleh pemilik proyek):** cek desktop + HP sebelum merge — (a) portal publik (`/`, `/daftar`, `/cek-status`, halaman token), (b) back-office Admin TU & Kepala Sekolah, (c) PDF formulir/list/rekap. Cabang `ui-polish` belum di-merge.
- **Publikasi & Evaluasi Akhir:** merge `ui-polish` ke cabang utama, *deployment* ke *shared hosting* + SSL, eksekusi 16 skenario Black Box (`BB-01` s.d. `BB-16`), dan UAT Google Form (2 internal + 10 orang tua).

---

## 2. Langkah Berikutnya (Prioritas Eksekusi Sekarang)

1. **Smoke test visual oleh pemilik proyek (sebelum merge):** jalankan `php artisan serve`, cek ketiga kelompok Gelombang 1–3 + perombakan visual beranda (`home.blade.php`) di desktop & HP (lihat §1 "Belum Dikerjakan"). Fitur 5 Gelombang 1–3 sudah selesai, di-commit (`7fc7440`, `c1aca90`, `4ee72f3`, `6444460`), perombakan beranda di-commit terpisah, dan semuanya di-push ke `origin/ui-polish`; **197 passed (1.055 assertions)**.
2. **Setelah visual disetujui:** merge `ui-polish` ke cabang utama, lalu Publikasi & Evaluasi Akhir (smoke test peramban menyeluruh, deployment shared hosting + SSL, 16 skenario Black Box, UAT Google Form).

---

## 3. Catatan Penting untuk Sesi Telegram / Sesi Baru

- Jika mengakses dari Telegram dan tidak bisa `/resume` sesi VS Code karena pembatasan lintas platform, gunakan tool `session_search` untuk menarik konteks sesi **`Fitur 5 - UI Polish`**, lalu jadikan `HANDOFF.md` dan `ROADMAP.md` sebagai acuan utama.
- Jika `terminal.cwd` di `config.yaml` Hermes belum mengarah ke `C:/Users/User/OneDrive/Documents/web-daarussalam`, pastikan selalu `cd` ke folder proyek sebelum menjalankan perintah Artisan/Git.