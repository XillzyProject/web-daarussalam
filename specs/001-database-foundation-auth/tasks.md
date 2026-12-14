---
description: "Task list for Database Foundation & Authentication implementation"
---

# Tasks: Database Foundation & Authentication

**Input**: Design documents from `/specs/001-database-foundation-auth/`

**Prerequisites**: plan.md (required), spec.md (required for user stories), research.md, data-model.md, contracts/, quickstart.md

**Tests**: Feature tests for BB-01 are REQUIRED per constitution (Test-First mandatory). Pest is preferred.

**Organization**: Tasks are grouped by user story to enable independent implementation and testing of each story. All 5 user stories are P1 priority.

## Format: `[ID] [P?] [Story] Description`

- **[P]**: Can run in parallel (different files, no dependencies)
- **[Story]**: Which user story this task belongs to (US1, US2, US3, US4, US5)
- Include exact file paths in descriptions

## Path Conventions

- **Laravel 12 Web App**: `app/`, `database/`, `routes/`, `resources/views/admin/`, `tests/`
- All code confined to: `app/`, `database/`, `routes/`, `resources/views/admin/`
- **Must NOT modify**: `resources/views/public/`

---

## Phase 1: Setup (Shared Infrastructure)

**Purpose**: Verify Laravel project structure and testing setup

- [x] T001 Verify Laravel 12 project exists with PHP 8.2 and required dependencies (Laravel, Pest, MySQL driver)
- [x] T002 [P] Configure Pest test suite in `tests/Pest.php` with `RefreshDatabase` trait and `uses()->group('bb01')` helper
- [x] T003 [P] Verify `.env.example` has MySQL database configuration (DB_CONNECTION=mysql, DB_DATABASE, DB_USERNAME, DB_PASSWORD)

---

## Phase 2: Foundational - Database Migrations (US1)

**Purpose**: Create all 12 database tables with proper constraints, indexes, and foreign keys. **BLOCKS all other user stories.**

### Tests for US1 (Write FIRST, ensure they FAIL)

- [x] T004 [P] [US1] Create migration test in `tests/Feature/Database/SchemaTest.php` - verify all 12 tables exist after migrate
- [x] T005 [P] [US1] Create migration test in `tests/Feature/Database/CompositeIndexTest.php` - verify composite unique indexes on `pendaftaran_siswa` and `pembayaran_ppdb`
- [x] T006 [P] [US1] Create migration test in `tests/Feature/Database/ForeignKeyTest.php` - verify FK cascade delete on `orang_tua_siswa.pendaftaran_id`

### Implementation for US1

- [x] T007 [P] [US1] Create migration `database/migrations/2026_12_14_000001_create_users_table.php` per `data-model.md` User entity (id, nama, email unique, password, peran enum admin/kepsek, timestamps)
- [x] T008 [P] [US1] Create migration `database/migrations/2026_12_14_000002_create_profil_sekolah_table.php` per `data-model.md` ProfilSekolah entity (12 fields including nsm, npsn, akreditasi)
- [x] T009 [P] [US1] Create migration `database/migrations/2026_12_14_000003_create_kurikulum_materi_table.php` per `data-model.md` KurikulumMateri entity (kategori enum, judul, deskripsi, jadwal_atau_usia, urutan, is_active)
- [x] T010 [P] [US1] Create migration `database/migrations/2026_12_14_000004_create_fasilitas_table.php` per `data-model.md` Fasilitas entity (nama_fasilitas, deskripsi, kondisi, foto_path)
- [x] T011 [P] [US1] Create migration `database/migrations/2026_12_14_000005_create_guru_table.php` per `data-model.md` Guru entity (nama_lengkap, jabatan, pendidikan_terakhir, tugas_kelas, urutan, foto_path)
- [x] T012 [P] [US1] Create migration `database/migrations/2026_12_14_000006_create_berita_agenda_table.php` per `data-model.md` BeritaAgenda entity (jenis enum, judul, slug unique, ringkasan, isi_konten, tanggal_kegiatan, gambar_path, is_published, user_id FK)
- [x] T013 [P] [US1] Create migration `database/migrations/2026_12_14_000007_create_prestasi_siswa_table.php` per `data-model.md` PrestasiSiswa entity (nama_kegiatan, tingkat, peringkat, tahun, nama_peraih, deskripsi, foto_path)
- [x] T014 [P] [US1] Create migration `database/migrations/2026_12_14_000008_create_tahun_ajaran_table.php` per `data-model.md` TahunAjaran entity (nama_tahun unique, kuota_kelas_a default 25, kuota_kelas_b default 55, total_biaya default 1300000, is_active)
- [x] T015 [P] [US1] Create migration `database/migrations/2026_12_14_000009_create_gelombang_ppdb_table.php` per `data-model.md` GelombangPpdb entity (tahun_ajaran_id FK, nama_gelombang, nomor_gelombang 1-3, tanggal_mulai, tanggal_selesai, status_buka)
- [x] T016 [US1] Create migration `database/migrations/2026_12_14_000010_create_pendaftaran_siswa_table.php` per `data-model.md` PendaftaranSiswa entity (composite unique index on nik_anak+tahun_ajaran_id+is_active, softDeletes, all enums, verified_by/approved_by FKs nullable)
- [x] T017 [US1] Create migration `database/migrations/2026_12_14_000011_create_orang_tua_siswa_table.php` per `data-model.md` OrangTuaSiswa entity (pendaftaran_id unique FK with cascade delete, no_kk 16 chars, nik_ayah/nik_ibu 16 chars, no_hp_wa)
- [x] T018 [US1] Create migration `database/migrations/2026_12_14_000012_create_pembayaran_ppdb_table.php` per `data-model.md` PembayaranPpdb entity (composite unique index on pendaftaran_id+kategori_pembayaran, kategori enum pembayaran_1/cicilan_2/pelunasan, tahap_ke 1-3, metode_bayar enum)

### US1 Checkpoint

- [x] T019 [US1] Run `php artisan migrate:fresh` and verify all 12 tables created with correct structure (run T004-T006 tests)
- [x] T020 [US1] Verify composite unique indexes exist via `SHOW INDEX` queries
- [x] T021 [US1] Verify foreign key constraints and cascade delete behavior

---

## Phase 3: User Story 2 - Eloquent Models & Relationships (US2)

**Purpose**: Create 12 Eloquent models with all relationships, soft deletes, and proper casts. **Depends on US1 migrations.**

### Tests for US2 (Write FIRST, ensure they FAIL)

- [x] T022 [P] [US2] Create model test in `tests/Feature/Models/RelationshipTest.php` - verify all relationship methods return correct types (hasOne, hasMany, belongsTo)
- [x] T023 [P] [US2] Create model test in `tests/Feature/Models/SoftDeleteTest.php` - verify PendaftaranSiswa soft delete excludes from default scope, includes with withTrashed()
- [x] T024 [P] [US2] Create model test in `tests/Feature/Models/ValidationTest.php` - verify model validation rules per `data-model.md` (nik_anak size:16, enums, required fields)

### Implementation for US2

- [x] T025 [P] [US2] Create model `app/Models/User.php` per `data-model.md` User entity (fillable, hidden password, casts peran to string, relationships: beritaAgenda, pembayaran, verifiedPendaftaran, approvedPendaftaran)
- [x] T026 [P] [US2] Create model `app/Models/ProfilSekolah.php` per `data-model.md` ProfilSekolah entity (fillable, singleton pattern via firstOrCreate)
- [x] T027 [P] [US2] Create model `app/Models/KurikulumMateri.php` per `data-model.md` KurikulumMateri entity (fillable, kategori enum cast, is_active boolean cast)
- [x] T028 [P] [US2] Create model `app/Models/Fasilitas.php` per `data-model.md` Fasilitas entity (fillable, kondisi enum cast)
- [x] T029 [P] [US2] Create model `app/Models/Guru.php` per `data-model.md` Guru entity (fillable, tugas_kelas enum cast)
- [x] T030 [P] [US2] Create model `app/Models/BeritaAgenda.php` per `data-model.md` BeritaAgenda entity (fillable, jenis enum, is_published boolean, slug unique, user relationship belongsTo)
- [x] T031 [P] [US2] Create model `app/Models/PrestasiSiswa.php` per `data-model.md` PrestasiSiswa entity (fillable, tahun cast to integer)
- [x] T032 [P] [US2] Create model `app/Models/TahunAjaran.php` per `data-model.md` TahunAjaran entity (fillable, is_active boolean, relationships: gelombang hasMany, pendaftaran hasMany)
- [x] T033 [P] [US2] Create model `app/Models/GelombangPpdb.php` per `data-model.md` GelombangPpdb entity (fillable, status_buka boolean, relationships: tahunAjaran belongsTo, pendaftaran hasMany)
- [x] T034 [US2] Create model `app/Models/PendaftaranSiswa.php` per `data-model.md` PendaftaranSiswa entity (fillable, SoftDeletes trait, enums casts, relationships: tahunAjaran, gelombang, orangTua hasOne, pembayaran hasMany, verifiedBy belongsTo, approvedBy belongsTo, composite unique index validation)
- [x] T035 [US2] Create model `app/Models/OrangTuaSiswa.php` per `data-model.md` OrangTuaSiswa entity (fillable, relationships: pendaftaran belongsTo with cascade delete)
- [x] T036 [US2] Create model `app/Models/PembayaranPpdb.php` per `data-model.md` PembayaranPpdb entity (fillable, kategori_pembayaran enum, metode_bayar enum, relationships: pendaftaran belongsTo, user belongsTo)

### US2 Checkpoint

- [x] T037 [US2] Run `php artisan tinker` and verify all 12 models instantiate without error
- [x] T038 [US2] Verify relationship methods return correct related types (run T022-T024 tests)

---

## Phase 4: User Story 3 - Official Seed Data (US3)

**Purpose**: Seed immediate data (profil_sekolah, 3 core guru, 4 ekstrakurikuler, tahun_ajaran, 3 gelombang). Deferred data placeholder seeders for 9 guru, 11 agenda, 2 users. **Depends on US1+US2.**

### Tests for US3 (Write FIRST, ensure they FAIL)

- [x] T039 [P] [US3] Create seeder test in `tests/Feature/Seeders/ImmediateDataTest.php` - verify immediate seed data exists after `php artisan db:seed`
- [x] T040 [P] [US3] Create seeder test in `tests/Feature/Seeders/DeferredDataTest.php` - verify deferred seeders exist but create 0 records

### Implementation for US3

- [x] T041 [P] [US3] Create seeder `database/seeders/ProfilSekolahSeeder.php` per `data-model.md` (RA Daarussalam, NSM 101232010146, NPSN 69733124, Accreditation B, Bojonggede, Kabupaten Bogor) using updateOrCreate
- [x] T042 [P] [US3] Create seeder `database/seeders/GuruSeeder.php` - seed 3 core staff (Ketua Yayasan H. Jundan Jamal, Kepala Sekolah Ibu Nurasiah, Operator TU Ning Hajriawati); deferred 9 educators as commented placeholder with TODO
- [x] T043 [P] [US3] Create seeder `database/seeders/KurikulumMateriSeeder.php` - seed 4 ekstrakurikuler (Drumband, Mewarnai, Tahfidz, Menari) with kategori='ekstrakurikuler', is_active=true
- [x] T044 [P] [US3] Create seeder `database/seeders/BeritaAgendaSeeder.php` - seed 0 agenda (deferred); placeholder with TODO for 11 agenda when school provides data
- [x] T045 [P] [US3] Create seeder `database/seeders/TahunAjaranSeeder.php` - seed 2027/2028 active with kuota_kelas_a=25, kuota_kelas_b=55, total_biaya=1300000, is_active=true
- [x] T046 [P] [US3] Create seeder `database/seeders/GelombangPpdbSeeder.php` - seed 3 waves for 2027/2028: Wave 1 (Oct 1-Dec 31), Wave 2 (Jan 1-Mar 31), Wave 3 (Apr 1-Jul 31), status_buka=false initially
- [x] T047 [P] [US3] Create placeholder seeder `database/seeders/UserSeeder.php` - empty run() with TODO comment; deferred until school provides email/password
- [x] T048 [US3] Update `database/seeders/DatabaseSeeder.php` - call all seeders in correct order (profil_sekolah → guru → kurikulum_materi → berita_agenda → tahun_ajaran → gelombang_ppdb → user)

### US3 Checkpoint

- [x] T049 [US3] Run `php artisan migrate:fresh --seed` and verify immediate data present (run T039-T040 tests)
- [x] T050 [US3] Verify deferred seeders exist but create 0 records (no errors on re-run)

---

## Phase 5: User Story 4 - Authentication & RBAC (US4)

**Purpose**: Login/Logout controllers, RoleMiddleware, admin/kepsek dashboards, route registration. **Depends on US1+US2+US3 (needs users table, User model).**

### Tests for US4 (Write FIRST, ensure they FAIL) - BB-01 Tests

- [x] T051 [P] [US4] Create auth test in `tests/Feature/Auth/LoginTest.php` - test login success for admin role (redirects to admin.dashboard)
- [x] T052 [P] [US4] Create auth test in `tests/Feature/Auth/LoginTest.php` - test login success for kepsek role (redirects to kepsek.dashboard)
- [x] T053 [P] [US4] Create auth test in `tests/Feature/Auth/RoleMiddlewareTest.php` - test admin accessing kepsek route returns 403
- [x] T054 [P] [US4] Create auth test in `tests/Feature/Auth/RoleMiddlewareTest.php` - test kepsek accessing admin route returns 403
- [x] T055 [P] [US4] Create auth test in `tests/Feature/Auth/GuestTest.php` - test unauthenticated access redirects to login
- [x] T056 [P] [US4] Create auth test in `tests/Feature/Auth/LogoutTest.php` - test logout destroys session and redirects to login

### Implementation for US4

- [x] T057 [P] [US4] Create middleware `app/Http/Middleware/RoleMiddleware.php` per `contracts/routes.yaml` (parameterized role check, abort 403 on mismatch, registered in bootstrap/app.php)
- [x] T058 [P] [US4] Create FormRequest `app/Http/Requests/Auth/LoginRequest.php` per `contracts/routes.yaml` (email required, password min:8, Indonesian validation messages)
- [x] T059 [P] [US4] Create controller `app/Http/Controllers/Auth/LoginController.php` per `contracts/routes.yaml` (showLoginForm, login with Auth::attempt, role-based redirect to admin.dashboard or kepsek.dashboard)
- [x] T060 [P] [US4] Create controller `app/Http/Controllers/Auth/LogoutController.php` per `contracts/routes.yaml` (logout destroys session, redirects to login)
- [x] T061 [P] [US4] Create controller `app/Http/Controllers/Admin/DashboardController.php` (index returns view admin.dashboard)
- [x] T062 [P] [US4] Create controller `app/Http/Controllers/Kepsek/DashboardController.php` (index returns view kepsek.dashboard)
- [x] T063 [P] [US4] Create layout view `resources/views/admin/layouts/app.blade.php` (basic HTML structure, CSRF meta, logout link)
- [x] T064 [P] [US4] Create login view `resources/views/admin/auth/login.blade.php` (email/password form, CSRF, validation errors, remember checkbox)
- [x] T065 [P] [US4] Create admin dashboard view `resources/views/admin/admin/dashboard.blade.php` (extends layouts.app, shows "Dashboard Operator TU")
- [x] T066 [P] [US4] Create kepsek dashboard view `resources/views/admin/kepsek/dashboard.blade.php` (extends layouts.app, shows "Dashboard Kepala Sekolah")
- [x] T067 [US4] Register routes in `routes/auth.php` (GET/POST /login, POST /logout with guest/auth middleware)
- [x] T068 [US4] Register routes in `routes/web.php` (admin/kepsek route groups with auth + role middleware per `contracts/routes.yaml`)
- [x] T069 [US4] Register RoleMiddleware alias in `bootstrap/app.php` (middleware->alias(['role' => RoleMiddleware::class]))

### US4 Checkpoint

- [x] T070 [US4] Run BB-01 tests (T051-T056) and verify all pass
- [x] T071 [US4] Manual verification: login as admin → admin dashboard, login as kepsek → kepsek dashboard, cross-role access → 403

---

## Phase 6: User Story 5 - BB-01 Test Coverage (US5)

**Purpose**: Ensure BB-01 test suite passes 100% with minimum 4 assertions. **Depends on US4.**

### Tests for US5 (Already written in US4 as T051-T056)

- [x] T072 [P] [US5] Verify BB-01 test file exists at `tests/Feature/BB01Test.php` (or grouped in Auth tests) with all 4+ assertions
- [x] T073 [US5] Run `php artisan test --filter=BB01` and verify 100% pass rate

### US5 Checkpoint

- [x] T074 [US5] Confirm BB-01 test suite passes: 2 login success, 2 forbidden access (403)

---

## Phase 7: Polish & Cross-Cutting Concerns

**Purpose**: Final validation, workspace boundary compliance, quickstart verification

- [x] T075 [P] Verify zero modifications to `resources/views/public/` directory
- [x] T076 [P] Verify all implementation code resides in `app/`, `database/`, `routes/`, `resources/views/admin/`
- [x] T077 Run full test suite `php artisan test` and verify all tests pass
- [x] T078 Run `php artisan migrate:fresh --seed` and verify clean execution (exit code 0, no errors)
- [x] T079 Verify database schema matches `contracts/schema.yaml` (12 tables, FKs, composite indexes)
- [x] T080 Verify all success criteria from spec.md SC-001 through SC-014 are met
- [x] T081 [P] Update `README.md` or project docs with quickstart instructions from `quickstart.md`
- [x] T082 Clean up any temporary files, debug routes, or unused code

---

## Phase 8: Convergence - Remaining Work & Polish

**Purpose**: Address gaps identified during convergence assessment between spec/plan/tasks and actual implementation.

### Convergence Findings Tasks

- [ ] T083 [P] Update `README.md` with project-specific quickstart instructions from `specs/001-database-foundation-auth/quickstart.md` per T081 (missing)
- [ ] T084 Add rate limiting (throttle middleware) to login routes in `routes/auth.php` for UU 27/2022 compliance per Constitution V.4 (missing)
- [ ] T085 [P] Create Policy classes `app/Policies/AdminPolicy.php` and `app/Policies/KepsekPolicy.php` for policy-based authorization per Constitution Dev Workflow #4; register in `AuthServiceProvider` (partial)
- [ ] T086 [P] Define public route contracts in `routes/web.php` for `/daftar` (GET), `/daftar` (POST), `/cek-status` (POST), `/cek-status/token/{no}` (GET) as placeholders returning 404/501 to establish immutable contract per Constitution III (missing)
- [ ] T087 [P] Update `specs/001-database-foundation-auth/quickstart.md` test file location reference from `tests/Feature/BB01Test.php` to actual test structure in `tests/Feature/Auth/` (unrequested/docs)

### Convergence Checkpoint

- [ ] T088 Run full test suite `php artisan test` and verify all tests still pass after changes
- [ ] T089 Run `php artisan migrate:fresh --seed` and verify clean execution
- [ ] T090 Verify all success criteria from spec.md SC-001 through SC-014 still met

### Phase Dependencies

- **Phase 1 (Setup)**: No dependencies - can start immediately
- **Phase 2 (US1 - Migrations)**: Depends on Phase 1 - **BLOCKS Phases 3-6**
- **Phase 3 (US2 - Models)**: Depends on Phase 2 (US1) complete
- **Phase 4 (US3 - Seeders)**: Depends on Phase 2 (US1) + Phase 3 (US2)
- **Phase 5 (US4 - Auth/RBAC)**: Depends on Phase 2 (US1) + Phase 3 (US2) + Phase 4 (US3 for users table)
- **Phase 6 (US5 - BB-01 Tests)**: Depends on Phase 5 (US4) - tests written in Phase 5
- **Phase 7 (Polish)**: Depends on Phases 2-6 complete

### User Story Dependencies

| Story | Depends On | Can Start After |
|-------|------------|-----------------|
| US1 (Migrations) | Phase 1 | Immediately |
| US2 (Models) | US1 | US1 checkpoint passed |
| US3 (Seeders) | US1 + US2 | US2 checkpoint passed |
| US4 (Auth/RBAC) | US1 + US2 + US3 | US3 checkpoint passed |
| US5 (BB-01 Tests) | US4 | US4 tests written (T051-T056) |

### Within Each User Story

- Tests MUST be written and FAIL before implementation (TDD per constitution)
- Migrations/Models/Seeders/Controllers can be parallel within same story (different files)
- Checkpoint validation before moving to next story

---

## Dependencies & Execution Order

### Phase Dependencies

- **Phase 1 (Setup)**: No dependencies - can start immediately
- **Phase 2 (US1 - Migrations)**: Depends on Phase 1 - **BLOCKS Phases 3-6**
- **Phase 3 (US2 - Models)**: Depends on Phase 2 (US1) complete
- **Phase 4 (US3 - Seeders)**: Depends on Phase 2 (US1) + Phase 3 (US2)
- **Phase 5 (US4 - Auth/RBAC)**: Depends on Phase 2 (US1) + Phase 3 (US2) + Phase 4 (US3 for users table)
- **Phase 6 (US5 - BB-01 Tests)**: Depends on Phase 5 (US4) - tests written in Phase 5
- **Phase 7 (Polish)**: Depends on Phases 2-6 complete
- **Phase 8 (Convergence)**: Depends on Phase 7 complete

### User Story Dependencies

| Story | Depends On | Can Start After |
|-------|------------|-----------------|
| US1 (Migrations) | Phase 1 | Immediately |
| US2 (Models) | US1 | US1 checkpoint passed |
| US3 (Seeders) | US1 + US2 | US2 checkpoint passed |
| US4 (Auth/RBAC) | US1 + US2 + US3 | US3 checkpoint passed |
| US5 (BB-01 Tests) | US4 | US4 tests written (T051-T056) |

### Within Each User Story

- Tests MUST be written and FAIL before implementation (TDD per constitution)
- Migrations/Models/Seeders/Controllers can be parallel within same story (different files)
- Checkpoint validation before moving to next story

---

## Parallel Opportunities

### Phase 2 (US1 - 12 Migrations): ALL 12 can run in parallel
```bash
# T007-T018: All 12 migration files are independent
```

### Phase 3 (US2 - 12 Models): ALL 12 can run in parallel
```bash
# T025-T036: All 12 model files are independent
```

### Phase 4 (US3 - 7 Seeders): ALL 7 can run in parallel
```bash
# T041-T047: All seeder files are independent
```

### Phase 5 (US4 - Auth Components): Most can run in parallel
```bash
# T057-T066: Middleware, FormRequest, 4 Controllers, 4 Views - all different files
# T067-T069: Route registration (sequential after components)
```

### Phase 5 Tests (T051-T056): ALL 6 can run in parallel
```bash
# All test files in tests/Feature/Auth/ are independent
```

### Phase 8 (Convergence): Most can run in parallel
```bash
# T083-T087: All different files - README, routes/auth.php, Policies, routes/web.php, quickstart.md
```

---

## Implementation Strategy

### MVP First (US1 + US2 + US3 + US4 + US5)

All 5 stories are P1 and interdependent - the full authentication + database foundation IS the MVP.

1. **Phase 1**: Setup verification
2. **Phase 2**: US1 - All 12 migrations (CRITICAL - blocks everything)
3. **Phase 3**: US2 - All 12 models (needs migrations)
4. **Phase 4**: US3 - Seeders (needs models for relationships)
5. **Phase 5**: US4 - Auth/RBAC + BB-01 tests (needs users table, User model)
6. **Phase 6**: US5 - Verify BB-01 passes
7. **Phase 7**: Polish & validate all success criteria
8. **Phase 8**: Convergence - address remaining gaps

### Incremental Validation Points

- After Phase 2: `php artisan migrate:fresh` → 12 tables, correct schema
- After Phase 3: `php artisan tinker` → all 12 models instantiate, relationships work
- After Phase 4: `php artisan migrate:fresh --seed` → immediate seed data present
- After Phase 5: `php artisan test --filter=BB01` → 100% pass
- After Phase 7: Full validation per `quickstart.md`
- After Phase 8: Final convergence validation

### Constitution Compliance Checklist

- [ ] Workspace boundaries: Only `app/`, `database/`, `routes/`, `resources/views/admin/` modified
- [ ] 12 tables exactly, 3NF, via migrations only
- [ ] Public routes unchanged
- [ ] UU 27/2022: CSRF, bcrypt/argon2, RBAC (admin vs kepsek), rate limiting on auth
- [ ] Test-First: BB-01 tests written before implementation, Pest framework
- [ ] PHP 8.2, Laravel 12, MySQL InnoDB
- [ ] Migration-first, Controller/Service separation, FormRequest, Policy-based auth (middleware)
- [ ] No public view modifications

---

## Notes

- **Task ID format**: T001-T090 (sequential execution order)
- **[P] marker**: Tasks with different files, no interdependencies
- **[US#] label**: Maps to user story from spec.md (US1-US5)
- **Citations**: Field constraints from `data-model.md` referenced in migration/model/seeder tasks
- **Deferred data**: 9 guru, 11 agenda, 2 users - placeholder seeders only (T042, T044, T047)
- **BB-01 tests**: Mandatory per constitution VI - written in Phase 5 (T051-T056) before auth implementation
- **Convergence tasks**: T083-T090 address gaps found during converge assessment