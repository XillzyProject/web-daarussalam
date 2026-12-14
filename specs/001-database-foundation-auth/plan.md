# Implementation Plan: Database Foundation & Authentication

**Branch**: `001-database-foundation-auth` | **Date**: 2026-12-14 | **Spec**: [spec.md](./spec.md)

## Summary

Build the foundational database layer for RA Daarussalam PPDB system: 12 MySQL tables in 3NF via Laravel migrations, complete Eloquent models with relationships and soft deletes, official seed data (school profile, 3 core staff, 4 extracurriculars, academic year 2027/2028 with 3 waves), authentication system with role-based access control (admin/kepsek), and automated BB-01 tests. All code confined to `app/`, `database/`, `routes/`, `resources/views/admin/`. Must pass `php artisan migrate:fresh --seed` cleanly and all BB-01 feature tests.

## Technical Context

**Language/Version**: PHP 8.2

**Primary Dependencies**: Laravel 12, MySQL 8.0+ (InnoDB), Pest PHP (testing)

**Storage**: MySQL database with 12 tables in 3NF, foreign keys, composite unique indexes, soft deletes on `pendaftaran_siswa`

**Testing**: Pest (preferred) or PHPUnit with Laravel testing utilities; feature tests for BB-01 (login by role, 403 on forbidden access)

**Target Platform**: Linux server (web application)

**Project Type**: Web application (Laravel 12 backend)

**Performance Goals**: Migrations execute within 30 seconds; seeders within 10 seconds; login response < 500ms

**Constraints**: 
- Workspace boundaries: only `app/`, `database/`, `routes/`, `resources/views/admin/`
- Exactly 12 tables, no more, no less
- Public routes (`/`, `/daftar`, `/cek-status`, `/cek-status/token/{no}`) immutable
- Role-based access: admin (Operator TU) vs kepsek (Kepala Sekolah)
- Password hashing via Laravel bcrypt/argon2
- CSRF protection on all forms
- Rate limiting on auth routes
- Soft deletes on PendaftaranSiswa
- Seed data for 9 educators, 11 agenda, 2 user accounts deferred pending school data

**Scale/Scope**: 12 tables, 12 Eloquent models, 5+ seeders, 2 middleware, 2 dashboards, BB-01 test suite

## Constitution Check

*GATE: Must pass before Phase 0 research. Re-check after Phase 1 design.*

| Principle | Status | Notes |
|-----------|--------|-------|
| I. Workspace Boundary Enforcement | PASS | Plan only modifies allowed directories |
| II. Database Schema Integrity (12 tables, 3NF) | PASS | 12 tables specified, migrations only |
| III. Public Route Contract Stability | PASS | No public route changes in this feature |
| IV. Registration Business Rules | N/A | Not implemented in this feature (future) |
| V. Security & Data Protection (UU 27/2022) | PASS | Auth, RBAC, CSRF, hashing, rate limiting planned |
| VI. Test-First & Reporting | PASS | BB-01 tests mandated in plan |
| Tech Stack: PHP 8.2, Laravel 12, MySQL | PASS | Enforced in plan |
| Migration-first development | PASS | All schema via migrations |
| Controller/Service separation | PASS | Planned in task breakdown |
| FormRequest validation | PASS | Will use FormRequest classes |
| Policy-based authorization | PASS | Gates/Policies for RBAC |
| Pest/PHPUnit feature testing | PASS | BB-01 tests planned |
| No public view modifications | PASS | Only admin views created |

No violations. Gate PASSED.

## Project Structure

### Documentation (this feature)

```text
specs/001-database-foundation-auth/
├── plan.md              # This file
├── research.md          # Phase 0 output
├── data-model.md        # Phase 1 output
├── quickstart.md        # Phase 1 output
├── contracts/           # Phase 1 output (route contracts)
└── tasks.md             # Phase 2 output (not created by /speckit.plan)
```

### Source Code (repository root - Laravel structure)

```text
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
├── Policies/
│   └── (future - for registration approval)
└── Services/
    └── (future - for registration business logic)

database/
├── migrations/
│   ├── 2026_12_14_000001_create_users_table.php
│   ├── 2026_12_14_000002_create_profil_sekolah_table.php
│   ├── 2026_12_14_000003_create_kurikulum_materi_table.php
│   ├── 2026_12_14_000004_create_fasilitas_table.php
│   ├── 2026_12_14_000005_create_guru_table.php
│   ├── 2026_12_14_000006_create_berita_agenda_table.php
│   ├── 2026_12_14_000007_create_prestasi_siswa_table.php
│   ├── 2026_12_14_000008_create_tahun_ajaran_table.php
│   ├── 2026_12_14_000009_create_gelombang_ppdb_table.php
│   ├── 2026_12_14_000010_create_pendaftaran_siswa_table.php
│   ├── 2026_12_14_000011_create_orang_tua_siswa_table.php
│   └── 2026_12_14_000012_create_pembayaran_ppdb_table.php
└── seeders/
    ├── DatabaseSeeder.php
    ├── ProfilSekolahSeeder.php
    ├── GuruSeeder.php
    ├── KurikulumMateriSeeder.php
    ├── BeritaAgendaSeeder.php
    ├── TahunAjaranSeeder.php
    ├── GelombangPpdbSeeder.php
    └── UserSeeder.php (deferred - placeholder only)

routes/
├── web.php (admin/kepsek routes)
└── auth.php (login/logout routes)

resources/views/admin/
├── layouts/
│   └── app.blade.php
├── auth/
│   └── login.blade.php
├── admin/
│   └── dashboard.blade.php
└── kepsek/
    └── dashboard.blade.php
```

**Structure Decision**: Standard Laravel 12 structure with feature-based organization. Admin/kepsek separation in controllers and views. All migrations in `database/migrations/`, seeders in `database/seeders/`. Role middleware in `app/Http/Middleware/`.

## Complexity Tracking

No constitution violations requiring justification.

---

## Phase 0: Research ✅ COMPLETED

### Research Tasks (Done)

1. **Laravel 12 migration best practices** - Composite unique indexes, foreign keys with cascade delete, soft deletes
2. **Laravel 12 authentication scaffolding** - LoginController, rate limiting, password hashing, session config
3. **Role-based middleware patterns** - RoleMiddleware implementation, route grouping by role
4. **Pest testing for Laravel auth** - Feature test patterns for login, 403 assertions, actingAs()
5. **Seeder idempotency patterns** - updateOrCreate, firstOrCreate for repeatable seeding
6. **MySQL 8.0 + Laravel 12 compatibility** - InnoDB, charset/collation, index limitations

### Research Output: `research.md` ✅

Each research task produced a decision entry with:
- Decision: [chosen approach]
- Rationale: [why chosen]
- Alternatives considered: [what else evaluated]

---

## Phase 1: Design & Contracts ✅ COMPLETED

### 1. Data Model (`data-model.md`) ✅

Extract all 12 entities with:
- Fields (type, constraints, defaults)
- Relationships (belongsTo, hasOne, hasMany, belongsToMany)
- Validation rules from requirements
- State transitions (PendaftaranSiswa status flow)
- Indexes (primary, foreign, composite unique)

### 2. Contracts (`contracts/`) ✅

**Route & Auth Contracts** (internal - for frontend integration):
- `contracts/routes.yaml` - Admin/kepsek route definitions, middleware, login/logout endpoints, request/response shapes

**Database Contracts**:
- `contracts/schema.yaml` - Table definitions, indexes, foreign keys

### 3. Quickstart Guide (`quickstart.md`) ✅

Runnable validation steps:
1. Prerequisites (PHP 8.2, Composer, MySQL 8.0+, Laravel 12)
2. Environment setup (`.env` database config)
3. Run migrations: `php artisan migrate:fresh --seed`
4. Run tests: `php artisan test --filter=BB01`
5. Manual verification: login as admin, verify dashboard; attempt kepsek route → 403
6. Expected outcomes for each step

---

## Phase 2: Task Generation (Future - `/speckit.tasks`)

Will generate `tasks.md` with ordered implementation tasks:
1. Create 12 migrations
2. Create 12 Eloquent models with relationships
3. Create seeders (immediate + deferred placeholders)
4. Create RoleMiddleware
5. Create auth controllers (Login, Logout) + LoginRequest
6. Create admin/kepsek dashboard controllers + views
7. Register routes (web.php, auth.php) with middleware groups
8. Write BB-01 feature tests
9. Verify `php artisan migrate:fresh --seed` clean
10. Verify all tests pass