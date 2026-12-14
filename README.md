# RA Daarussalam PPDB - Sistem Pendaftaran Peserta Didik Baru

<p align="center">
<a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a>
</p>

## Tentang Proyek Ini

Sistem **PPDB (Pendaftaran Peserta Didik Baru)** untuk **RA Daarussalam** - Raudhatul Athfal (Taman Kanak-Kanak Islam) di Bojonggede, Kabupaten Bogor, Jawa Barat.

Dibangun dengan:
- **PHP 8.2**
- **Laravel 12**
- **MySQL 8.0+ (InnoDB)**
- **Pest PHP** untuk testing

---

## Fitur Utama

### 1. Fondasi Basis Data (12 Tabel 3NF)
- `users` - Admin (Operator TU & Kepala Sekolah)
- `profil_sekolah` - Profil sekolah tunggal
- `kurikulum_materi` - Kurikulum, program harian, ekstrakurikuler
- `fasilitas` - Fasilitas sekolah
- `guru` - Data pendidik dan staf
- `berita_agenda` - Berita dan agenda kegiatan
- `prestasi_siswa` - Prestasi siswa
- `tahun_ajaran` - Tahun ajaran dengan kuota & biaya
- `gelombang_ppdb` - Gelombang pendaftaran per tahun ajaran
- `pendaftaran_siswa` - Pendaftaran siswa (soft deletes)
- `orang_tua_siswa` - Data orang tua (1:1 dengan pendaftaran)
- `pembayaran_ppdb` - Pembayaran PPDB (max 3 per pendaftaran)

### 2. Autentikasi & RBAC
- Login/Logout dengan session-based auth
- RoleMiddleware: `admin` (Operator TU) vs `kepsek` (Kepala Sekolah)
- Dashboard terpisah per peran
- Rate limiting pada route auth

### 3. Data Seed Resmi
- Profil RA Daarussalam (NSM: 101232010146, NPSN: 69733124, Akreditasi B)
- 3 Staf inti: Ketua Yayasan, Kepala Sekolah, Operator TU
- 4 Ekstrakurikuler: Drumband, Mewarnai, Tahfidz, Menari
- Tahun Ajaran 2027/2028 aktif (Kelas A: 25, Kelas B: 55, Biaya: Rp1.300.000)
- 3 Gelombang: Okt-Des, Jan-Mar, Apr-Jul

---

## Quickstart

### Prasyarat
- PHP 8.2+
- Composer 2.x
- MySQL 8.0+ (InnoDB)
- Laravel 12.x
- Node.js 18+ (untuk Vite, opsional)
- Git 2.x

### Instalasi

```bash
# 1. Clone & install dependencies
git clone <repository-url>
cd web-daarussalam
composer install
npm install && npm run build  # opsional, untuk frontend assets

# 2. Konfigurasi environment
cp .env.example .env
# Edit .env dengan konfigurasi database Anda

# 3. Buat database
mysql -u root -p -e "CREATE DATABASE raadarsh_ppdb CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 4. Generate app key
php artisan key:generate

# 5. Jalankan migrasi & seeder
php artisan migrate:fresh --seed
```

### Verifikasi Instalasi

```bash
# Cek 12 tabel terbuat
php artisan tinker --execute="echo collect(DB::select('SHOW TABLES'))->pluck('Tables_in_raadarsh_ppdb')->implode(', ');"

# Cek composite indexes
php artisan tinker --execute="
\$indexes = DB::select('SHOW INDEX FROM pendaftaran_siswa WHERE Key_name LIKE \"%unique%\"');
foreach (\$indexes as \$i) { echo \$i->Key_name . ': ' . \$i->Column_name . PHP_EOL; }
"

php artisan tinker --execute="
\$indexes = DB::select('SHOW INDEX FROM pembayaran_ppdb WHERE Key_name LIKE \"%unique%\"');
foreach (\$indexes as \$i) { echo \$i->Key_name . ': ' . \$i->Column_name . PHP_EOL; }
"

# Jalankan test suite
php artisan test

# Jalankan test BB-01 spesifik
php artisan test --filter=Auth
```

### Manual Verification (Browser)

```bash
php artisan serve
```

Buka `http://localhost:8000/login`

**Test 1: Admin Login (Operator TU)**
1. Masukkan email & password Operator TU
2. Klik "Masuk"
3. **Expected**: Redirect ke `/admin/dashboard`, menampilkan "Dashboard Operator TU"

**Test 2: Kepsek Login (Kepala Sekolah)**
1. Logout (klik "Keluar")
2. Masukkan email & password Kepala Sekolah
3. Klik "Masuk"
4. **Expected**: Redirect ke `/kepsek/dashboard`, menampilkan "Dashboard Kepala Sekolah"

**Test 3: Akses Terlarang (Admin → Kepsek)**
1. Login sebagai Operator TU
2. Akses `http://localhost:8000/kepsek/dashboard`
3. **Expected**: HTTP 403 "Akses ditolak"

**Test 4: Akses Terlarang (Kepsek → Admin)**
1. Login sebagai Kepala Sekolah
2. Akses `http://localhost:8000/admin/dashboard`
3. **Expected**: HTTP 403 "Akses ditolak"

**Test 5: Tanpa Autentikasi**
1. Logout
2. Akses `http://localhost:8000/admin/dashboard`
3. **Expected**: Redirect ke `/login`

---

## Struktur Proyek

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
└── Policies/
    ├── AdminPolicy.php
    └── KepsekPolicy.php

database/
├── migrations/
│   └── (12 file migrasi)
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
    ├── Auth/
    │   ├── LoginTest.php
    │   ├── LogoutTest.php
    │   ├── RoleMiddlewareTest.php
    │   └── GuestTest.php
    ├── Database/
    │   ├── SchemaTest.php
    │   ├── CompositeIndexTest.php
    │   └── ForeignKeyTest.php
    ├── Models/
    │   ├── RelationshipTest.php
    │   ├── SoftDeleteTest.php
    │   └── ValidationTest.php
    └── Seeders/
        ├── ImmediateDataTest.php
        └── DeferredDataTest.php
```

---

## Konstitusi Proyek

Proyek ini mengikuti **RA Daarussalam PPDB Constitution** v1.0.0 yang mengatur:
- **Boundary**: Kode hanya di `app/`, `database/`, `routes/`, `resources/views/admin/`
- **12 Tabel 3NF**: Tidak boleh lebih/kurang, hanya via migrasi
- **Public Routes**: 5 route kontrak immutable
- **Security (UU 27/2022)**: CSRF, bcrypt, RBAC, rate limiting
- **Test-First**: Wajib test untuk setiap fitur (Pest PHP)
- **Stack**: PHP 8.2, Laravel 12, MySQL InnoDB

---

## Troubleshooting

| Masalah | Solusi |
|---------|--------|
| Migrasi gagal: "Foreign key constraint" | Pastikan MySQL 8.0+ InnoDB, urutan tabel benar, jalankan `php artisan migrate:fresh` |
| Seeder gagal: "Duplicate entry" | Gunakan `updateOrCreate` di seeder, jalankan `php artisan migrate:fresh --seed` |
| Test gagal: "403 not received" | Cek `RoleMiddleware` terdaftar di `bootstrap/app.php`, route group punya `middleware('role:admin')` |
| Login redirect ke `/login` | Cek `LoginController` cek `Auth::user()->peran`, nama route `admin.dashboard`/`kepsek.dashboard` |
| Rate limited login | Tunggu 1 menit atau `php artisan cache:clear` |

---

## Lisensi

Proyek internal RA Daarussalam - tidak untuk distribusi publik.