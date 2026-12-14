# Feature Specification: Database Foundation & Authentication

**Feature Branch**: `001-database-foundation-auth`

**Created**: 2026-12-14

**Status**: Draft

**Input**: User description: "Bangun Fitur 1 yaitu fondasi basis data MySQL berstandar bentuk normal ketiga, model relasi, pengisi data awal resmi RA Daarussalam, serta sistem masuk akun dan pemisahan peran pengguna (memenuhi kebutuhan fungsional FR-01 dan skenario pengujian kotak hitam BB-01).

Rincian yang wajib dibangun:
1. Batas tempat kerja: Perubahan hanya dilakukan pada direktori app/, database/, routes/, dan resources/views/admin/. Jangan mengubah direktori resources/views/public/.
2. Migrasi tepat 12 tabel MySQL berstandar bentuk normal ketiga:
   - users (id, nama, email unik, password, peran bernilai 'admin' atau 'kepsek', timestamps).
   - profil_sekolah (id, nama_sekolah, nsm, npsn, akreditasi, alamat, visi, misi, sejarah, no_telepon, email, jam_operasional, timestamps).
   - kurikulum_materi (id, kategori bernilai 'kurikulum', 'program_harian', atau 'ekstrakurikuler', judul, deskripsi, jadwal_atau_usia, urutan, is_active, timestamps).
   - fasilitas (id, nama_fasilitas, deskripsi, kondisi, foto_path, timestamps).
   - guru (id, nama_lengkap, jabatan, pendidikan_terakhir, tugas_kelas, urutan, foto_path, timestamps).
   - berita_agenda (id, jenis bernilai 'berita' atau 'agenda', judul, slug unik, ringkasan, isi_konten, tanggal_kegiatan, gambar_path, is_published, user_id kunci asing ke users, timestamps).
   - prestasi_siswa (id, nama_kegiatan, tingkat, peringkat, tahun, nama_peraih, deskripsi, foto_path, timestamps).
   - tahun_ajaran (id, nama_tahun unik, kuota_kelas_a bawaan 25, kuota_kelas_b bawaan 55, total_biaya bawaan 1300000, is_active, timestamps).
   - gelombang_ppdb (id, tahun_ajaran_id kunci asing ke tahun_ajaran, nama_gelombang, nomor_gelombang 1 sampai 3, tanggal_mulai, tanggal_selesai, status_buka boolean, timestamps).
   - pendaftaran_siswa (id, no_pendaftaran unik, tahun_ajaran_id kunci asing ke tahun_ajaran, gelombang_id kunci asing ke gelombang_ppdb, jalur_daftar bernilai 'online' atau 'offline', kelompok_belajar bernilai 'A' atau 'B', ukuran_seragam bernilai 'S', 'M', 'L', atau 'XL', nama_lengkap, nama_panggilan, nik_anak 16 karakter, no_akta_lahir, tempat_lahir, tanggal_lahir, jenis_kelamin, anak_ke, jumlah_saudara, alamat_lengkap, status_berkas bernilai 'belum_dicek', 'kurang_berkas', atau 'lengkap', catatan_kekurangan nullable, status_pendaftaran bernilai 'menunggu_verifikasi', 'terverifikasi', 'diterima', atau 'ditolak', verified_by kunci asing nullable ke users, approved_by kunci asing nullable ke users, is_active tinyint nullable bawaan 1, timestamps, deleted_at). Tambahkan indeks unik komposit UNIQUE(nik_anak, tahun_ajaran_id, is_active).
   - orang_tua_siswa (id, pendaftaran_id kunci asing unik ke pendaftaran_siswa dengan hapus berantai, no_kk 16 karakter, nama_ayah, nik_ayah 16 karakter, pekerjaan_ayah, penghasilan_ayah, nama_ibu, nik_ibu 16 karakter, pekerjaan_ibu, penghasilan_ibu, no_hp_wa, timestamps).
   - pembayaran_ppdb (id, pendaftaran_id kunci asing ke pendaftaran_siswa, user_id kunci asing ke users, kategori_pembayaran bernilai 'pembayaran_1', 'cicilan_2', atau 'pelunasan', tahap_ke 1 sampai 3, nominal, metode_bayar bernilai 'tunai' atau 'transfer', tanggal_bayar, catatan nullable, timestamps). Tambahkan indeks unik komposit UNIQUE(pendaftaran_id, kategori_pembayaran).
3. Seluruh 12 model Eloquent lengkap dengan relasi antar tabel dan fitur penghapusan lunak pada model PendaftaranSiswa.
4. Pengisi data awal resmi RA Daarussalam:
   - Profil sekolah: RA Daarussalam, NSM 101232010146, NPSN 69733124, Terakreditasi B, berlokasi di Bojonggede, Kabupaten Bogor.
   - 12 tenaga inti (Ketua Yayasan H. Jundan Jamal, Kepala Sekolah Ibu Nurasiah, Operator TU Ning Hajriawati, beserta 9 pendidik dan pembina pada 5 rombongan belajar yaitu Kelompok A dan Kelompok B1 sampai B4).
   - 4 ekstrakurikuler aktual (Drumband, Mewarnai, Tahfidz, dan Menari) serta 11 agenda kegiatan tahunan.
   - Tahun ajaran aktif 2027/2028 dengan kuota 25 kursi Kelas A dan 55 kursi Kelas B (total biaya Rp1.300.000) beserta 3 gelombang pendaftaran (Gelombang 1 Oktober–Desember, Gelombang 2 Januari–Maret, Gelombang 3 April–Juli).
   - Dua akun awal: akun Operator TU (peran 'admin') dan akun Kepala Sekolah (peran 'kepsek').
5. Sistem masuk dan keluar akun pengelola beserta perantara pembatas peran (RoleMiddleware) yang memisahkan rute khusus 'admin' dan rute khusus 'kepsek', disertai halaman dasbor awal sederhana untuk pengujian.
6. Pengujian fitur otomatis untuk skenario BB-01 yang memastikan masuk akun berhasil sesuai peran dan akun Operator TU ditolak dengan kode status 403 saat mencoba mengakses halaman pengesahan khusus Kepala Sekolah."

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Database Schema Foundation (Priority: P1)

Establish the complete MySQL database schema with 12 tables in Third Normal Form, including all foreign key relationships, indexes, and constraints as specified.

**Why this priority**: This is the foundational layer upon which all other features depend. Without the correct schema, no registration, payment, or reporting functionality can work.

**Independent Test**: Can be fully tested by running migrations and verifying all 12 tables exist with correct columns, foreign keys, unique constraints, and indexes via database inspection.

**Acceptance Scenarios**:

1. **Given** a fresh database, **When** migrations are run, **Then** all 12 tables (users, profil_sekolah, kurikulum_materi, fasilitas, guru, berita_agenda, prestasi_siswa, tahun_ajaran, gelombang_ppdb, pendaftaran_siswa, orang_tua_siswa, pembayaran_ppdb) exist with correct structure
2. **Given** the schema is created, **When** inspecting the pendaftaran_siswa table, **Then** it has a composite unique index on (nik_anak, tahun_ajaran_id, is_active)
3. **Given** the schema is created, **When** inspecting the pembayaran_ppdb table, **Then** it has a composite unique index on (pendaftaran_id, kategori_pembayaran)
4. **Given** the schema is created, **When** inspecting the orang_tua_siswa table, **Then** it has a unique foreign key to pendaftaran_siswa with cascade delete

---

### User Story 2 - Eloquent Models & Relationships (Priority: P1)

Provide complete Eloquent models for all 12 tables with proper relationships (hasOne, hasMany, belongsTo, belongsToMany) and soft delete support on PendaftaranSiswa.

**Why this priority**: Models are the primary interface for application code to interact with the database. Correct relationships ensure data integrity and enable expressive queries.

**Independent Test**: Can be fully tested by instantiating each model, verifying relationship methods return correct related models, and confirming soft delete behavior on PendaftaranSiswa.

**Acceptance Scenarios**:

1. **Given** a PendaftaranSiswa model instance, **When** calling the orangTua relationship, **Then** it returns the associated OrangTuaSiswa record
2. **Given** a PendaftaranSiswa model instance, **When** calling the pembayaran relationship, **Then** it returns a collection of associated PembayaranPpdb records
3. **Given** a TahunAjaran model instance, **When** calling the gelombang relationship, **Then** it returns associated GelombangPpdb records
4. **Given** a soft-deleted PendaftaranSiswa, **When** querying with default scope, **Then** it is excluded; **When** querying with withTrashed, **Then** it is included

---

### User Story 3 - Official Seed Data (Priority: P1)

Populate the database with official RA Daarussalam seed data including school profile, 12 core staff members, 4 extracurricular activities, 11 annual events, active academic year 2027/2028 with 3 registration waves, and 2 initial user accounts.

**Why this priority**: The system must be immediately usable with real data for testing and demonstration. Seed data represents the actual operational state of the school.

**Independent Test**: Can be fully tested by running seeders and verifying each data category exists with correct values in the database.

**Acceptance Scenarios**:

1. **Given** seeders are run, **When** checking profil_sekolah, **Then** it contains RA Daarussalam with NSM 101232010146, NPSN 69733124, Accreditation B, located in Bojonggede, Kabupaten Bogor
2. **Given** seeders are run, **When** checking guru table, **Then** 3 records exist (Ketua Yayasan H. Jundan Jamal, Kepala Sekolah Ibu Nurasiah, Operator TU Ning Hajriawati); remaining 9 educators deferred pending school data
3. **Given** seeders are run, **When** checking kurikulum_materi where kategori='ekstrakurikuler', **Then** 4 records exist: Drumband, Mewarnai, Tahfidz, Menari
4. **Given** seeders are run, **When** checking berita_agenda where jenis='agenda', **Then** 0 records exist (deferred pending school provides 11 agenda details)
5. **Given** seeders are run, **When** checking tahun_ajaran, **Then** active record 2027/2028 exists with kuota_kelas_a=25, kuota_kelas_b=55, total_biaya=1300000
6. **Given** seeders are run, **When** checking gelombang_ppdb for 2027/2028, **Then** 3 waves exist: Wave 1 (Oct-Dec), Wave 2 (Jan-Mar), Wave 3 (Apr-Jul)
7. **Given** seeders are run, **When** checking users, **Then** 0 accounts exist (deferred pending school provides official email/password for Operator TU and Kepala Sekolah)

---

### User Story 4 - Authentication & Role-Based Access Control (Priority: P1)

Implement login/logout functionality for admin users with role-based middleware separating 'admin' (Operator TU) and 'kepsek' (Principal) routes, plus a simple dashboard for testing.

**Why this priority**: Secure access control is required by law (UU 27/2022) and ensures operators can only perform authorized actions. The dashboard provides a verification point for testing.

**Independent Test**: Can be fully tested by logging in as each role, accessing allowed routes, attempting to access forbidden routes, and verifying 403 responses.

**Acceptance Scenarios**:

1. **Given** an Operator TU account, **When** logging in with correct credentials, **Then** access is granted and user is redirected to admin dashboard
2. **Given** a Kepala Sekolah account, **When** logging in with correct credentials, **Then** access is granted and user is redirected to kepsek dashboard
3. **Given** an authenticated Operator TU session, **When** accessing a route restricted to 'kepsek' role, **Then** HTTP 403 Forbidden is returned
4. **Given** an authenticated Kepala Sekolah session, **When** accessing a route restricted to 'admin' role, **Then** HTTP 403 Forbidden is returned
5. **Given** an unauthenticated request to any protected route, **When** accessing the route, **Then** user is redirected to login page
6. **Given** an authenticated session, **When** logging out, **Then** session is destroyed and user is redirected to login page

---

### User Story 5 - Automated Test Coverage for BB-01 (Priority: P1)

Create automated feature tests covering the BB-01 black-box scenario: successful login by role and Operator TU denied access (403) to Kepala Sekolah approval pages.

**Why this priority**: Test-first development is mandatory per constitution. BB-01 validates the core authentication and authorization boundary.

**Independent Test**: Can be fully tested by running the test suite and verifying all BB-01 assertions pass.

**Acceptance Scenarios**:

1. **Given** the test suite runs, **When** executing BB-01 login tests, **Then** both admin and kepsek login successfully with correct role detection
2. **Given** the test suite runs, **When** executing BB-01 authorization tests, **Then** admin user receives 403 when accessing kepsek-only routes

---

### Edge Cases

- What happens when a duplicate NIK anak registration is attempted for the same active academic year? (Blocked by composite unique index)
- What happens when a fourth payment is attempted for a registration? (Blocked by composite unique index on pembayaran_ppdb)
- What happens when seeding is run multiple times? (Should be idempotent or use updateOrCreate to avoid duplicates)
- What happens when a soft-deleted PendaftaranSiswa is restored? (Relationships to orang_tua_siswa and pembayaran_ppdb should remain intact)
- What happens when a user attempts to access admin/kepsek routes without authentication? (Redirected to login)
- What happens when session expires during an authenticated action? (Redirected to login with intended URL preserved)

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: System MUST provide exactly 12 MySQL database tables in Third Normal Form as specified
- **FR-002**: System MUST enforce all foreign key relationships between tables as specified
- **FR-003**: System MUST enforce composite unique constraint on pendaftaran_siswa (nik_anak, tahun_ajaran_id, is_active)
- **FR-004**: System MUST enforce composite unique constraint on pembayaran_ppdb (pendaftaran_id, kategori_pembayaran)
- **FR-005**: System MUST enforce unique foreign key with cascade delete from orang_tua_siswa to pendaftaran_siswa
- **FR-006**: System MUST provide Eloquent models for all 12 tables with correct relationship definitions
- **FR-007**: System MUST implement soft deletes on the PendaftaranSiswa model
- **FR-008**: System MUST seed school profile with official RA Daarussalam data (NSM, NPSN, accreditation, location)
- **FR-009**: System MUST seed 3 core staff members (Ketua Yayasan, Kepala Sekolah, Operator TU); remaining 9 educators deferred until school provides complete list with group assignments
- **FR-010**: System MUST seed 4 active extracurricular activities (Drumband, Mewarnai, Tahfidz, Menari)
- **FR-011**: System MUST seed 11 annual agenda events; deferred until school provides complete list (title, date, summary)
- **FR-012**: System MUST seed active academic year 2027/2028 with quotas (Kelas A: 25, Kelas B: 55) and total fee Rp1,300,000
- **FR-013**: System MUST seed 3 registration waves for 2027/2028 with correct date ranges
- **FR-014**: System MUST create initial Operator TU account with role 'admin'; deferred until school provides official email and password
- **FR-015**: System MUST create initial Kepala Sekolah account with role 'kepsek'; deferred until school provides official email and password
- **FR-016**: System MUST provide login functionality for admin users
- **FR-017**: System MUST provide logout functionality that destroys the session
- **FR-018**: System MUST implement RoleMiddleware restricting routes by 'admin' or 'kepsek' role
- **FR-019**: System MUST return HTTP 403 when authenticated user accesses route not permitted for their role
- **FR-020**: System MUST redirect unauthenticated users to login page for protected routes
- **FR-021**: System MUST provide a simple dashboard page for each role for testing purposes
- **FR-022**: System MUST include automated feature tests covering BB-01 scenario (login by role + 403 on forbidden access)
- **FR-023**: All code changes MUST be confined to app/, database/, routes/, and resources/views/admin/ directories
- **FR-024**: System MUST NOT modify resources/views/public/ directory

### Key Entities

- **User**: Administrator account with name, unique email, hashed password, role (admin/kepsek)
- **ProfilSekolah**: Single record containing school identity (name, NSM, NPSN, accreditation, address, vision, mission, history, phone, email, operating hours)
- **KurikulumMateri**: Curriculum, daily program, or extracurricular content with category, title, description, schedule/age, ordering, active status
- **Fasilitas**: School facility with name, description, condition, photo path
- **Guru**: Educator/staff with full name, position, education, assigned class, ordering, photo path
- **BeritaAgenda**: News or event with type, title, unique slug, summary, content, event date, image, publish status, author (user)
- **PrestasiSiswa**: Student achievement with event name, level, rank, year, recipient name, description, photo path
- **TahunAjaran**: Academic year with unique name, class A/B quotas, total fee, active status
- **GelombangPpdb**: Registration wave belonging to an academic year with name, wave number (1-3), start/end dates, open status
- **PendaftaranSiswa**: Student registration with unique registration number, academic year, wave, path (online/offline), learning group (A/B), uniform size, personal details (name, nickname, 16-digit NIK, birth certificate, birth place/date, gender, birth order, siblings, address), document status, shortage notes, registration status, verified/approved by users, active flag, soft delete support
- **OrangTuaSiswa**: Parent/guardian info linked 1:1 to registration with 16-digit family card number, father/mother names/NIKs/occupations/incomes, WhatsApp phone
- **PembayaranPpdb**: Payment record linked to registration and user with category (payment_1/cicilan_2/pelunasan), installment number (1-3), amount, method (cash/transfer), date, notes

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: All 12 migrations execute successfully on a fresh database within 30 seconds
- **SC-002**: Database schema inspection confirms all 12 tables, columns, foreign keys, and composite unique indexes match specification
- **SC-003**: All 12 Eloquent models instantiate without error and relationship methods return correct related types
- **SC-004**: Soft delete on PendaftaranSiswa hides records from default queries but retains data and relationships
- **SC-005**: Seeders populate database with immediate data (1 school profile, 3 core staff, 4 extracurriculars, 1 academic year, 3 waves) within 10 seconds; deferred data (9 educators, 11 agenda, 2 user accounts) seeded separately when school provides details
- **SC-006**: Operator TU (admin) logs in successfully and accesses admin dashboard
- **SC-007**: Kepala Sekolah (kepsek) logs in successfully and accesses kepsek dashboard
- **SC-008**: Authenticated admin user receives HTTP 403 when accessing kepsek-only routes
- **SC-009**: Authenticated kepsek user receives HTTP 403 when accessing admin-only routes
- **SC-010**: Unauthenticated requests to protected routes redirect to login page
- **SC-011**: Logout destroys session and redirects to login page
- **SC-012**: BB-01 automated test suite passes 100% (minimum 4 assertions: 2 login success, 2 forbidden access)
- **SC-013**: Zero modifications to resources/views/public/ directory
- **SC-014**: All implementation code resides within app/, database/, routes/, resources/views/admin/

## Clarifications

### Session 2026-12-14

- Q: Apa alamat email dan password pasti untuk akun Operator TU (admin) dan Kepala Sekolah (kepsek)? → A: Sekolah akan menyediakan kredensial asli; seeding akun users ditunda hingga kredensial resmi tersedia
- Q: Bagaimana pengisian 9 pendidik tambahan di tabel guru? → A: Tunda seeding tabel guru hingga sekolah menyediakan daftar lengkap 9 pendidik dan penugasan kelompok (A, B1–B4)
- Q: Bagaimana pengisian 11 agenda kegiatan tahunan di berita_agenda? → A: Tunda seeding agenda hingga sekolah menyediakan daftar lengkap 11 kegiatan (judul, tanggal, ringkasan)

## Assumptions

- Target users: Operator TU (admin) and Kepala Sekolah (kepsek) — no public user accounts in this feature
- Database: MySQL 8.0+ with InnoDB engine (supports foreign keys, composite indexes, soft deletes)
- Laravel 12 with PHP 8.2 as specified in constitution
- Authentication uses Laravel's built-in session-based auth (no OAuth, SSO, or API tokens)
- Password hashing uses Laravel's default bcrypt/argon2
- Seed data is idempotent (safe to run multiple times via updateOrCreate or similar)
- Role values are strictly 'admin' or 'kepsek' — no additional roles in this feature
- Dashboard pages are minimal (welcome text, role indicator, logout link) for testing only
- Test framework: Pest (preferred) or PHPUnit with Laravel's testing utilities
- Wave dates: Gelombang 1 = Oct 1 - Dec 31, Gelombang 2 = Jan 1 - Mar 31, Gelombang 3 = Apr 1 - Jul 31 of the academic year
- Academic year 2027/2028 runs from July 2027 to June 2028 (Indonesian school calendar)
- **Seed data for guru (9 pendidik), berita_agenda jenis 'agenda' (11 agenda), dan users (2 akun awal) ditunda hingga sekolah menyediakan data lengkap**; seeding profil_sekolah, kurikulum_materi (ekstrakurikuler), tahun_ajaran, gelombang_ppdb dilaksanakan segera