# Implementation Plan: Fitur 2 — School Content Management & Quota Control

**Branch**: `002-school-content-management` | **Date**: 2026-12-15 | **Spec**: [spec.md](./spec.md)

## Summary

Bangun pengelolaan konten sekolah (6 tabel CMS) dan pengaturan tahun ajaran/gelombang/kuota oleh Operator TU, dengan batas direktori `app/`, `database/`, `routes/`, `resources/views/admin/`. Tambah migrasi terpisah dua kolom boolean pada `tahun_ajaran`. Layanan terpusat `QuotaService` menangani perhitungan siswa aktif, sisa kursi, sinkronisasi status kelas, dan validasi batas bawah kuota. Pengujian otomatis BB-02/BB-03/BB-04.

## Technical Context

**Language/Version**: PHP 8.2
**Primary Dependencies**: Laravel 12, Eloquent, FormRequest, Policies, Storage (disk public), PHPUnit 11/Pest
**Storage**: MySQL 8 InnoDB, 12 tabel (tanpa tabel baru)
**Testing**: PHPUnit 11 + Pest, jalur `tests/Feature/Feature2`
**Target Platform**: Web server (Laravel)
**Constraints**: Batas direktori; tidak ubah `resources/views/public/`; tidak tambah dependensi
**Scale/Scope**: 6 CMS, tahun ajaran + 3 gelombang, QuotaService

## Constitution Check

- I. Boundary: semua perubahan di app/, database/, routes/, resources/views/admin/. OK
- II. Schema: tetap 12 tabel; migrasi baru hanya alter `tahun_ajaran`. OK
- III. Public routes: tidak diubah. OK
- IV. Registration rules: row locking, soft delete. OK
- V. Security: role admin/kepsek, CSRF. OK
- VI. Test-first: BB-02/03/04. OK

## Project Structure

```
app/
├── Http/Controllers/Admin/   (ProfilSekolah, KurikulumMateri, Fasilitas, Guru, BeritaAgenda, PrestasiSiswa, TahunAjaran, Gelombang, Quota)
├── Http/Requests/            (FormRequests per entitas)
├── Models/                   (Eloquent models)
├── Policies/                 (AdminOnlyPolicy / KepsekPolicy)
└── Services/QuotaService.php
database/
├── migrations/               (migrasi alter tahun_ajaran)
├── seeders/                  (GelombangPpdbSeeder)
└── tests/Feature/Feature2/   (BB-02/03/04)
routes/web.php
resources/views/admin/
```

## Phase 0 Research

Lihat research.md (keputusan teknis). Prasyarat pemulihan: hapus metadata sessions/password_reset_tokens dari migrasi users? Target 12 tabel: users, profil_sekolah, kurikulum_materi, fasilitas, guru, berita_agenda, prestasi_siswa, tahun_ajaran, gelombang_ppdb, pendaftaran_siswa, orang_tua_siswa, pembayaran_ppdb.

## Phase 1 Design

### Data Model

- `tahun_ajaran`: tambah `kelas_a_buka` bool default true, `kelas_b_buka` bool default true via migrasi terpisah.
- Gelombang: 3 per tahun ajaran, nomor 1/2/3, status_buka default false, rentang tanggal bawaan.
- CMS: foto_path nullable, slug unik berita.

### QuotaService API

- `countActiveStudents(tahunAjaranId, class): int`
- `syncClassStatus(tahunAjaran): void`
- `adjustQuota(tahunAjaranId, class, newQuota): void` (lockForUpdate, validasi newQuota >= active, update kuota + status)
- Exception: `QuotaBelowActiveException` message "Kuota baru tidak boleh lebih kecil dari jumlah siswa aktif (N)"

### Upload handling

- Validasi mimes:jpg,jpeg,png,webp, max 2048 (KB).
- Simpan di disk public, nama unik.
- Hapus berkas lama setelah commit transaksi (atau kompensasi on failure).

### Wave validation

- Overlap inklusif antar gelombang tahun ajaran sama ditolak.
- Pesan jelas: "Gelombang X berakhir pada ... Mulai Gelombang Y paling cepat ..."

### Academic year deletion

- Tolak jika is_active atau ada pendaftaran_siswa (termasuk soft-deleted). Pesan jelas.

### Auto waves on create

- 3 gelombang tertutup dengan tanggal bawaan: Y-1 Oct 1–Dec 31, Y Jan 1–Mar 31, Y Apr 1–Jul 31.

## Contracts

Routes admin (role:admin) untuk CRUD CMS, tahun-ajaran, gelombang, quota. Kepsek read-only summary.

## Test Plan (BB-02/03/04)

- BB-02: profil tunggal, CRUD 5 konten, kepsek 403.
- BB-03: tahun ajaran + gelombang, aktivasi tunggal, overlap validation, status buka manual + tanggal.
- BB-04: QuotaService validation & status sync.

## Complexity Tracking

Tidak ada pelanggaran konstitusi. QuotaService terpusat untuk reuse Fitur 3/4.
