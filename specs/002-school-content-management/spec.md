# Feature Specification: School Content Management & Quota Control

**Feature Branch**: `002-school-content-management`

**Created**: 2026-12-15

**Status**: Draft

**Input**: User description: "Bangun Fitur 2 yaitu pengelolaan konten sekolah pada 6 tabel CMS serta pengaturan tahun ajaran, gelombang pendaftaran, dan ubah kuota manual oleh Operator TU (memenuhi kebutuhan fungsional FR-02 hingga FR-07 serta skenario pengujian kotak hitam BB-02, BB-03, dan BB-04)."

## Clarifications

### Session 2026-12-15

- Q: Di mana status buka/tutup Kelas A dan B disimpan? → A: Tambahkan kolom boolean `kelas_a_buka` dan `kelas_b_buka` dengan nilai bawaan `true` pada `tahun_ajaran` melalui migrasi baru. Jumlah tabel tetap 12. QuotaService memperbarui status saat kursi habis atau kuota diubah manual.

- Q: Operasi apa yang diizinkan untuk profil sekolah? → A: Operator TU hanya dapat melihat dan mengubah satu profil sekolah. Untuk kurikulum dan materi, fasilitas, guru, berita dan agenda, serta prestasi siswa, Operator TU dapat menambah, melihat, mengubah, dan menghapus data.

- Q: Bagaimana gelombang dibuat saat Operator TU menambahkan tahun ajaran? → A: Sistem otomatis membuat tiga gelombang tertutup untuk Oktober–Desember, Januari–Maret, dan April–Juli. Operator TU hanya dapat mengubah rentang tanggal serta membuka atau menutup gelombang.

- Q: Kapan gelombang dapat menerima pendaftar? → A: Operator TU harus membuka gelombang secara manual dan tanggal saat ini harus berada dalam rentang jadwal, termasuk tanggal mulai dan selesai. Untuk mempercepat atau memperpanjang jadwal, Operator TU mengubah rentang tanggal terlebih dahulu.

- Q: Bolehkah jadwal gelombang dalam satu tahun ajaran beririsan? → A: Tidak. Gelombang berikutnya paling cepat dimulai sehari setelah gelombang sebelumnya selesai. Sistem menolak perubahan yang beririsan dan menampilkan pesan kesalahan yang jelas.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - School Content Management (CMS) (Priority: P1)

Operator TU (admin) dapat melihat dan mengubah profil tunggal sekolah. Operator TU dapat menambah, melihat, mengubah, dan menghapus kurikulum dan materi, fasilitas, guru, berita dan agenda, serta prestasi siswa. Kepala Sekolah (kepsek) hanya dapat melihat ringkasan.

**Why this priority**: Content management is the primary daily operational need for Operator TU. The school's public-facing information (profile, curriculum, facilities, teachers, news, achievements) must be kept current. This is the core CMS functionality.

**Independent Test**: Masuk sebagai Operator TU, ubah profil, lalu pastikan profil tetap satu dan tidak dapat ditambah atau dihapus. Uji keempat operasi pada masing-masing dari lima jenis konten lainnya. Pastikan Kepala Sekolah hanya dapat melihat ringkasan dan setiap upaya perubahan ditolak dengan HTTP 403.

**Acceptance Scenarios**:

1. **Given** an authenticated admin session, **When** accessing `/admin/profil-sekolah/edit`, **Then** the form displays current school data and allows updating all fields (name, NSM, NPSN, accreditation, address, vision, mission, history, phone, email, operating hours)
2. **Given** an authenticated admin session, **When** creating a new `kurikulum_materi` entry with category 'ekstrakurikuler', title, description, schedule/age, order, and active status, **Then** the record is saved and appears in the listing
3. **Given** an authenticated admin session, **When** uploading a photo for `fasilitas` or `guru`, **Then** the file is stored in local storage and the path is saved in the database
4. **Given** an authenticated admin session, **When** creating a `berita_agenda` with title "Pembukaan Pendaftaran", **Then** a unique slug is auto-generated (e.g., "pembukaan-pendaftaran") and the record saves with publish status
5. **Given** an authenticated admin session, **When** creating a `prestasi_siswa` entry with event name, level, rank, year, recipient name, description, and photo, **Then** the record is saved correctly
6. **Given** an authenticated kepsek session, **When** attempting to access any admin create/edit/delete route for the 6 CMS tables, **Then** HTTP 403 Forbidden is returned
7. **Given** an authenticated kepsek session, **When** accessing admin index/list views for the 6 CMS tables, **Then** read-only summary data is displayed
8. **Jika** satu profil sekolah tersedia, **ketika** Operator TU membuka halaman profil, **maka** hanya tindakan lihat dan ubah yang tersedia. Permintaan langsung untuk menambah atau menghapus profil ditolak dan profil tetap utuh.
9. **Untuk setiap** jenis konten selain profil, **ketika** Operator TU menambah, melihat, mengubah, lalu menghapus satu entri, **maka** setiap perubahan terlihat setelah halaman dimuat ulang dan entri lain tetap utuh.

---

### User Story 2 - Academic Year & Registration Wave Management (Priority: P1)

Operator TU menambahkan tahun ajaran, mengubah biaya pendaftaran, dan menentukan tahun aktif. Sistem menyiapkan tiga gelombang tertutup untuk setiap tahun ajaran baru. Operator TU dapat menyesuaikan tanggal dan membuka atau menutup setiap gelombang.

**Why this priority**: Academic year and wave configuration directly controls when and how students can register. This is the operational backbone of the PPDB process.

**Independent Test**: Tambahkan tahun ajaran baru dan periksa ketiga gelombang sebelum mengaktifkan tahun tersebut. Aktifkan tahun, ubah tanggal, buka lalu tutup satu gelombang. Muat ulang halaman dan pastikan perubahan tersimpan tanpa menambah gelombang atau mengubah dua gelombang lainnya.

**Acceptance Scenarios**:

1. **Ketika** Operator TU menyimpan tahun ajaran 2028/2029 dengan kuota A 30, kuota B 60, dan biaya Rp1.500.000, **maka** tahun tersebut dapat diaktifkan dan sudah memiliki tepat tiga gelombang tertutup. Gelombang 1 berlangsung 1 Oktober–31 Desember 2027, Gelombang 2 pada 1 Januari–31 Maret 2028, dan Gelombang 3 pada 1 April–31 Juli 2028.
2. **Given** an authenticated admin session, **When** setting `tahun_ajaran` "2028/2029" as active, **Then** only that year has `is_active = true` and previous active year becomes inactive
3. **Jika** tahun ajaran aktif, kelas masih memiliki kursi, dan Operator TU membuka Gelombang 1 untuk 1 Oktober–31 Desember 2027, **maka** gelombang menerima pendaftar pada 1 Oktober, 15 November, dan 31 Desember 2027 serta menolak pendaftar pada 30 September 2027 dan 1 Januari 2028.
4. **Jika** tanggal saat ini berada dalam jadwal, **ketika** Operator TU menutup gelombang, **maka** gelombang langsung berhenti menerima pendaftar. Membukanya kembali di dalam jadwal langsung mengizinkan pendaftaran selama tahun ajaran aktif dan kursi tersedia.
5. **Given** an authenticated kepsek session, **When** attempting to create/edit academic years or waves, **Then** HTTP 403 Forbidden is returned
6. **Ketika** Operator TU mencoba menambah atau menghapus gelombang secara manual, **maka** sistem menolak tindakan tersebut dan ketiga gelombang tetap utuh.
7. **Jika** gelombang berstatus buka tetapi hari ini di luar jadwal, **ketika** Operator TU memajukan tanggal mulai atau memperpanjang tanggal selesai hingga mencakup hari ini tanpa beririsan dengan gelombang lain, **maka** syarat jadwal langsung terpenuhi. Jika status manual tertutup, perubahan tanggal saja tidak membuka gelombang.
8. **Jika** Gelombang 1 berakhir pada 31 Desember 2027, **ketika** Operator TU mengubah awal Gelombang 2 menjadi 20 atau 31 Desember 2027, **maka** sistem mempertahankan jadwal lama dan menampilkan pesan seperti “Gelombang 1 berakhir pada 31 Desember 2027. Mulai Gelombang 2 paling cepat 1 Januari 2028.” Tanggal 1 dan 5 Januari 2028 diterima jika batas lainnya terpenuhi.
9. **Jika** Gelombang 3 dimulai pada 1 April 2028, **ketika** Operator TU memperpanjang Gelombang 2 hingga 1 April 2028, **maka** sistem menolak perubahan dan menjelaskan bahwa Gelombang 2 harus berakhir paling lambat 31 Maret 2028, sekalipun Gelombang 3 masih tertutup.

---

### User Story 3 - Manual Quota Management with QuotaService (Priority: P1)

Operator TU manually adjusts class quotas (Kelas A and Kelas B) via a centralized `QuotaService` that enforces business rules: new quota cannot be less than active registrations, and class open/close status syncs automatically based on seat availability.

**Why this priority**: Quota management is a critical operational control. The business rules prevent overbooking (quota below active students) and ensure automatic class status synchronization. This is a core business rule enforcement point.

**Independent Test**: Can be fully tested by seeding active registrations, calling QuotaService to adjust quotas up/down, verifying validation rejects quotas below active student count, and confirming class open/close status syncs correctly.

**Acceptance Scenarios**:

1. **Given** active academic year with Kelas A quota 25 and 20 active registrations (status 'terverifikasi' or 'diterima'), **When** admin reduces quota to 22 via QuotaService, **Then** change succeeds and 2 seats remain available
2. **Given** same scenario, **When** admin attempts to reduce quota to 15 (below 20 active), **Then** QuotaService rejects with clear error message "Kuota baru tidak boleh lebih kecil dari jumlah siswa aktif (20)"
3. **Given** Kelas A quota 25 with 25 active registrations (class full/closed), **When** admin increases quota to 30 via QuotaService, **Then** change succeeds and class automatically reopens for registration
4. **Given** Kelas A quota 30 with 25 active registrations, **When** admin reduces quota to 25 (equal to active), **Then** change succeeds and class automatically closes
5. **Given** any quota change attempt, **When** validation fails, **Then** no database changes occur and error message is returned to user
6. **Jika** Kelas B memiliki satu kursi tersisa dan Kelas A masih terbuka, **ketika** kursi terakhir B terisi, **maka** `kelas_b_buka` menjadi `false` dan `kelas_a_buka` tetap `true`. Saat Operator TU menambah satu kursi B, `kelas_b_buka` kembali `true`.

---

### Edge Cases

- What happens when admin tries to delete an academic year that has active registrations? (Should be blocked or cascade with warning)
- Satu hari yang dipakai dua gelombang sudah termasuk irisan. Perubahan Gelombang 2 harus memenuhi batas Gelombang 1 dan 3 sekaligus. Jadwal tahun ajaran lain tidak ikut dibandingkan.
- What happens when QuotaService is called concurrently for the same class? (Row-level locking required per Constitution IV.7)
- What happens when file upload for fasilitas/guru/berita_agenda/prestasi_siswa fails? (Proper error handling, no partial saves)
- What happens when slug auto-generation for berita_agenda produces a duplicate? (Append incrementing number)
- What happens when kepsek tries to access QuotaService functionality? (403 Forbidden)

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: `profil_sekolah` wajib berisi tepat satu profil. Hanya Operator TU yang dapat melihat profil lengkap dan mengubahnya. Sistem wajib menolak penambahan dan penghapusan profil, termasuk melalui permintaan langsung.
- **FR-002**: System MUST provide full CRUD for `kurikulum_materi` with category enum (kurikulum, program_harian, ekstrakurikuler) by admin role only
- **FR-003**: System MUST provide full CRUD for `fasilitas` with local file upload for photos by admin role only
- **FR-004**: System MUST provide full CRUD for `guru` with local file upload for photos by admin role only
- **FR-005**: System MUST provide full CRUD for `berita_agenda` with auto-generated unique slug from title, publish toggle, and local file upload for images by admin role only
- **FR-006**: System MUST provide full CRUD for `prestasi_siswa` with local file upload for photos by admin role only
- **FR-007**: System MUST restrict all write operations (create, update, delete) on the 6 CMS tables to admin role; kepsek role receives HTTP 403
- **FR-008**: System MUST allow admin to create, read, update `tahun_ajaran` (name, quotas, fee, active status)
- **FR-009**: System MUST enforce only one active `tahun_ajaran` at a time (setting new active deactivates previous)
- **FR-010**: Saat tahun ajaran baru disimpan, sistem wajib otomatis membuat tepat tiga gelombang dengan `status_buka` bernilai `false`. Untuk tahun ajaran yang dimulai pada tahun Y, Gelombang 1 berlangsung dari 1 Oktober hingga 31 Desember tahun Y−1, Gelombang 2 dari 1 Januari hingga 31 Maret tahun Y, dan Gelombang 3 dari 1 April hingga 31 Juli tahun Y. Operator TU dapat melihat gelombang dan hanya dapat mengubah tanggal mulai, tanggal selesai, serta status buka/tutup. Penambahan dan penghapusan manual dilarang.
- **FR-010a**: Gelombang hanya menerima pendaftar jika Operator TU menetapkan `status_buka = true` dan `tanggal_mulai ≤ tanggal saat ini ≤ tanggal_selesai`. Kedua tanggal batas termasuk dalam jadwal. Untuk menerima pendaftar lebih awal atau memperpanjang masa pendaftaran, Operator TU wajib menyesuaikan rentang tanggal terlebih dahulu.
- **FR-010b**: Dalam satu tahun ajaran, Gelombang 1, 2, dan 3 wajib berurutan tanpa irisan, terlepas dari status buka/tutup. Tanggal mulai gelombang berikutnya paling cepat satu hari setelah tanggal selesai gelombang sebelumnya. Jika batas ini dilanggar, sistem wajib menolak perubahan, mempertahankan jadwal lama, serta menjelaskan gelombang yang berbenturan dan batas tanggal yang diizinkan.
- **FR-011**: System MUST provide `QuotaService` class with method to adjust `kuota_kelas_a` and `kuota_kelas_b` on `tahun_ajaran`
- **FR-012**: QuotaService MUST validate new quota >= count of active registrations (status 'terverifikasi' or 'diterima', not soft-deleted) for the target class
- **FR-013**: QuotaService MUST reject quota reduction below active student count with clear error message
- **FR-014**: QuotaService wajib memperbarui `kelas_a_buka` atau `kelas_b_buka` untuk kelas dan tahun ajaran terkait setiap kali jumlah siswa aktif atau kuota berubah. Status bernilai `true` jika kuota melebihi jumlah siswa aktif dan `false` jika kursi habis. Perubahan satu kelas tidak mengubah status kelas lain, tahun ajaran, atau gelombang.
- **FR-015**: System MUST use database row-level locking (SELECT ... FOR UPDATE) on `tahun_ajaran` row during quota changes to prevent race conditions
- **FR-016**: System MUST provide admin UI in `resources/views/admin/` for all CMS management, academic year, waves, and quota adjustment
- **FR-017**: System MUST provide read-only summary views for kepsek role for all managed content
- **FR-018**: Pengujian otomatis wajib mencakup BB-02 (lihat dan ubah profil tunggal, penolakan tambah dan hapus profil, serta empat operasi pada lima jenis konten lainnya), BB-03 (tahun ajaran dan gelombang), dan BB-04 (validasi kuota dan sinkronisasi status kelas).
- **FR-019**: All code changes MUST be confined to `app/`, `database/`, `routes/`, and `resources/views/admin/` directories
- **FR-020**: System MUST NOT modify `resources/views/public/` directory

### Key Entities

- **ProfilSekolah**: Single-record school identity (name, NSM, NPSN, accreditation, address, vision, mission, history, phone, email, operating hours)
- **KurikulumMateri**: Content items with category (kurikulum/program_harian/ekstrakurikuler), title, description, schedule/age, display order, active status
- **Fasilitas**: School facilities with name, description, condition, photo path (local storage)
- **Guru**: Educators/staff with full name, position, last education, assigned class, display order, photo path (local storage)
- **BeritaAgenda**: News or events with type (berita/agenda), title, unique auto-slug, summary, content, event date, image path, publish status, author (user)
- **PrestasiSiswa**: Student achievements with event name, level, rank, year, recipient name, description, photo path
- **TahunAjaran**: Tahun ajaran dengan nama unik, kuota A dan B, biaya, serta status aktif (hanya satu tahun aktif). Migrasi baru menambahkan dua kolom boolean pada `tahun_ajaran`, yaitu `kelas_a_buka` dan `kelas_b_buka`, masing-masing dengan nilai bawaan `true`. Jumlah tabel tetap 12.
- **GelombangPpdb**: Setiap tahun ajaran memiliki tiga gelombang bernomor tetap 1, 2, dan 3, masing-masing dengan nama, rentang tanggal, dan status awal tertutup.
- **QuotaService**: Centralized service for quota adjustments with validation, locking, and class status synchronization

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: Setelah halaman dimuat ulang, Operator TU melihat tepat satu profil dengan perubahan terakhir dan hasil operasi tambah, lihat, ubah, serta hapus yang sesuai pada kelima jenis konten lainnya.
- **SC-002**: Kepsek receives HTTP 403 on all write attempts for 6 CMS tables; can view read-only summaries
- **SC-003**: Admin can create academic year, set active (only one active), update fee/quotas
- **SC-004**: Setiap tahun ajaran baru langsung memiliki tiga gelombang tertutup dengan tanggal sesuai FR-010. Perubahan tanggal dan status satu gelombang tetap terlihat setelah halaman dimuat ulang tanpa memengaruhi dua gelombang lainnya.
- **SC-005**: QuotaService rejects quota reduction below active student count with clear error message
- **SC-006**: Dalam BB-04, untuk masing-masing Kelas A dan B, kelas langsung tertutup ketika kursi terakhir terisi atau kuota diturunkan hingga sama dengan jumlah siswa aktif. Kelas kembali terbuka saat tersedia sedikitnya satu kursi. Setelah halaman dimuat ulang, status kedua kelas tetap sesuai dengan sisa kursi masing-masing.
- **SC-007**: Row-level locking prevents race conditions during concurrent quota adjustments
- **SC-008**: File uploads for fasilitas, guru, berita_agenda, prestasi_siswa store in local storage and paths saved
- **SC-009**: Auto-slug generation for berita_agenda produces unique slugs from titles
- **SC-010**: Seluruh skenario BB-02 lulus, termasuk lihat dan ubah profil, penolakan tambah dan hapus profil, serta empat operasi pada masing-masing dari lima jenis konten lainnya.
- **SC-011**: Seluruh skenario BB-03 lulus, termasuk pergantian tahun aktif, pembuatan otomatis tiga gelombang tertutup sesuai jadwal, perubahan tanggal, buka/tutup manual, dan penolakan tambah atau hapus manual. Untuk kedua status manual, uji sehari sebelum jadwal, hari pertama, pertengahan jadwal, hari terakhir, dan sehari sesudah jadwal. Seluruh 10 kombinasi harus sesuai FR-010a.
- **SC-011a**: Untuk pasangan Gelombang 1–2 dan 2–3, BB-03 wajib membuktikan bahwa irisan satu hari atau lebih ditolak dengan pesan yang jelas dan jadwal lama tetap utuh. Tanggal mulai pada hari berikutnya atau setelah jeda diterima sesuai FR-010b.
- **SC-012**: BB-04 test suite passes: QuotaService validation (reject below active, accept >= active) and class status sync verified
- **SC-013**: Zero modifications to `resources/views/public/` directory
- **SC-014**: All implementation code resides within `app/`, `database/`, `routes/`, `resources/views/admin/`

## Assumptions

- Target users: Operator TU (admin) for full management; Kepala Sekolah (kepsek) for read-only summaries
- File uploads use Laravel's local storage driver (storage/app/public) with symbolic link to public/storage
- Existing 12 tables from Feature 1 are in place; no new tables created in this feature
- Authentication and RoleMiddleware from Feature 1 are functional
- Only one academic year can be active at a time (enforced at application level)
- Wave numbers are fixed 1-3 per academic year
- Quota adjustments only by admin via QuotaService; no public API for quota changes
- Race condition handling uses MySQL InnoDB row-level locking (SELECT FOR UPDATE)
- Slug generation for berita_agenda uses Str::slug() with uniqueness check (append -1, -2, etc. if duplicate)
- Test framework: Pest PHP (consistent with Feature 1)
- PHP 8.2, Laravel 12, MySQL 8.0+ InnoDB (per Constitution)
