---
name: RA Daarussalam PPDB
description: Sistem informasi CMS (6 modul) dan PPDB/SPMB berbasis web untuk RA Daarussalam
---

## Overview
**Design North Star: "Hangat, Ramah Keluarga & Berwibawa (Identitas Ungu RA Daarussalam)"**

Desain CMS dan PPDB/SPMB RA Daarussalam menyatukan Portal Publik dan Dashboard Admin TU/Kepala Sekolah menggunakan **Tailwind CSS 4.0 + Vite** dengan warna primer **Deep Purple (`#593B59`)** sesuai permintaan pihak RA Daarussalam dan identitas seragam/brosur resmi sekolah, dipadukan aksen **Dusty Rose (`#C98F9B`)** serta latar **Warm Cream (`#FBF5F0`)**. Font utama **Plus Jakarta Sans** memberikan keterbacaan tinggi pada label formulir mobile, tabel administrasi, dan angka Rupiah.

Antarmuka dibagi menjadi dua area utama:
1. **Portal Publik (`resources/views/public/`)** — Beranda 6 modul CMS, formulir pendaftaran daring 4 tahap tanpa login (usia >= 48 bulan per 1 Juli tanpa batas atas, pilihan Kelas A/B fleksibel), dan halaman cek status tersamarkan UU PDP (NIK Anak + 4 digit terakhir No. HP/WA).
2. **Dashboard Back-Office (`resources/views/admin/`)** — Statistik kuota, rincian `per_status_berkas`, dua metrik keuangan terpisah (*Total Diterima* vs *Total Terverifikasi*), tabel pendaftar dengan filter multi-kolom, serta pemisahan UI peran Admin TU dan Kepala Sekolah sesuai Gate/Policy.

**Key Characteristics:**
- Tailwind CSS 4.0 (`@theme` tokens) + Vite build (wajib `npm run build` sebelum publikasi ke shared hosting)
- Warna primer **Deep Purple (`#593B59`)** di seluruh header, tombol utama, fokus input, dan indikator aktif; warna hijau hanya digunakan untuk status semantik sukses/`diterima`
- Multi-step form 4 tahap dengan indikator progres visual ungu berstandar kontras WCAG AA
- Validasi sisi klien dan umpan balik validasi sisi server yang jelas tanpa mengubah pesan/atribut yang diuji Pest
- Pemisahan UI peran yang akurat: Admin TU memegang aksi tulis operasional, sedangkan Kepala Sekolah tetap memiliki akses **"Lihat Detail"** untuk aksi tunggal pengesahan `diterima` + penetapan kelas
- Responsif mobile-first dengan touch target minimal **44px × 44px**
- Font Plus Jakarta Sans sebagai tipografi utama

## Colors

Seluruh warna primer dan fokus menggunakan tema **Deep Purple** melalui token `@theme` Tailwind CSS 4.0 (hindari warna hijau untuk tombol/header utama maupun biru-indigo generik; warna hijau dikhususkan bagi status semantik selesai/diterima):
- **Deep Purple (`--color-brand-primary`: `#593B59`)**: Warna primer utama untuk header, tombol primary, langkah aktif, fokus input, badge token, dan judul bagian (kontras 9,57:1 pada putih — WCAG AAA)
- **Dark Deep Purple (`--color-brand-hover`: `#4A2F4A`)**: Hover state untuk tombol primary (kontras 11,69:1 pada putih)
- **Medium Plum (`--color-brand-accent`: `#765575`)**: Aksen ungu sekunder dan highlight (kontras 6,31:1 pada putih)
- **Soft Purple Tint (`--color-brand-tint`: `#F3EAF0`)**: Latar lembut untuk ikon statistik, badge token, hero section, dan badge peran pimpinan
- **Dusty Rose (`--color-accent-rose`: `#C98F9B`) / Soft Rose (`#F4E3E7`)**: Aksen dekoratif lembut pendukung identitas RA
- **Warm Cream Canvas (`--color-surface-canvas`: `#FBF5F0`)**: Latar utama halaman yang hangat
- **Card (`--color-surface-card`: `#FFFFFF`)**: Latar kartu, tabel, dan formulir
- **Neutral Text & Border**: `#202A35` (text primary, kontras 13,45:1 di atas canvas), `#556270` (text muted/secondary, kontras 5,77:1 di atas canvas), `#E8DDE2` (border kartu/tabel), `#766B74` (border kontrol input)
- **Semantic Status**: Success `#1F6A3F` / bg `#EAF6EE` (selesai / `diterima`), Info `#1E4B7A` / bg `#EAF2FA` (`terverifikasi`), Warning `#7D5000` / bg `#FDF4E3` (`menunggu_verifikasi`), Error `#B42318` / bg `#FEECEB` (`ditolak` & galat validasi)

| Role | Token `@theme` | Hex | Usage |
|------|----------------|-----|-------|
| Primary | `--color-brand-primary` | `#593B59` | Header, primary buttons, active step, focus border, section titles |
| Primary Hover | `--color-brand-hover` | `#4A2F4A` | Hover state primary button |
| Accent Purple | `--color-brand-accent` | `#765575` | Secondary purple accents & highlights |
| Brand Tint | `--color-brand-tint` | `#F3EAF0` | Token badge background, stat icon container, role badge, hero tint |
| Accent Rose | `--color-accent-rose` | `#C98F9B` | Soft decorative accent & subtle borders |
| Accent Rose Soft | `--color-accent-rose-soft` | `#F4E3E7` | Latar dekoratif rose lembut (badge/panel) |
| Background | `--color-surface-canvas` | `#FBF5F0` | Warm Cream page background |
| Card | `--color-surface-card` | `#FFFFFF` | Form card, stat card, and table surface |
| Text Primary | `--color-text-primary` | `#202A35` | Main text |
| Text Muted | `--color-text-muted` | `#556270` | Help text, labels, timestamps |
| Border | `--color-border-default` | `#E8DDE2` | Card borders, table dividers, subtle outlines |
| Border Control | `--color-border-control` | `#766B74` | Form input & select borders (accessible contrast) |
| Success | `--color-status-success` | `#1F6A3F` | Completed step indicator, status `diterima` (strictly semantic) |
| Info | `--color-status-info` | `#1E4B7A` | Status `terverifikasi` |
| Warning | `--color-status-warning` | `#7D5000` | Status `menunggu_verifikasi`, catatan berkas susulan |
| Error | `--color-status-error` | `#B42318` | Error messages, invalid input borders, status `ditolak` |

## Typography

**Font utama: Plus Jakarta Sans** (fallback: `system-ui, sans-serif`)

| Role | Properties | Usage |
|------|------------|-------|
| Display | 48px, 700 | Hero / main page titles |
| Headline | 24px, 600 | Section titles, card headings |
| Title | 18px, 500 | Step titles, modal titles |
| Body | 16px, 400 | Main prose, descriptions |
| Label | 14px, 500 | Form field labels, table headers |
| Small | 12px, 400 | Help text, error messages, timestamps |

## Layout

**Container Width Rules:**
- **Formulir `/daftar`, `/cek-status`, & `/cek-status/token/{no}`**: `max-w-3xl` (~768px–800px) — fokus pada kenyamanan pengisian formulir
- **Beranda publik (`/`)**: `max-w-6xl` — ruang untuk hero section, status gelombang/kuota, dan 6 modul CMS
- **Dashboard Admin TU & Kepala Sekolah**: `max-w-7xl` — ruang untuk kartu statistik, tabel multi-kolom, dan filter

**Grid Systems:**
- Form row grid: 2 kolom pada desktop (`sm:grid-cols-2` / `md:grid-cols-2`), 1 kolom pada mobile (`< 640px`)
- Gap: `gap-4` untuk desktop, `gap-3` untuk mobile

**Responsive Breakpoints:**
- Mobile: `< 640px` (single column, mobile-first)
- Tablet: `640px–1023px` (2-column grid where appropriate)
- Desktop: `>= 1024px` (full multi-column layout)

## Elevation & Depth

Menggunakan skala bayangan Tailwind secara konsisten sesuai hierarki kartu:
- **Dashboard Stat Card & CMS Card**: `shadow-sm` (`0 1px 2px rgba(32,42,53,0.06)`)
- **Result Card (`/cek-status`)**: `shadow-md` (`0 4px 6px -1px rgba(32,42,53,0.1)`)
- **Central Form Card (`/daftar`)**: `shadow-lg` (`0 10px 15px -3px rgba(32,42,53,0.12)`)
- **Input Focus Ring**: `ring-2 ring-brand-primary/25` (`0 0 0 3px rgba(89,59,89,0.22)`) — ring fokus Deep Purple
- **Modal Overlay**: `bg-black/50` untuk backdrop

## Shapes

**Corner Radius Scale:**
- xs: `0px`
- sm (`rounded-md`): `6px` — inputs, buttons, token badge
- md (`rounded-lg`): `8px` — cards, tables, alerts, containers
- lg (`rounded-xl`): `12px` — large feature blocks

**Borders:**
- Card/table border: `1px solid #E8DDE2`
- Input normal border: `1px solid #766B74` (kontras >= 3:1 terhadap putih)
- Focus border: `border-brand-primary` (`#593B59`) dengan `ring-2 ring-brand-primary/25`
- Error border: `1px solid #B42318`

## Components

### Step Indicator (Portal Publik `/daftar`)
Character: Indikator progres melingkar 4 tahap pendaftaran dengan kontras WCAG AA (minimal 4,5:1).
- **Inactive**: Lingkaran `bg-[#E8DDE2]` dengan teks **`text-[#4A4449]`** (kontras 7,17:1 — lulus WCAG AA/AAA)
- **Active**: `bg-brand-primary` (`#593B59`) dengan teks putih
- **Completed**: `bg-status-success` (`#1F6A3F`) dengan teks putih
- Position: Rata tengah horizontal dengan label tahap di bawah setiap lingkaran

### Form Card (Formulir `/daftar` & `/cek-status`)
Character: Pembungkus utama formulir selebar `max-w-3xl mx-auto`.
- Background: White (`#FFFFFF`), border `1px solid #E8DDE2`, border-radius `8px`, shadow `shadow-lg`
- Header: `bg-brand-primary` (`#593B59`), teks putih, padding `px-6 py-5`
- Body padding: `p-6 sm:p-8`
- Aturan tampilan formulir: jangan menambahkan pembatasan usia maksimum (usia >= 48 bulan per 1 Juli tanpa batas atas) dan jangan mengunci pilihan Kelompok A/B berdasarkan umur

### Home Page CMS (Beranda `/`)
Character: Halaman beranda publik selebar `max-w-6xl mx-auto` dengan 6 modul CMS (Profil Sekolah, Kurikulum & Materi, Fasilitas, Tenaga Pendidik/Guru, Berita & 11 Agenda, Prestasi Siswa).
- **Hero Section**: Full-width dengan latar ungu lembut (`#F3EAF0`) / gradasi tipis ke `#FBF5F0` serta ringkasan status gelombang aktif & sisa kuota Kelas A/B
- **6 Module Cards**: Grid responsif `grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6` berlatar `#FFFFFF` dengan border `#E8DDE2`
- **Section Cek Status (`#cek-status`)**: Formulir 2 faktor (NIK Anak + 4 digit terakhir No. HP/WA) `action` POST `/cek-status` di dalam kontainer `max-w-3xl mx-auto` (satu-satunya cara menjangkau form karena tidak ada rute `GET /cek-status`), dengan tautan navigasi `#cek-status` di header/hero
- **Footer**: Latar `#593B59` atau `#4A2F4A` dengan teks putih/krem lembut, informasi alamat resmi, kontak WA/email, dan navigasi cepat

### Result Card (Kartu Hasil Cek Status `/cek-status`)
Character: Kartu hasil verifikasi 2 faktor (**NIK Anak + 4 digit terakhir No. HP/WA**) selebar `max-w-3xl mx-auto` sesuai UU PDP (tidak menampilkan NIK utuh, No. KK, alamat rumah, maupun data *soft-deleted*).
- Background: White (`#FFFFFF`), border `1px solid #E8DDE2`, border-radius `8px`, shadow `shadow-md`
- **Token Badge**: `bg-[#F3EAF0] text-brand-primary border border-[#C98F9B] font-mono font-semibold px-3 py-1.5 rounded-md` (menampilkan teks token `PPDB-YYYY-XXXXX` dan tombol unduh bukti token ringkas; **tanpa ikon atau pustaka QR code**)
- **Status Badge**: Menampilkan status pendaftaran, status berkas fisik (+ catatan berkas susulan), status bayar, dan sisa tagihan

### Status Badge
Character: Indikator visual semantik konsisten untuk `status_pendaftaran`.
- **Menunggu Verifikasi**: `bg-[#FDF4E3] text-[#7D5000]`
- **Terverifikasi**: `bg-[#EAF2FA] text-[#1E4B7A]`
- **Diterima**: `bg-[#EAF6EE] text-[#1F6A3F]`
- **Ditolak**: `bg-[#FEECEB] text-[#B42318]`

### Dashboard Card (Statistik Admin TU & Kepala Sekolah)
Character: Kartu statistik ringkas di kontainer `max-w-7xl mx-auto`.
- Background: White (`#FFFFFF`), `shadow-sm`, `border border-[#E8DDE2]`, `p-5`, `rounded-lg`
- Icon area: `w-10 h-10 rounded-lg bg-[#F3EAF0] text-brand-primary` (Deep Purple tint)
- Cakupan wajib pada dasbor:
  1. Sisa & terisi kuota **Kelompok A** dan **Kelompok B**
  2. Ringkasan jumlah pendaftar per status pendaftaran (`menunggu_verifikasi`, `terverifikasi`, `diterima`, `ditolak`)
  3. Rincian status berkas fisik (**`per_status_berkas`**: `belum_diserahkan`, `kurang_berkas`, `lengkap`)
  4. **Dua metrik keuangan terpisah**: **Total Diterima** (seluruh catatan pembayaran aktif) dan **Total Terverifikasi** (khusus pendaftar `terverifikasi`/`diterima`)

### Table Pendaftar + Filter
Character: Tabel operasional utama di dashboard Admin TU & Kepala Sekolah (`max-w-7xl mx-auto`).
- **Columns**: `Token`, `Nama Anak` (NIK sebagai sub-teks `font-mono` di bawah nama), `Kelas`, `Gelombang`, `Jalur`, `Berkas`, `Bayar` (badge dari accessor computed `status_bayar`, relasi `pembayaran` di-eager-load), `Status`, `Aksi`
- **Filter Bar**: Pencarian cepat (Token / Nama Anak / NIK), filter Gelombang, Kelas (A/B), Jalur (`online`/`offline`), Status Berkas, dan Status Pendaftaran
- **Pagination**: Standard Laravel pagination dengan ukuran tombol minimal `44px` di mobile, halaman aktif `bg-brand-primary text-white`
- **Akses Kepala Sekolah pada Tabel**: Kolom **`Aksi` tetap ditampilkan** khusus memuat tautan **"Lihat Detail"** agar Kepala Sekolah dapat membuka halaman rincian dan mengeksekusi aksi eksklusif pengesahan `diterima` + penetapan kelas; seluruh tombol tulis/verifikasi/tolak/hapus milik Admin TU disembunyikan

### Role Mode Indicator (Kepala Sekolah)
Character: Indikator peran pada navigasi khusus akun `kepsek`.
- Styling: `bg-[#F3EAF0] text-brand-primary border border-[#C98F9B] text-xs font-medium px-2.5 py-1 rounded-full`
- **Teks "Mode Baca"**: Ditampilkan pada halaman yang 100% read-only (6 ringkasan CMS dan daftar pembayaran)
- **Teks "Akses Pimpinan"**: Ditampilkan pada halaman daftar & rincian pendaftar agar selaras dengan kewenangan tunggal pengesahan `diterima` dan penetapan kelas

### Alert (Error & Status Messages)
Character: Kotak pesan full-width untuk galat form/server (kuota penuh, NIK ganda, usia < 48 bulan).
- Error: `bg-[#FEECEB] border border-[#F5C2C0] text-[#B42318] p-4 rounded-lg mb-5 text-sm`
- Inline Field Error: `mt-1 text-xs text-[#B42318]`

### Buttons
Character: Aksi utama menggunakan warna **Deep Purple** yang tegas dengan tinggi sentuh minimal `44px`.

**Primary Button**:
- Background: `bg-brand-primary` (`#593B59`), Hover: `hover:bg-brand-hover` (`#4A2F4A`)
- Text: White (`text-white`), Padding: `min-h-[44px] px-6 py-2`, Radius: `rounded-md`

**Secondary Button**:
- Background: `bg-[#F3EAF0] text-brand-primary border border-[#C98F9B]`, Hover: `hover:bg-[#E8DDE2]`
- Padding: `min-h-[44px] px-4 py-2`, Radius: `rounded-md`

## Touch Targets & Implementation Guardrails
- Minimal **44px × 44px** untuk seluruh tombol, tautan navigasi, kontrol form, select filter, dan paginasi pada layar mobile.
- **Dilarang mengubah** nama route, atribut `name` pada elemen input/select/form, logika controller/policy, batas rate limiter, maupun teks validasi/status yang diuji oleh **197 pengujian Pest**.