# Implementation Plan: Fitur 3 — Public Registration Services

**Branch**: `003-public-registration-services` | **Date**: 2026-12-15 | **Spec**: [spec.md](./spec.md)

## Summary

Bangun 5 rute publik untuk pendaftaran daring 4 tahap tanpa akun, validasi ketat (pembersihan telepon, NIK 16 digit, usia minimal 4 tahun, NIK ganda lintas gelombang, cek kelas), pengecekan status dengan penyamaran data (UU 27/2022), dan rate limiting 30 req/menit/IP. Perubahan di `app/`, `database/`, `routes/`, `resources/views/public/`, dan tes. Tidak ubah view publik yang sudah ada.

## Technical Context

**Language/Version**: PHP 8.2
**Primary Dependencies**: Laravel 12, Eloquent, FormRequest, Policies, Storage (disk public), PHPUnit 11/Pest, Throttle middleware
**Storage**: MySQL 8 InnoDB, 12 tabel (tanpa tabel baru; memanfaatkan `pendaftaran_siswa`, `orang_tua_siswa`, `tahun_ajaran`, `gelombang_ppdb`)
**Testing**: PHPUnit 11 + Pest, jalur `database/tests/Feature/Feature3/`
**Target Platform**: Web server (Laravel)
**Constraints**: Batas direktori; tidak ubah `resources/views/public/` yang ada; rate limit 30/menit; format nomor pendaftaran `PPDB-YYYY-XXXXX`
**Scale/Scope**: 5 rute publik, 4 tahap pendaftaran, 2 controller publik, service masking/nomor, observer is_active

## Constitution Check

- I. Boundary: semua perubahan di app/, database/, routes/, resources/views/public/. OK
- II. Schema: tetap 12 tabel; tidak ada migrasi baru. OK
- III. Public routes: 5 rute kontrak tetap. OK
- IV. Registration rules: phone normalization, NIK 16 digit, age 48 months, unique index, soft delete re-reg, class availability. OK
- V. Security: CSRF, rate limit 30/menit, masking, uniform error. OK
- VI. Test-first: BB-05/06/07/08/13. OK

## Project Structure

```
app/
├── Http/Controllers/Public/   (PublicHomeController, PublicRegistrationController, PublicStatusController)
├── Http/Requests/Public/      (StorePendaftaranRequest)
├── Models/                    (existing PendaftaranSiswa, OrangTuaSiswa, TahunAjaran, GelombangPpdb)
├── Observers/                 (PendaftaranSiswaObserver for is_active=NULL on delete)
├── Services/
│   ├── RegistrationNumberService.php  (generate PPDB-YYYY-XXXXX)
│   └── MaskingService.php             (mask NIK, phone, address)
├── Providers/                 (EventServiceProvider for observer registration)
database/
├── migrations/                (no new migrations; ensure observer logic in model)
├── seeders/                   (no new seeders)
└── tests/Feature/Feature3/    (BB-05, BB-06, BB-07, BB-08, BB-13)
routes/web.php
resources/views/public/        (fallback: home.blade.php, daftar.blade.php, cek-status.blade.php, token.blade.php)
```

## Phase 0 Research

Lihat research.md (keputusan teknis). Prasyarat: Feature 1 (12 tabel, auth) dan Feature 2 (tahun ajaran, gelombang, QuotaService, kelas_a_buka/kelas_b_buka) sudah lengkap.

## Phase 1 Design

### Data Model (Existing Tables)

- `pendaftaran_siswa`: `no_pendaftaran` (unique, format PPDB-YYYY-XXXXX), `tahun_ajaran_id`, `gelombang_id`, `kelompok_belajar`, `nama_lengkap`, `nama_panggilan`, `nik_anak`, `no_akta_lahir`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `anak_ke`, `jumlah_saudara`, `alamat_lengkap`, `ukuran_seragam`, `jalur_daftar` (online), `status_pendaftaran` (menunggu_verifikasi), `status_berkas` (belum_dicek), `is_active` (1), `deleted_at`, `verified_by`, `approved_by`
- `orang_tua_siswa`: `pendaftaran_id` (unique FK), `no_kk`, `nama_ayah`, `nik_ayah`, `pekerjaan_ayah`, `penghasilan_ayah`, `nama_ibu`, `nik_ibu`, `pekerjaan_ibu`, `penghasilan_ibu`, `no_hp_wa`, `alamat_ortu`
- `tahun_ajaran`: `kelas_a_buka`, `kelas_b_buka` (bool default true), `is_active`
- `gelombang_ppdb`: `tahun_ajaran_id`, `nomor_gelombang` (1/2/3), `status_buka`, `tanggal_mulai`, `tanggal_selesai`

### RegistrationNumberService API

- `generate(int $tahunAjaranId): string` — returns `PPDB-YYYY-XXXXX` where YYYY from tahun_ajaran, XXXXX = 5-digit sequence (max existing + 1)

### MaskingService API

- `maskNik(string $nik): string` — keep first 4, last 4, mask middle 8 (e.g., `3201XXXXXX0123`)
- `maskPhone(string $phone): string` — keep first 4, last 4, mask middle (e.g., `0812XXXX7890`)
- `maskAddress(string $address): string` — truncate to kelurahan/kecamatan level (first comma or "Kec."/ "Kel.")

### PendaftaranSiswaObserver

- `deleted(PendaftaranSiswa $model): void` — set `$model->is_active = null; $model->saveQuietly();` (allows re-registration via unique index)

### StorePendaftaranRequest Validation (FR-010, FR-017–019)

- `prepareForValidation()`: normalize `no_hp_wa` (remove `'`, spaces, hyphens, convert `+62`/`62` to `08`)
- Rules:
  - `kelompok_belajar`: required, in:A,B
  - `nama_lengkap`, `nama_panggilan`: required, string, max:255
  - `nik_anak`, `no_kk`, `nik_ayah`, `nik_ibu`: required, digits:16
  - `no_akta_lahir`: required, string, max:50
  - `tempat_lahir`: required, string, max:100
  - `tanggal_lahir`: required, date, before:reference_date (July 1 - 48 months)
  - `jenis_kelamin`: required, in:L,P
  - `anak_ke`: required, integer, min:1
  - `jumlah_saudara`: required, integer, min:0 (only child allowed), max:20
  - `alamat_lengkap`: required, string
  - `ukuran_seragam`: required, in:S,M,L,XL,XXL
  - `no_hp_wa`: required, string, starts_with:08, min:10, max:13
  - `pekerjaan_ayah`, `pekerjaan_ibu`: required, string, max:100
  - `pekerjaan_ayah`, `pekerjaan_ibu`: required, string, max:100
  - `penghasilan_ayah`, `penghasilan_ibu`: required, in:<1jt,1-2jt,2-3jt,3-5jt,>5jt
  - `persetujuan_data`: required, accepted (FR-018; no column/table, audit log entry only)
  - `jumlah_saudara`: max:20
  - Custom: NIK anak not active in same tahun_ajaran, except soft-deleted (`deleted_at` set, `is_active` NULL) — FR-017
  - Custom: selected class (`kelas_a_buka`/`kelas_b_buka`) has `true`

### PublicHomeController Data

- `profil_sekolah`: first()
- `kurikulum_materi`: where `is_active=1`
- `fasilitas`: all
- `guru`: order by `urutan`
- `berita_agenda`: where `is_published=1` and `jenis=berita`
- `prestasi_siswa`: latest 10
- `tahun_ajaran`: where `is_active=1` first()
- `gelombang`: where `status_buka=1` and date range includes today
- `remaining_seats`: QuotaService->remainingSeats for A and B

### Rate Limiting

- Satu named limiter bersama (`public`) dengan anggaran 30 permintaan/menit per IP, dipasang pada ketiga rute publik yang dibatasi: `POST /daftar`, `POST /cek-status`, `GET /cek-status/token/{no}`
- Rute token ikut dibatasi karena `no_pendaftaran` berurutan dan mudah ditebak (pencegahan enumerasi)
- Respons 429: "Terlalu banyak permintaan. Silakan coba lagi nanti."

### Status Check & Privacy Rules

- Cari pendaftaran dengan `deleted_at IS NULL` saja: data yang dihapus lunak selalu dijawab "Data tidak ditemukan" (jalur NIK+telepon maupun token)
- Masking wajib di kedua jalur: NIK `3201XXXXXX0123`, telepon `0812XXXX7890`, alamat sampai kelurahan/kecamatan
- Persetujuan data tahap 3: validasi `accepted` wajib, dicatat ke audit log aplikasi (tanpa tabel/kolom baru)

## Contracts

Routes (Constitution III - immutable signatures):
- `GET /` → `PublicHomeController@index` (name: `public.home`)
- `GET /daftar` → `PublicRegistrationController@create` (name: `public.daftar.index`)
- `POST /daftar` → `PublicRegistrationController@store` (name: `public.daftar.store`)
- `POST /cek-status` → `PublicStatusController@check` (name: `public.cek-status.store`)
- `GET /cek-status/token/{no}` → `PublicStatusController@token` (name: `public.cek-status.token`)

## Test Plan (BB-05/06/07/08/13)

- BB-05: Successful registration → unique no_pendaftaran, phone normalized
- BB-06: Age validation (reject <48 months, accept 7yo, free class choice)
- BB-07: 16-digit NIK/KK, active duplicate rejection, soft-delete re-reg allowed
- BB-08: Status check with NIK+phone → masked data; invalid → uniform error; soft-deleted → uniform error; token route masked + throttled
- BB-13: Shared rate limit 30/min/IP across `/daftar`, `/cek-status`, and `/cek-status/token/{no}` → 429 on 31st request

## Complexity Tracking

Tidak ada pelanggaran konstitusi. Service classes terpisah untuk reuse. Observer untuk is_active.