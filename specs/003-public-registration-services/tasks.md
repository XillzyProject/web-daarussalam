# Tasks: Fitur 3 — Public Registration Services

**Input**: Design documents from `/specs/003-public-registration-services/`

**Prerequisites**: plan.md (required), spec.md (required for user stories), research.md, data-model.md, contracts/

**Tests**: Requested in specification (BB-05, BB-06, BB-07, BB-08, BB-13).

**Organization**: Tasks are grouped by user story to enable independent implementation and testing of each story.

## Format: `[ID] [P?] [Story] Description`

- **[P]**: Can run in parallel (different files, no dependencies)
- **[Story]**: Which user story this task belongs to (e.g., [US1], [US2], [US3], [US4])
- Include exact file paths in descriptions

## Path Conventions

- **Web app**: `app/`, `database/`, `routes/`, `resources/views/public/`, `database/tests/Feature/Feature3/`

---

## Phase 1: Setup (Shared Infrastructure)

**Purpose**: Project initialization and basic structure

- [X] T001 [P] Create `app/Services/RegistrationNumberService.php` for generating unique `no_pendaftaran` format `PPDB-YYYY-XXXXX` (cite `data-model.md` → `pendaftaran_siswa.no_pendaftaran`: varchar(20), unique)
- [X] T002 [P] Create `app/Services/MaskingService.php` for NIK, phone, address masking
- [X] T003 [P] Create `app/Observers/PendaftaranSiswaObserver.php` to set `is_active=NULL` on soft delete
- [X] T004 [P] Register observer in `app/Providers/EventServiceProvider.php`
- [X] T005 [P] Ensure public test directory `database/tests/Feature/Feature3/` is available for Pest feature tests

---

## Phase 2: Foundational (Blocking Prerequisites)

**Purpose**: Core infrastructure that MUST be complete before ANY user story can be implemented

**⚠️ CRITICAL**: No user story work can begin until this phase is complete

- [X] T006 [P] Implement phone normalization in `app/Http/Requests/Public/StorePendaftaranRequest.php` via `prepareForValidation` (normalize per `data-model.md` → `orang_tua_siswa.no_hp_wa`: starts_with 08, min:10, max:13)
- [X] T007 [P] Add validation rules in `StorePendaftaranRequest.php` per `data-model.md`: `pendaftaran_siswa.nik_anak`, `orang_tua_siswa.no_kk`, `orang_tua_siswa.nik_ayah`, `orang_tua_siswa.nik_ibu` (digits:16); `pendaftaran_siswa.tanggal_lahir` (before reference date July 1 − 48 months); `pendaftaran_siswa.kelompok_belajar` (in:A,B)
- [X] T008 [P] Add custom validation: NIK child not active in same `tahun_ajaran` (respect soft-delete), selected class `kelas_x_buka` must be true in `StorePendaftaranRequest.php` (cite `data-model.md` → `pendaftaran_siswa.nik_anak` unique composite `nik_anak`,`tahun_ajaran_id`,`is_active`; `pendaftaran_siswa.kelompok_belajar` class-open rule)
- [X] T009 [P] Define shared named rate limiter `public` (30/min/IP) in `app/Providers/AppServiceProvider.php` and apply to routes in `routes/web.php`

**Checkpoint**: Foundation ready - user story implementation can now begin in parallel

---

## Phase 3: User Story 1 - Public Home & Eligibility (Priority: P1) 🎯 MVP

**Goal**: Public home page with all school data; `/daftar` gate checks eligibility.

**Independent Test**: Access `/` and verify all required data; access `/daftar` when ineligible (no active year, closed wave, or full quota) and verify redirection.

### Tests for User Story 1

- [X] T010 [P] [US1] Create `database/tests/Feature/Feature3/PublicHomeTest.php` to verify `GET /` data completeness
- [X] T011 [P] [US1] Create `database/tests/Feature/Feature3/RegistrationEligibilityTest.php` to verify `/daftar` access gates

### Implementation for User Story 1

- [X] T012 [P] [US1] Create `app/Http/Controllers/Public/PublicHomeController.php` to serve all required public data
- [X] T013 [P] [US1] Create `app/Http/Controllers/Public/PublicRegistrationController.php` for `GET /daftar` eligibility check
- [X] T014 [US1] Register public routes in `routes/web.php`
- [X] T015 [P] [US1] Create fallback view `resources/views/public/home.blade.php` if not existing (do not overwrite existing views, per FR-014)

**Checkpoint**: At this point, User Story 1 should be fully functional and testable independently

---

## Phase 4: User Story 2 - Online Registration (Priority: P1)

**Goal**: 4-stage form submission saved in single transaction with correct initial statuses.

**Independent Test**: Submit valid 4-stage form → verify `pendaftaran_siswa` + `orang_tua_siswa` created with correct statuses, `no_pendaftaran` unique, and phone normalized.

### Tests for User Story 2

- [X] T016 [P] [US2] Create `database/tests/Feature/Feature3/PublicRegistrationSubmitTest.php` (covers BB-05, BB-06, BB-07)
- [X] T017 [P] [US2] Add test cases in `database/tests/Feature/Feature3/PublicRegistrationSubmitTest.php` for age validation (reject <48m, accept 7yo), NIK uniqueness (respect soft-delete), `pendaftaran_siswa.jumlah_saudara` = 0 accepted (`data-model.md`), and class availability

### Implementation for User Story 2

- [X] T018 [US2] Implement `app/Http/Requests/Public/StorePendaftaranRequest.php` with all validation rules and stages
- [X] T019 [US2] Implement `app/Http/Controllers/Public/PublicRegistrationController@store` with transaction and `RegistrationNumberService`
- [X] T020 [P] [US2] Create 4-stage registration view in `resources/views/public/daftar.blade.php`

**Checkpoint**: At this point, User Story 2 should be fully functional and testable independently

---

## Phase 5: User Story 3 - Status Check & Masking (Priority: P1)

**Goal**: POST `/cek-status` and GET `/cek-status/token/{no}` with data masking and uniform errors.

**Independent Test**: Valid NIK+phone → masked data; invalid combination → uniform "Data tidak ditemukan" error; token route returns masked details.

### Tests for User Story 3

- [X] T021 [P] [US3] Create `database/tests/Feature/Feature3/PublicStatusCheckTest.php` (covers BB-08)
- [X] T022 [P] [US3] Add test cases in `database/tests/Feature/Feature3/PublicStatusCheckTest.php` for masking (NIK, phone, address), uniform error, and soft-deleted registration disclosure

### Implementation for User Story 3

- [X] T023 [P] [US3] Create `app/Http/Controllers/Public/PublicStatusController.php` for status check and token methods
- [X] T024 [P] [US3] Apply `MaskingService` (from T002) to both status lookups in `app/Http/Controllers/Public/PublicStatusController.php` before rendering
- [X] T025 [US3] Implement token view in `resources/views/public/token.blade.php`

**Checkpoint**: At this point, User Story 3 should be fully functional and testable independently

---

## Phase 6: User Story 4 - Rate Limiting (Priority: P1)

**Goal**: 30 requests/minute/IP across all public routes.

**Independent Test**: 31st request within 60s (across any of the 3 routes) returns HTTP 429.

### Tests for User Story 4

- [X] T026 [P] [US4] Create `database/tests/Feature/Feature3/PublicRateLimitTest.php` (covers BB-13)

### Implementation for User Story 4

- [X] T027 [US4] Apply `throttle:public` middleware to `POST /daftar`, `POST /cek-status`, and `GET /cek-status/token/{no}` in `routes/web.php`
- [X] T028 [US4] Customize 429 response message to "Terlalu banyak permintaan. Silakan coba lagi nanti." via `RateLimiter::response` in `app/Providers/AppServiceProvider.php` (no view outside `resources/views/public/`, per FR-015)

**Checkpoint**: All user stories should now be independently functional

---

## Phase 7: Polish & Cross-Cutting Concerns

**Purpose**: Improvements that affect multiple user stories

- [X] T029 [P] Finalize `resources/views/public/cek-status.blade.php` for status results
- [X] T030 [P] Verify all code is in allowed directories: `app/`, `database/`, `routes/`, `resources/views/public/`, `database/tests/Feature/Feature3/`
- [X] T031 [P] Run full suite of BB-05, BB-06, BB-07, BB-08, BB-13 tests to ensure zero regressions

---

## Dependencies & Execution Order

### Phase Dependencies

- **Setup (Phase 1)**: No dependencies
- **Foundational (Phase 2)**: Depends on Setup - BLOCKS all user stories
- **User Stories (Phase 3-6)**: All depend on Foundational phase completion
- **Polish (Phase 7)**: Depends on all user stories being complete

### User Story Dependencies

- **User Story 1 (P1)**: Can start after Foundational (Phase 2)
- **User Story 2 (P1)**: Can start after Foundational (Phase 2)
- **User Story 3 (P1)**: Can start after Phase 1 (MaskingService)
- **User Story 4 (P1)**: Can start after Phase 3/4 (Routes)

### Within Each User Story

- Tests (if included) MUST be written and FAIL before implementation
- Models before services
- Services before endpoints
- Core implementation before integration

### Parallel Opportunities

- All Setup tasks marked [P] can run in parallel
- All Foundational tasks marked [P] can run in parallel
- Once Foundational phase completes, all user stories can start in parallel
- All tests for a user story marked [P] can run in parallel
- Models within a story marked [P] can run in parallel

---

## Parallel Example: User Story 2

```bash
# Launch all tests for User Story 2 together:
Task: "Create database/tests/Feature/Feature3/PublicRegistrationSubmitTest.php"
Task: "Add test cases for age validation, NIK uniqueness, and class availability"

# Launch implementation components for User Story 2:
Task: "Implement app/Http/Requests/Public/StorePendaftaranRequest.php"
Task: "Implement app/Http/Controllers/Public/PublicRegistrationController@store"
Task: "Create resources/views/public/daftar.blade.php"
```

---

## Implementation Strategy

### MVP First (User Story 1)

1. Complete Phase 1: Setup
2. Complete Phase 2: Foundational (CRITICAL - blocks all stories)
3. Complete Phase 3: User Story 1
4. **STOP and VALIDATE**: Test User Story 1 independently

### Incremental Delivery

1. Complete Setup + Foundational → Foundation ready
2. Add User Story 1 → Test independently → Deploy/Demo (MVP!)
3. Add User Story 2 → Test independently → Deploy/Demo
4. Add User Story 3 → Test independently → Deploy/Demo
5. Add User Story 4 → Test independently → Deploy/Demo

### Parallel Team Strategy

With multiple developers:

1. Team completes Setup + Foundational together
2. Once Foundational is done:
   - Developer A: User Story 1
   - Developer B: User Story 2
   - Developer C: User Story 3
3. Stories complete and integrate independently

---

## Notes

- [P] tasks = different files, no dependencies
- [Story] label maps task to specific user story for traceability
- Each user story should be independently completable and testable
- Verify tests fail before implementing
- Commit after each task or logical group
- Stop at any checkpoint to validate story independently
- Avoid: vague tasks, same file conflicts, cross-story dependencies that break independence

---

## Phase 8: Convergence

- [X] T032 Hapus NIK anak dari pesan audit log persetujuan dan perbaiki kata "Konsentrasi" menjadi "Persetujuan" di `app/Http/Controllers/Public/PublicRegistrationController.php` per FR-018 (contradicts)
- [X] T033 Tampilkan blok konfirmasi tahap 4 berisi `no_pendaftaran`, instruksi pembayaran, dan panduan unggah dokumen setelah submit berhasil di `resources/views/public/home.blade.php` per US2/AC9 (missing)
- [X] T034 Tambah test submit dengan kelas tertutup (`kelas_a_buka=false`) → error "Kelas A sudah penuh" dan 0 baris tersimpan di `database/tests/Feature/Feature3/PublicRegistrationSubmitTest.php` per US2/AC5 (missing)
- [X] T035 Tambah test rollback transaksi saat pembuatan `orang_tua_siswa` gagal → 0 pendaftaran, 0 orang tua, `no_pendaftaran` tidak terkonsumsi di `database/tests/Feature/Feature3/PublicRegistrationSubmitTest.php` per US2/AC10 (missing)
- [X] T036 Tambah test reset window rate limit setelah 61 detik memakai `Carbon::setTestNow` di `database/tests/Feature/Feature3/PublicRateLimitTest.php` per US4/AC5 (missing)
