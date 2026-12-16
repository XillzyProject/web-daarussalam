# Implementation Plan: PPDB Admin Operations & Kepsek Reporting

**Branch**: `004-ppdb-admin-operations` | **Date**: 2026-12-16 | **Spec**: [spec.md](./spec.md)

**Input**: Feature specification from `specs/004-ppdb-admin-operations/spec.md`

## Summary

Halaman operasional PPDB untuk Admin TU (daftar/rincian/input luring/ubah data & pindah kelas pendaftar, verifikasi berkas, pencatatan & verifikasi `pembayaran_1`, tolak pendaftaran, hapus lunak) plus dasbor statistik dan laporan PDF/Excel untuk Admin TU dan Kepsek. Kepsek hanya-baca operasional dengan satu aksi tulis (setujui `diterima` + tetapkan kelas). Seluruh penguncian kuota memakai `QuotaService` yang sudah ada; ekspor memakai `PdfExportService`/`ExcelExportService`/`ExportController` yang sudah ada dan hanya ditambah parameter filter. Tidak ada tabel atau migrasi baru.

## Technical Context

**Language/Version**: PHP 8.2 (project constraint), Laravel 12

**Primary Dependencies**: `laravel/framework ^12.0`, `barryvdh/laravel-dompdf ^3.1`, `phpoffice/phpspreadsheet` (via ExcelExportService), Pest untuk test; Tailwind lewat CDN di layout admin

**Storage**: MySQL/InnoDB, tepat 12 tabel (Konstitusi II) — tidak ada tabel atau file migrasi baru pada fitur ini

**Testing**: Pest (`php vendor/bin/pest`), `RefreshDatabase`, database uji `raadarsh_ppdb_test` lewat TCP `127.0.0.1:3306`; test baru di `database/tests/Feature/Feature4/`

**Target Platform**: aplikasi web server-rendered (Blade), dev di XAMPP Windows, deploy Linux-capable

**Project Type**: single project Laravel (controller–service–Blade), tanpa frontend SPA terpisah

**Performance Goals**: dasbor statistik (6 kelompok angka) termuat <300 ms pada 1.000 baris `pendaftaran_siswa`; ekspor daftar/pembayaran <5 s untuk 1 tahun ajaran; tidak ada N+1 pada daftar dan rincian

**Constraints**: perubahan hanya di `app/`, `database/`, `routes/`, `resources/views/admin/` (Konstitusi I); rute publik dan `resources/views/public/` tidak disentuh (Konstitusi III); validasi wajib lewat FormRequest; logika bisnis di Service; otorisasi lewat Gate/Policy, bukan `if ($user->peran === ...)` di controller

**Scale/Scope**: 1 sekolah, kuota 25 Kelas A + 55 Kelas B, ±500 pendaftar/tahun, 3 gelombang, 2–5 akun staf; 1 halaman dasbor, 1 daftar, 1 rincian, 1 form tambah/ubah, 1 rekap pembayaran

## Constitution Check

*GATE: Must pass before Phase 0 research. Re-check after Phase 1 design.*

| Prinsip | Gerbang | Status | Bukti rencana |
|---|---|---|---|
| I. Workspace Boundary | Hanya `app/`, `database/`, `routes/`, `resources/views/admin/` | PASS | Controller/Service/Request/Gate di `app/`, test di `database/tests/Feature/Feature4/`, rute di `routes/web.php`, seluruh view baru di `resources/views/admin/pendaftaran/` + `resources/views/admin/exports/` |
| II. Database Schema Integrity | Tepat 12 tabel, tanpa migrasi baru | PASS | Tidak ada `Schema::create`/migrasi baru; status pembayaran & penolakan memakai kolom yang sudah ada (`status_pendaftaran`, `pembayaran_ppdb`) |
| III. Public Route Contract | 5 rute publik tidak berubah | PASS | Semua rute baru ber-prefix `admin/` dan `kepsek/`; rute publik dibiarkan apa adanya |
| IV. Registration Business Rules | Normalisasi WA, NIK 16 digit, usia ≥48 bulan, kursi terkunci, 3 tahap bayar, soft delete | PASS | FormRequest Admin mewarisi aturan `StorePendaftaranRequest`; `QuotaService::takeSeat/releaseSeat/syncSeats`; pembatasan tahap pembayaran terhadap `tahun_ajaran.total_biaya`; hapus lunak lewat `PendaftaranSiswa` (observer + hook `deleted`) |
| V. Security & PDP | CSRF, validasi server, RBAC ketat, rate limit publik, masking | PASS | Semua form `@csrf` + FormRequest; Gate `view-registrations`/`update-registrations`/`verify-registrations`/`manage-payments`/`delete-registrations` (admin) dan `approve-registrations` (kepsek); rute publik tetap `throttle:public` |
| VI. Test-First & Reporting | Test otomatis BB-01..BB-16 + PDF A4 + PDF/Excel | PASS | `Feature4/` memetakan BB-09..BB-12; PDF formulir A4 & ekspor daftar/pembayaran lewat service yang ada |

**Verdict**: PASS — tidak ada pelanggaran yang perlu justifikasi. Complexity Tracking tidak dipakai.

**Re-evaluasi setelah Phase 1 (design)**: PASS — `data-model.md` tidak menambah tabel (hanya satu kolom nullable di migrasi existing, D4), `contracts/http-routes.md` tidak menyentuh 5 rute publik, seluruh view baru berada di `resources/views/admin/`, dan tidak ada dependency baru (`dompdf`, `phpspreadsheet`, Pest sudah terpasang). Tidak ada kebutuhan amendemen konstitusi.

## Project Structure

### Documentation (this feature)

```text
specs/004-ppdb-admin-operations/
├── plan.md              # This file
├── research.md          # Phase 0 output
├── data-model.md        # Phase 1 output
├── quickstart.md        # Phase 1 output
├── contracts/
│   └── http-routes.md   # Phase 1 output
├── checklists/
│   └── requirements.md
├── spec.md
└── tasks.md             # Phase 2 output (/speckit-tasks)
```

### Source Code (repository root)

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/
│   │   │   ├── PendaftaranController.php     # index/show/create/store/edit/update/berkas/tolak/destroy
│   │   │   ├── PembayaranController.php      # catat pembayaran, verifikasi, rekap
│   │   │   ├── DashboardController.php       # diisi statistik (sudah ada, isi view kosong)
│   │   │   └── ExportController.php          # + parameter filter, + rekap pembayaran
│   │   └── Kepsek/
│   │       └── PendaftaranApprovalController.php  # setujui 'diterima' + tetapkan kelas
│   ├── Requests/Admin/
│   │   ├── StorePendaftaranAdminRequest.php  # identik aturan publik + tahun ajaran/gelombang/jalur
│   │   ├── UpdatePendaftaranRequest.php
│   │   ├── UpdateStatusBerkasRequest.php
│   │   ├── RejectPendaftaranRequest.php
│   │   ├── StorePembayaranRequest.php        # batas 3 tahap vs sisa tagihan
│   │   └── ApprovePendaftaranRequest.php
├── Models/                                    # tidak berubah kecuali scope filter bila perlu
├── Policies/
│   ├── AdminPolicy.php                        # + viewRegistrations, updateRegistrations, deleteRegistrations
│   └── KepsekPolicy.php                       # + viewRegistrations, approveRegistrations (ada), write = false
├── Providers/AppServiceProvider.php           # + Gate view-registrations/update-registrations/delete-registrations
└── Services/
    ├── PendaftaranService.php                 # buat luring, ubah + pindah kelas, tolak, hapus lunak, setujui
    ├── PembayaranService.php                  # catat + verifikasi pembayaran, sisa tagihan, rekap
    ├── PpdbStatisticsService.php              # agregat dasbor
    ├── QuotaService.php                       # DIPAKAI ULANG, tanpa perubahan
    ├── PdfExportService.php                   # + filter, + rekap pembayaran
    ├── ExcelExportService.php                 # + filter, + rekap pembayaran
    └── RegistrationNumberService.php          # DIPAKAI ULANG

database/tests/Feature/Feature4/
├── PendaftaranManagementTest.php   # BB-09
├── PembayaranVerificationTest.php  # BB-10
├── SoftDeleteSeatReleaseTest.php   # BB-11
└── ReportingDashboardAccessTest.php # BB-12

resources/views/admin/
├── pendaftaran/{index,show,create,edit,form}.blade.php
├── pembayaran/rekap.blade.php
├── exports/pembayaran-rekap.blade.php
├── admin/dashboard.blade.php        # + kartu statistik
└── kepsek/dashboard.blade.php       # + kartu statistik hanya-baca

routes/web.php                        # grup rute baru
```

**Structure Decision**: satu proyek Laravel yang sudah ada; fitur ini menambah controller/service/request/view di bawah direktori yang sama dengan Fitur 1–3. Tidak ada modul atau paket baru. Ekspor tetap di `App\Services\{Pdf,Excel}ExportService` + `Admin\ExportController` (dipakai ulang, ditambah filter) supaya tidak ada duplikasi logika cetak.

## Complexity Tracking

> Tidak ada pelanggaran konstitusi; tabel ini sengaja dibiarkan kosong.

| Violation | Why Needed | Simpler Alternative Rejected Because |
|-----------|------------|-------------------------------------|
| — | — | — |
