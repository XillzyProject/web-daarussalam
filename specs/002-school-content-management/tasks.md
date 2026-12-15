# Tasks: Fitur 2 — School Content Management & Quota Control

**Input**: Design documents from `/specs/002-school-content-management/`

**Prerequisites**: plan.md, spec.md, research.md, data-model.md, contracts/admin-api.md, quickstart.md

**Tests**: Included because BB-02, BB-03, and BB-04 are required.

## Phase 1: Setup (Shared Infrastructure)

- [X] T001 Create separate migration file `database/migrations/2026_12_15_000001_add_kelas_buka_to_tahun_ajaran_table.php` altering `tahun_ajaran` (data-model.md TahunAjaran.kelas_a_buka, TahunAjaran.kelas_b_buka)
- [X] T002 [P] Create `app/Services/QuotaService.php` skeleton for centralized quota logic
- [X] T003 [P] Ensure admin test directory `tests/Feature/Feature2/` is available for Pest feature tests

## Phase 2: Foundational (Blocking Prerequisites)

- [X] T004 Implement migration up/down adding boolean `kelas_a_buka` default true and `kelas_b_buka` default true to `tahun_ajaran`
- [X] T005 Update `app/Models/TahunAjaran.php` fillable and casts for `kelas_a_buka`, `kelas_b_buka` (data-model.md TahunAjaran)
- [X] T006 [P] Add shared image validation rule factory for mimes jpg,jpeg,png,webp and max 2048 KB
- [X] T007 [P] Add role policy/gate enforcement for admin-only writes and kepsek read-only summaries

## Phase 3: User Story 1 - School Content Management (Priority: P1)

**Goal**: Admin can manage 6 CMS tables; kepsek read-only.

**Independent Test**: Admin CRUD and profile singleton; kepsek writes return 403.

### Tests for User Story 1

- [X] T008 [P] [US1] Create `tests/Feature/Feature2/CmsProfileTest.php` for profile singleton and 403 on create/delete
- [X] T009 [P] [US1] Create `tests/Feature/Feature2/CmsContentCrudTest.php` for CRUD on 5 content types
- [X] T010 [P] [US1] Create `tests/Feature/Feature2/CmsAuthorizationTest.php` for kepsek 403 on writes

### Implementation for User Story 1

- [X] T011 [P] [US1] Create FormRequests in `app/Http/Requests/Admin/` for ProfilSekolah, KurikulumMateri, Fasilitas, Guru, BeritaAgenda, PrestasiSiswa
- [X] T012 [P] [US1] Create admin controllers in `app/Http/Controllers/Admin/` for the 6 CMS tables
- [X] T013 [US1] Implement image upload and old-file deletion for Fasilitas, Guru, BeritaAgenda, PrestasiSiswa using disk public (data-model.md upload rules)
- [X] T014 [US1] Implement auto-slug generation for BeritaAgenda (data-model.md BeritaAgenda.slug)
- [X] T015 [US1] Add admin views in `resources/views/admin/` for CMS index/create/edit
- [X] T016 [US1] Register CMS routes in `routes/web.php` under admin middleware

## Phase 4: User Story 2 - Academic Year & Registration Wave Management (Priority: P1)

**Goal**: Admin manages academic years and waves; auto-create 3 waves.

**Independent Test**: Create year, activate, adjust waves, overlap rejected.

### Tests for User Story 2

- [X] T017 [P] [US2] Create `tests/Feature/Feature2/AcademicYearWaveTest.php` for BB-03 scenarios
- [X] T018 [P] [US2] Create overlap validation cases for wave date ranges

### Implementation for User Story 2

- [X] T019 [US2] Implement TahunAjaran controller CRUD and active-year switching
- [X] T020 [US2] Auto-create 3 GelombangPpdb records on academic year creation (data-model.md GelombangPpdb)
- [X] T021 [US2] Implement inclusive overlap validation for waves in same academic year
- [X] T022 [US2] Block deletion of active or historically used academic years with clear error
- [X] T023 [US2] Add admin views and routes for academic years and waves

## Phase 5: User Story 3 - Manual Quota Management with QuotaService (Priority: P1)

**Goal**: Centralized QuotaService with validation and status sync.

**Independent Test**: BB-04 quota validation and class status sync.

### Tests for User Story 3

- [X] T024 [P] [US3] Create `tests/Feature/Feature2/QuotaServiceTest.php` for BB-04
- [X] T025 [P] [US3] Add concurrency/locking assertions where feasible

### Implementation for User Story 3

- [X] T026 [US3] Implement active student count in QuotaService (status_pendaftaran terverifikasi/diterima, deleted_at null)
- [X] T027 [US3] Implement quota validation rejecting new quota below active count with clear message
- [X] T028 [US3] Implement row locking with `lockForUpdate()` on `tahun_ajaran`
- [X] T029 [US3] Implement class status sync for `kelas_a_buka` and `kelas_b_buka` (data-model.md TahunAjaran)
- [X] T030 [US3] Add admin quota adjustment endpoint and view

## Final Phase: Polish & Cross-Cutting Concerns

- [X] T031 [P] Run BB-02, BB-03, BB-04 tests and fix failures
- [X] T032 [P] Verify `resources/views/public/` unchanged
- [X] T033 Update quickstart validation notes if needed

## Dependencies & Execution Order

- Phase 2 blocks all user stories.
- US1, US2, US3 can proceed after Phase 2.
- QuotaService (US3) depends on TahunAjaran model and locking foundation.

## Parallel Opportunities

- T002, T003, T006, T007 can run in parallel.
- Test tasks per story can run in parallel.
- Controllers and FormRequests within US1 can run in parallel before route/view integration.

## Phase 6: Convergence

- [x] T034 Create FormRequest classes in `app/Http/Requests/Admin/` for all CMS, academic year, wave, and quota inputs (partial)
- [x] T035 Repair corrupted Blade `@foreach` variables in `resources/views/admin/*/index.blade.php` and quota edit view (partial)
- [x] T036 Update `tests/Feature/Feature2/AcademicYearWaveTest.php` to authenticate admin and assert 3 waves plus overlap rejection (partial)
- [x] T037 Strengthen `tests/Feature/Feature2/QuotaServiceTest.php` for active-student filtering and class status sync (partial)
- [x] T038 Implement kepsek read-only summary controllers, views, and routes for CMS content (implemented)
- [x] T039 Implement shared image validation factory for JPG/JPEG/PNG/WebP max 2 MB (missing)
- [x] T040 Refactor `QuotaService::syncClassStatus` to update only the affected class status (partial)
- [x] T041 Add profile singleton protection tests and controller guards (partial)
- [x] T042 Run BB-02, BB-03, and BB-04 tests after MySQL is available and fix failures (partial)

## Phase 7: Convergence

- [ ] T043 CRITICAL Pindahkan lima berkas Pest Fitur 2 dari `tests/Feature/Feature2/` ke `database/tests/Feature/Feature2/` sesuai struktur rencana, pertahankan bootstrap Laravel dan isolasi MySQL, lalu buktikan seluruh tes BB-02/03/04 ditemukan dan berjalan dari lokasi yang diizinkan per Constitution I, FR-019, SC-014, T003 (contradicts)
- [ ] T044 CRITICAL Pulihkan skema 12 tabel aplikasi melalui migrasi Laravel dengan menangani `sessions` dan `password_reset_tokens` dari migrasi users, verifikasi ketergantungan dan perlindungan data sebelum penghapusan, lalu uji instalasi baru dan peningkatan skema per Constitution II, plan Phase 0 (contradicts)
- [ ] T045 CRITICAL Pastikan perubahan yang mengambil atau melepaskan kursi pada `PendaftaranSiswa` mengunci baris tahun terkait sebelum mutasi, memeriksa kapasitas saat mengambil kursi dan menyinkronkan status di transaksi yang sama. Uji dua koneksi memperebutkan kursi terakhir serta rollback per Constitution IV.7, FR-014, SC-007, T025 (partial)
- [ ] T046 CRITICAL Selaraskan `KepsekPolicy`, kebijakan admin dan Gate di `AppServiceProvider` agar hanya admin dapat mengelola CMS. Ganti pemeriksaan peran langsung di controller dengan otorisasi berbasis kebijakan dan uji keputusan kedua peran per Constitution Development Workflow 4, FR-007, T007 (contradicts)
- [ ] T047 CRITICAL Pindahkan pembuatan slug unik dari `BeritaAgendaController` serta aturan profil tunggal dan transaksi dari `ProfilSekolahController` ke service. Pertahankan perilaku slug duplikat, profil kosong dan profil ganda per Constitution Development Workflow 2, FR-001, FR-005, T014, T041 (contradicts)
- [ ] T048 CRITICAL Tambahkan tes Pest untuk render dashboard masing-masing peran, enam ringkasan kepsek dengan data dan saat kosong, akses melalui daftar admin, ketiadaan kontrol perubahan serta HTTP 403 pada upaya tulis. Jalankan kembali BB-02/03/04 di MySQL per Constitution VI, US1/AC6, US1/AC7, T038, T042 (missing)
- [ ] T049 CRITICAL Penuhi kewajiban pelaporan melalui integrasi formulir pendaftaran PDF satu halaman A4 dan unduhan laporan PDF serta Excel. Verifikasi format, jumlah halaman formulir dan hak akses dengan tes otomatis dalam batas direktori dan dependensi rencana per Constitution VI (missing)
- [x] T050 CRITICAL Perbaiki karakter tersisa di akhir `app/Http/Controllers/Kepsek/CmsSummaryController.php`, ganti pengurutan `fasilitas.urutan` dengan kolom yang tersedia dan gunakan `guru.pendidikan_terakhir`. Verifikasi lint dan render enam ringkasan di MySQL per FR-017, T038 (contradicts)
- [x] T051 CRITICAL Daftarkan enam rute GET ringkasan CMS kepsek di `routes/web.php`, arahkan akses kepsek ke daftar admin terkait ke ringkasan tanpa membuka profil lengkap dan ganti rute edit serta PUT profil kepsek yang mengacu ke controller yang tidak ada dengan penolakan 403 per US1/AC7, FR-007, FR-017, SC-002, T038 (missing)
- [x] T052 CRITICAL Perbaiki tautan tak terdaftar pada `admin/admin/dashboard.blade.php` dan `admin/kepsek/dashboard.blade.php`, tampilkan menu sesuai izin untuk enam konten dan tambahkan tautan `admin.quota.edit` per tahun pada daftar tahun ajaran per FR-016, FR-017, T015, T030 (contradicts)
- [x] T053 Batasi resource `gelombang` di `routes/web.php` pada index, edit dan update agar GET create tidak memanggil method yang tidak ada. Uji penolakan tambah dan hapus manual tanpa HTTP 500 serta keutuhan tiga gelombang per FR-010, US2/AC6, SC-011 (partial)
- [X] T054 Cegah `TahunAjaranSeeder` mengaktifkan tahun kedua atau menimpa kuota pilihan operator saat dijalankan ulang. Gunakan aturan layanan tahun ajaran dan kuota serta uji seeding ulang setelah aktivasi tahun lain dan perubahan kapasitas per FR-009, FR-012, FR-014, SC-003 (partial)
- [ ] T055 Lengkapi BB-02 dengan memuat ulang profil setelah perubahan serta daftar setelah pembaruan dan penghapusan untuk masing-masing dari lima jenis konten. Verifikasi satu entri pembanding tetap utuh pada setiap operasi per US1/AC9, SC-001, SC-010, T008, T009 (partial)
- [X] T056 Selaraskan `QuotaService::adjustQuota` dengan kontrak hasil `void` dan `QuotaBelowActiveException`. Tangani hanya exception tersebut di `QuotaController` dan `TahunAjaranService`, lalu perbarui tes untuk membaca ulang data serta memeriksa pesan batas bawah dan rollback per plan QuotaService API, FR-013, T027 (partial)

## Phase 8: Convergence

- [ ] T057 CRITICAL Tambahkan tautan `admin.quota.edit` per tahun pada `resources/views/admin/tahun-ajaran/index.blade.php` (kolom Tindakan) per FR-016, FR-017, T052 (partial)
- [ ] T058 CRITICAL Perbaiki tautan salah pada `admin/admin/dashboard.blade.php`: "Kelola Pembayaran" mengarah ke `admin.fasilitas.index` seharusnya rute pembayaran yang valid per FR-016, T015 (unrequested)





