# Quickstart: Fitur 3 — Public Registration Services

**Branch**: `003-public-registration-services` | **Date**: 2026-12-15

---

## Prerequisites

- Feature 1 (12 tables, auth, RBAC) and Feature 2 (CMS, academic years, waves, QuotaService) complete
- PHP 8.2, Laravel 12, MySQL 8.0+ InnoDB
- Test database on `127.0.0.1:33852` (Windows named pipe)
- Packages: `barryvdh/laravel-dompdf` v3.1.2, `phpoffice/phpspreadsheet` v5.13.0

---

## Environment Setup

```bash
# Clone and enter project
cd web-daarussalam

# Install dependencies
composer install

# Configure test database (MySQL 8.0 on port 33852)
# Edit .env.testing or phpunit.xml with:
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=33852
# DB_DATABASE=web_daarussalam_test
# DB_USERNAME=root
# DB_PASSWORD=

# Run migrations
php artisan migrate --env=testing

# Seed test data (if seeders exist)
php artisan db:seed --env=testing
```

---

## Run Tests

```bash
# Run all Feature 3 tests (Pest)
./vendor/bin/pest database/tests/Feature/Feature3/

# Run specific test file
./vendor/bin/pest database/tests/Feature/Feature3/PublicHomeTest.php
./vendor/bin/pest database/tests/Feature/Feature3/PublicRegistrationEligibilityTest.php
./vendor/bin/pest database/tests/Feature/Feature3/PublicRegistrationSubmitTest.php
./vendor/bin/pest database/tests/Feature/Feature3/PublicStatusCheckTest.php
./vendor/bin/pest database/tests/Feature/Feature3/PublicRateLimitTest.php

# Run with coverage
./vendor/bin/pest database/tests/Feature/Feature3/ --coverage
```

---

## Verify Public Routes (Manual)

```bash
# Start local server
php artisan serve

# Test routes (curl or browser)
GET  http://localhost:8000/                     # Public home
GET  http://localhost:8000/daftar               # Registration form (if eligible)
POST http://localhost:8000/daftar               # Submit registration
POST http://localhost:8000/cek-status           # Check status (NIK + last 4 phone)
GET  http://localhost:8000/cek-status/token/{no} # Detail view by registration number
```

---

## Expected Test Scenarios (BB-05 to BB-13)

| Scenario | Test File | Key Assertions |
|----------|-----------|----------------|
| BB-05 | `PublicRegistrationSubmitTest` | Unique `no_pendaftaran` format `PPDB-YYYY-XXXXX`, phone normalized to `08xxxxxxxxxx` |
| BB-06 | `PublicRegistrationSubmitTest` | Reject age <48 months (July 1 ref), accept ≥48 months, free class choice |
| BB-07 | `PublicRegistrationSubmitTest` | 16-digit NIK/KK, reject active duplicate same year, allow re-reg after soft delete |
| BB-08 | `PublicStatusCheckTest` | Valid NIK+phone → masked data; invalid → uniform "Data tidak ditemukan"; token route masked + throttled; soft-deleted → uniform error |
| BB-13 | `PublicRateLimitTest` | Shared limit 30 req/min/IP across 3 routes → 31st returns 429 "Terlalu banyak permintaan. Silakan coba lagi nanti." |

---

## Data Masking Rules (UU 27/2022)

| Field | Masking |
|-------|---------|
| NIK | Keep first 4 + last 4, mask middle 8: `3201XXXXXX0123` |
| Phone | Keep first 4 + last 4, mask middle: `0812XXXX7890` |
| Address | Truncate to kelurahan/kecamatan (first comma or "Kec."/"Kel.") |

---

## Registration Number Format

`PPDB-YYYY-XXXXX`
- `YYYY` = year from active `tahun_ajaran` (e.g., 2027 for 2027/2028)
- `XXXXX` = 5-digit sequence per academic year (auto-increment, max existing + 1)

---

## Validation Rules Summary (StorePendaftaranRequest)

| Field | Rules |
|-------|-------|
| `kelompok_belajar` | required, in:A,B |
| `nik_anak`, `no_kk`, `nik_ayah`, `nik_ibu` | required, digits:16 |
| `tanggal_lahir` | required, date, before:July 1 - 48 months |
| `jenis_kelamin` | required, in:L,P |
| `ukuran_seragam` | required, in:S,M,L,XL,XXL |
| `no_hp_wa` | required, starts_with:08, min:10, max:13 |
| `penghasilan_ayah`, `penghasilan_ibu` | required, in:<1jt,1-2jt,2-3jt,3-5jt,>5jt |
| `jumlah_saudara` | required, integer, min:0 (anak tunggal sah), max:20 |
| `persetujuan_data` | required, accepted (dicatat ke audit log, tanpa kolom baru) |
| Custom | NIK anak not active in same tahun_ajaran (soft-delete allowed) |
| Custom | Selected class (`kelas_a_buka`/`kelas_b_buka`) must be true |

---

## Rate Limiting

- Named limiter `public`: satu anggaran gabungan 30 permintaan/menit per IP untuk ketiga rute `POST /daftar`, `POST /cek-status`, dan `GET /cek-status/token/{no}` (definisi di `AppServiceProvider`)
- Rute token ikut dibatasi untuk mencegah enumerasi `no_pendaftaran` berurutan
- 429 Response: `"Terlalu banyak permintaan. Silakan coba lagi nanti."` + header `Retry-After` otomatis
- Uji BB-13: 31 permintaan gabungan dalam 60 detik dari satu IP → permintaan ke-31 mendapat 429

---

## Directory Boundary (Constitution I)

**Allowed changes:**
- `app/Http/Controllers/Public/`
- `app/Http/Requests/Public/`
- `app/Services/` (RegistrationNumberService, MaskingService)
- `app/Observers/` (PendaftaranSiswaObserver)
- `app/Providers/` (EventServiceProvider)
- `database/tests/Feature/Feature3/`
- `routes/web.php` (5 public routes only)
- `resources/views/public/` (fallback only if missing)

**Forbidden:**
- Any file outside above directories
- Modifying existing `resources/views/public/` views
- Creating new database migrations/tables (must stay at 12 application tables)

---

## Key Services

### RegistrationNumberService
```php
$service = app(\App\Services\RegistrationNumberService::class);
$no = $service->generate($tahunAjaranId); // returns "PPDB-2027-00001"
```

### MaskingService
```php
$service = app(\App\Services\MaskingService::class);
$service->maskNik('3201234567890123');    // "3201XXXXXX0123"
$service->maskPhone('081234567890');       // "0812XXXX7890"
$service->maskAddress('Jl. Merdeka No. 1, Kel. Sukamaju, Kec. Cimahi'); // "Kel. Sukamaju, Kec. Cimahi"
```

### PendaftaranSiswaObserver
```php
// Registered in EventServiceProvider
// On soft delete: sets is_active = NULL to allow re-registration
```

---

## Troubleshooting

| Issue | Solution |
|-------|----------|
| Test database connection refused | Verify MySQL on port 33852 is running (Windows named pipe) |
| 12-table constraint violation | Check `SchemaTest` — no new migrations allowed |
| Rate limit not triggering | Ensure `throttle:public` applied to all three routes; check `RateLimiter::for('public', ...)` in `AppServiceProvider` |
| Masking not working | Verify `MaskingService` injected and used in `PublicStatusController` |
| NIK duplicate not caught | Check composite unique index on `pendaftaran_siswa` (`nik_anak`, `tahun_ajaran_id`, `is_active`) |
| Views not loading | Fallback views in `resources/views/public/` only used if original missing |

---

## Quick Validation Checklist

- [ ] `GET /` returns all 9 data groups (profil, kurikulum, fasilitas, guru, berita, prestasi, tahun_ajaran, gelombang, quota)
- [ ] `GET /daftar` redirects with correct message when ineligible
- [ ] `POST /daftar` creates registration with `no_pendaftaran`, `status_pendaftaran=menunggu_verifikasi`, `status_berkas=belum_dicek`, `is_active=1`
- [ ] Phone normalization: `'0812 3456 7890` → `081234567890`
- [ ] Age validation: birth date 2020-08-15 rejected for 2024/2025 (July 1, 2024 ref)
- [ ] NIK 16 digits enforced; active duplicate rejected; soft-delete allows re-reg
- [ ] Rate limit: 31st request in 60s → 429
- [ ] Status check: valid → masked data; invalid → "Data tidak ditemukan"
- [ ] No changes to existing `resources/views/public/` (if present)
- [ ] All code in allowed directories only