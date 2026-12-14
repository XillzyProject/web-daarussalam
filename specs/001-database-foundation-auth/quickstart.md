# Quickstart: Database Foundation & Authentication

**Feature**: 001-database-foundation-auth
**Date**: 2026-12-14

---

## Prerequisites

- **PHP**: 8.2+
- **Composer**: 2.x
- **MySQL**: 8.0+ (InnoDB)
- **Laravel**: 12.x
- **Node.js**: 18+ (for Vite, optional)
- **Git**: 2.x

---

## Environment Setup

### 1. Clone & Install

```bash
git clone <repository-url>
cd web-daarussalam
composer install
npm install && npm run build  # optional, for frontend assets
```

### 2. Configure Environment

Copy `.env.example` to `.env` and configure database:

```env
APP_NAME="RA Daarussalam PPDB"
APP_ENV=local
APP_KEY=base64:...
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=raadarsh_ppdb
DB_USERNAME=root
DB_PASSWORD=your_password
```

Create database:
```bash
mysql -u root -p -e "CREATE DATABASE raadarsh_ppdb CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### 3. Generate App Key

```bash
php artisan key:generate
```

---

## Validation Steps

### Step 1: Run Migrations & Seeders

```bash
php artisan migrate:fresh --seed
```

**Expected Outcome**:
- All 12 tables created successfully
- Seed data inserted:
  - `profil_sekolah`: 1 record (RA Daarussalam)
  - `guru`: 3 records (Ketua Yayasan, Kepala Sekolah, Operator TU)
  - `kurikulum_materi`: 4 records (Drumband, Mewarnai, Tahfidz, Menari)
  - `tahun_ajaran`: 1 record (2027/2028, active)
  - `gelombang_ppdb`: 3 records (Waves 1-3)
  - `users`: 0 records (deferred - awaiting school credentials)
  - `berita_agenda` (agenda): 0 records (deferred)

**Success Criteria**: Command exits with code 0, no errors in output.

---

### Step 2: Verify Database Schema

```bash
# Check tables exist
php artisan tinker --execute="echo collect(DB::select('SHOW TABLES'))->pluck('Tables_in_raadarsh_ppdb')->implode(', ');"

# Check composite indexes
php artisan tinker --execute="
\$indexes = DB::select('SHOW INDEX FROM pendaftaran_siswa WHERE Key_name LIKE \"%unique%\"');
foreach (\$indexes as \$i) { echo \$i->Key_name . ': ' . \$i->Column_name . PHP_EOL; }
"

php artisan tinker --execute="
\$indexes = DB::select('SHOW INDEX FROM pembayaran_ppdb WHERE Key_name LIKE \"%unique%\"');
foreach (\$indexes as \$i) { echo \$i->Key_name . ': ' . \$i->Column_name . PHP_EOL; }
"
```

**Expected Output**:
- 12 tables listed
- Composite unique index on `pendaftaran_siswa` (nik_anak, tahun_ajaran_id, is_active)
- Composite unique index on `pembayaran_ppdb` (pendaftaran_id, kategori_pembayaran)
- Unique FK on `orang_tua_siswa` (pendaftaran_id)

---

### Step 3: Run BB-01 Tests

```bash
# Run all tests
php artisan test

# Run only BB-01 group
php artisan test --filter=BB01
```

**Expected Outcome**:
- All tests pass (exit code 0)
- Minimum 4 assertions:
  1. Admin login success → redirect to admin dashboard
  2. Kepsek login success → redirect to kepsek dashboard
  3. Admin accessing kepsek route → 403
  4. Kepsek accessing admin route → 403

**Test File Location**: `tests/Feature/Auth/` (LoginTest.php, RoleMiddlewareTest.php, GuestTest.php, LogoutTest.php)

---

### Step 4: Manual Verification (Browser)

Start development server:
```bash
php artisan serve
```

Open `http://localhost:8000/login`

#### Test 4.1: Admin Login
1. Enter Operator TU email & password (when provided by school)
2. Click "Masuk"
3. **Expected**: Redirect to `/admin/dashboard`, shows "Dashboard Operator TU"

#### Test 4.2: Kepsek Login
1. Logout (click "Keluar")
2. Enter Kepala Sekolah email & password
3. Click "Masuk"
4. **Expected**: Redirect to `/kepsek/dashboard`, shows "Dashboard Kepala Sekolah"

#### Test 4.3: Role Forbidden (Admin → Kepsek)
1. Login as Operator TU (admin)
2. Navigate to `http://localhost:8000/kepsek/dashboard`
3. **Expected**: HTTP 403 "Akses ditolak: peran tidak sesuai"

#### Test 4.4: Role Forbidden (Kepsek → Admin)
1. Login as Kepala Sekolah (kepsek)
2. Navigate to `http://localhost:8000/admin/dashboard`
3. **Expected**: HTTP 403 "Akses ditolak: peran tidak sesuai"

#### Test 4.4: Unauthenticated Access
1. Logout
2. Navigate to `http://localhost:8000/admin/dashboard`
3. **Expected**: Redirect to `/login`

---

## Troubleshooting

### Migration Fails: "Foreign key constraint incorrect"
- Ensure MySQL 8.0+ with InnoDB
- Check referenced tables exist before referencing tables
- Run `php artisan migrate:fresh` (drops all tables first)

### Seeder Fails: "Duplicate entry"
- Use `updateOrCreate` in seeders
- Run `php artisan migrate:fresh --seed` (not just `--seed`)

### Tests Fail: "403 not received"
- Verify `RoleMiddleware` registered in `bootstrap/app.php`
- Check route groups have `middleware('role:admin')` / `middleware('role:kepsek')`
- Ensure test uses `actingAs($user)` with correct role

### Login Redirects to `/login` (not dashboard)
- Verify `LoginController` checks `Auth::user()->peran`
- Check route names: `admin.dashboard`, `kepsek.dashboard`

### Rate Limited on Login
- Wait 1 minute or clear rate limiter: `php artisan cache:clear`

---

## Expected File Structure After Implementation

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/
│   │   │   ├── LoginController.php
│   │   │   └── LogoutController.php
│   │   ├── Admin/
│   │   │   └── DashboardController.php
│   │   └── Kepsek/
│   │       └── DashboardController.php
│   ├── Middleware/
│   │   └── RoleMiddleware.php
│   └── Requests/
│       └── Auth/
│           └── LoginRequest.php
├── Models/
│   ├── User.php
│   ├── ProfilSekolah.php
│   ├── KurikulumMateri.php
│   ├── Fasilitas.php
│   ├── Guru.php
│   ├── BeritaAgenda.php
│   ├── PrestasiSiswa.php
│   ├── TahunAjaran.php
│   ├── GelombangPpdb.php
│   ├── PendaftaranSiswa.php
│   ├── OrangTuaSiswa.php
│   └── PembayaranPpdb.php

database/
├── migrations/
│   └── (12 migration files)
└── seeders/
    ├── DatabaseSeeder.php
    ├── ProfilSekolahSeeder.php
    ├── GuruSeeder.php
    ├── KurikulumMateriSeeder.php
    ├── BeritaAgendaSeeder.php
    ├── TahunAjaranSeeder.php
    ├── GelombangPpdbSeeder.php
    └── UserSeeder.php

routes/
├── web.php
└── auth.php

resources/views/admin/
├── layouts/app.blade.php
├── auth/login.blade.php
├── admin/dashboard.blade.php
└── kepsek/dashboard.blade.php

tests/
└── Feature/
    └── BB01Test.php
```

---

## Success Checklist

- [ ] `php artisan migrate:fresh --seed` exits cleanly (0)
- [ ] 12 tables exist with correct columns, FKs, indexes
- [ ] Seed data matches specification (immediate data present)
- [ ] `php artisan test --filter=BB01` passes 100%
- [ ] Admin login → admin dashboard
- [ ] Kepsek login → kepsek dashboard
- [ ] Admin → kepsek route = 403
- [ ] Kepsek → admin route = 403
- [ ] Unauthenticated → redirect to login
- [ ] Logout → session destroyed, redirect to login
- [ ] No modifications to `resources/views/public/`
- [ ] All code in `app/`, `database/`, `routes/`, `resources/views/admin/`