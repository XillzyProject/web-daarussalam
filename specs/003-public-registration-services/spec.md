# Feature Specification: Public Registration Services

**Feature Branch**: `003-public-registration-services`

**Created**: 2026-12-15

**Status**: Draft

**Input**: User description: "Bangun Fitur 3 yaitu layanan 5 rute publik, pendaftaran daring 4 tahap tanpa akun, validasi aturan penerimaan peserta didik baru RA Daarussalam, pembatasan jumlah permintaan, dan pengecekan status publik sesuai UU Nomor 27 Tahun 2022 tentang Pelindungan Data Pribadi (memenuhi kebutuhan fungsional FR-08, FR-09, dan FR-10 serta skenario pengujian kotak hitam BB-05, BB-06, BB-07, BB-08, dan BB-13)."

## Clarifications

### Session 2026-12-15

- Q: Apakah halaman tampilan publik sudah ada atau perlu dibuat halaman cadangan? → A: Jika `resources/views/public/` sudah ada tampilan dari rekan pengembang, gunakan yang ada. Jika belum, sediakan halaman HTML cadangan sederhana di `resources/views/public/` hanya untuk pengujian mandiri, tanpa mengubah susunan nama variabel yang dikirim dari controller.
- Q: Bagaimana format nomor pendaftaran unik? → A: Gunakan format `PPDB-YYYY-XXXXX` di mana `YYYY` adalah tahun dari `tahun_ajaran` aktif dan `XXXXX` adalah nomor urut 5 digit (auto-increment per tahun ajaran).
- Q: Apakah rate limiting berbeda untuk `/daftar` dan `/cek-status`? → A: Sama, gunakan throttle 30 permintaan per menit per IP untuk kedua rute tersebut.
- Q: Kapan status `is_active` pada `pendaftaran_siswa` menjadi NULL? → A: Saat `deleted_at` terisi (soft delete), `is_active` wajib di-set NULL melalui observer atau event. Ini memungkinkan NIK ganda untuk daftar ulang.
- Q: Apakah pembayaran diproses di Fitur 3? → A: Tidak. Fitur 3 hanya menyimpan pendaftaran dengan status `menunggu_verifikasi` dan `belum_dicek`. Kuota dipotong dan status berubah ke `terverifikasi` saat verifikasi pembayaran di Fitur 4.
- Q: Bagaimana rute `GET /cek-status/token/{no}` dilindungi mengingat nomor pendaftaran berurutan dan mudah ditebak? → A: Rute tetap publik sesuai kontrak Konstitusi III dan hanya menampilkan data tersamar, tetapi dikenai pembatasan jumlah permintaan 30 permintaan/menit per IP agar penebakan nomor tidak dapat dilakukan secara massal.
- Q: Apakah pernyataan persetujuan data pada tahap 3 disimpan? → A: Tidak disimpan di tabel tersendiri (batas 12 tabel, Konstitusi II). Persetujuan wajib dicentang dan divalidasi server, lalu dicatat hanya sebagai bagian dari jejak audit log aplikasi, bukan kolom baru.
- Q: Apakah pendaftaran yang sudah dihapus lunak masih dapat dilihat lewat cek status? → A: Tidak. Pendaftaran dengan `deleted_at` terisi (`is_active` NULL) dianggap ditarik dan selalu dijawab dengan pesan seragam "Data tidak ditemukan", baik lewat NIK+telepon maupun lewat token.
- Q: Apakah penghitung pembatasan permintaan dipisah per rute atau digabung per IP? → A: Digabung per alamat IP untuk semua rute publik yang dibatasi (kirim pendaftaran, cek status, rincian token) dengan satu anggaran 30 permintaan/menit.
- Q: Berapa jumlah saudara minimum yang sah? → A: Nol. Anak tunggal harus dapat mendaftar, sehingga `jumlah_saudara` minimum 0 (bukan 1).

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Public Home Page & Registration Eligibility (Priority: P1)

Calon peserta didik dan orang tua dapat melihat halaman beranda publik yang menampilkan informasi sekolah dan status pendaftaran. Sistem memvalidasi kelayakan pendaftaran (tahun ajaran aktif, gelombang buka, kuota tersedia) sebelum menampilkan formulir.

**Why this priority**: Public home page is the entry point. Registration eligibility gates all downstream registration flows.

**Independent Test**: Akses `/` tanpa login, pastikan data profil, kurikulum, fasilitas, guru, berita, prestasi, tahun ajaran aktif, gelombang berlangsung, dan kuota A/B terkirim. Akses `/daftar` saat tidak layak (tidak ada tahun aktif, gelombang tertutup, atau kuota penuh) → redirect dengan pesan jelas.

**Acceptance Scenarios**:

1. **Given** an active academic year with open wave and available seats, **When** accessing `GET /`, **Then** response includes `profil_sekolah`, active `kurikulum_materi`, `fasilitas`, `guru`, published `berita_agenda`, `prestasi_siswa`, active `tahun_ajaran`, current wave, and remaining quotas for both classes
2. **Given** no active academic year, **When** accessing `GET /daftar`, **Then** redirect to `/` with message "Tidak ada tahun ajaran aktif"
3. **Given** active academic year but no open wave, **When** accessing `GET /daftar`, **Then** redirect to `/` with message "Belum ada gelombang pendaftaran yang dibuka"
4. **Given** active academic year with open wave but both classes closed, **When** accessing `GET /daftar`, **Then** redirect to `/` with message "Kuota Kelas A dan Kelas B telah penuh"
5. **Given** active academic year with open wave and Kelas A open, **When** accessing `GET /daftar`, **Then** display 4-stage registration form with class selection (A/B)

---

### User Story 2 - Four-Stage Online Registration Without Account (Priority: P1)

Calon peserta didik mendaftar melalui 4 tahap tanpa membuat akun. Data disimpan dalam satu transaksi ke `pendaftaran_siswa` dan `orang_tua_siswa`.

**Why this priority**: Core public registration flow. Must be frictionless (no account) but strictly validated.

**Independent Test**: Submit valid 4-stage form → verify `pendaftaran_siswa` created with `status_pendaftaran=menunggu_verifikasi`, `status_berkas=belum_dicek`, `is_active=1`, unique `no_pendaftaran`. Verify `orang_tua_siswa` linked. Verify quota NOT reduced. Test phone normalization, age validation, NIK uniqueness.

**Acceptance Scenarios**:

1. **Given** eligible registration conditions, **When** user completes 4 stages with valid data, **Then** registration saved with unique `no_pendaftaran` (format `PPDB-YYYY-XXXXX`), `status_pendaftaran=menunggu_verifikasi`, `status_berkas=belum_dicek`, `is_active=1`, `jalur_daftar=online`, and `orang_tua_siswa` linked in same transaction
2. **Given** phone input `'0812 3456 7890` or `+6281234567890` or `6281234567890`, **When** form submitted, **Then** stored as `081234567890` (normalized in `prepareForValidation`)
3. **Given** child birth date 2020-08-15 (under 48 months as of 2024-07-01), **When** form submitted, **Then** rejected with message "Usia minimal 4 tahun per 1 Juli 2024"
4. **Given** child birth date 2017-06-15 (7 years old), **When** form submitted, **Then** accepted (no maximum age limit)
5. **Given** Kelas A closed (`kelas_a_buka=false`), Kelas B open, **When** user selects Kelas A, **Then** rejected with message "Kelas A sudah penuh"
6. **Given** active NIK already registered in another wave same academic year, **When** user submits same NIK, **Then** rejected with message "NIK anak sudah terdaftar pada tahun ajaran ini"
7. **Given** previously soft-deleted registration (deleted_at set, is_active=NULL) with same NIK, **When** user submits same NIK, **Then** accepted (re-registration allowed)
8. **Given** stage 3 review is shown, **When** user submits without accepting the data-consent statement, **Then** rejected (consent is mandatory)
9. **Given** registration is saved successfully, **When** stage 4 is displayed, **Then** it shows the unique `no_pendaftaran`, payment instructions, and document-submission guidance
10. **Given** any validation failure, **When** form submitted, **Then** no partial data saved (transaction rolled back)

---

### User Story 3 - Public Status Check with Data Masking (Priority: P1)

Orang tua memeriksa status pendaftaran menggunakan NIK 16 digit + 4 digit terakhir nomor telepon. Data sensitif disamarkan. Pesan error seragam untuk mencegah enumerasi NIK.

**Why this priority**: Legal requirement (UU 27/2022). Protects children's personal data.

**Independent Test**: POST `/cek-status` with valid NIK+phone → returns masked data. POST with invalid combination → uniform error "Data tidak ditemukan". GET `/cek-status/token/{no}` → masked detail view. Verify masking: NIK middle digits `XXXX`, phone partial `XXXX`, address truncated.

**Acceptance Scenarios**:

1. **Given** valid registration with NIK `3201234567890123` and phone `081234567890`, **When** POST `/cek-status` with NIK and last 4 digits `7890`, **Then** response shows masked NIK `3201XXXXXX0123`, masked phone `0812XXXX7890`, truncated address, status, class, wave, and payment info
2. **Given** invalid NIK or wrong last 4 digits, **When** POST `/cek-status`, **Then** returns uniform error "Data tidak ditemukan" (does not reveal if NIK exists)
3. **Given** valid `no_pendaftaran`, **When** GET `/cek-status/token/{no}`, **Then** displays masked detail view with same masking rules
4. **Given** a registration that has been soft-deleted (`deleted_at` set, `is_active` NULL), **When** status is checked by NIK+phone or by token, **Then** the same uniform "Data tidak ditemukan" message is returned (withdrawn registrations are never disclosed)
5. **Given** the token route receives more than 30 requests per minute from one IP address, **When** the next request arrives, **Then** HTTP 429 is returned instead of registration details

---

### User Story 4 - Rate Limiting for Public Routes (Priority: P1)

Sistem membatasi permintaan ke `/daftar` (POST) dan `/cek-status` (POST) per alamat IP untuk mencegah penyalahgunaan.

**Why this priority**: Security and UU 27/2022 compliance. Prevents brute force and enumeration attacks.

**Independent Test**: Send 31 requests to `/daftar` within 1 minute → 31st returns 429. Same for `/cek-status`. Verify limit resets after window.

**Acceptance Scenarios**:

1. **When** sending 31 public requests within 60 seconds from same IP address across `/daftar` (POST), `/cek-status` (POST), and `/cek-status/token/{no}` (GET) combined, **Then** the 31st request returns HTTP 429 with message "Terlalu banyak permintaan. Silakan coba lagi nanti."
2. **When** sending 31 POST requests to `/daftar` within 60 seconds from same IP, **Then** 31st request returns HTTP 429
3. **When** sending 31 POST requests to `/cek-status` within 60 seconds from same IP, **Then** 31st request returns HTTP 429
4. **When** sending 31 GET requests to `/cek-status/token/{no}` within 60 seconds from same IP, **Then** 31st request returns HTTP 429
5. **Given** rate limit exceeded, **When** waiting 61 seconds, **Then** next request succeeds (window reset)

---

### Edge Cases

- What happens when two simultaneous registrations use the same NIK? (Unique index + transaction prevents race condition)
- What if academic year becomes inactive during registration? (Check at form load and submit time)
- What if wave closes during registration? (Check `status_buka` and date range at submit time)
- What if class fills up during registration? (Check `kelas_a_buka`/`kelas_b_buka` at submit time)
- Phone normalization edge cases: `0812-3456-7890`, `0812 3456 7890`, `+6281234567890`, `6281234567890`, `'081234567890` → all become `081234567890`
- Address masking: show only kelurahan/kecamatan, hide RT/RW/detail
- NIK masking: keep first 4 and last 4 digits, mask middle 8 with `X`
- Soft-deleted registrations: never disclosed anywhere; always answered with "Data tidak ditemukan"
- Rate limit: one shared counter 30 requests/minute/IP across all public routes (rate limit + token-route 429 verified)

## Requirements *(mandatory)*

### Functional Requirements

- **FR-008**: System MUST provide 5 public routes (`GET /`, `GET /daftar`, `POST /daftar`, `POST /cek-status`, `GET /cek-status/token/{no}`) with exact signatures per Constitution III
- **FR-009**: System MUST implement four-stage online registration without account creation, saving to `pendaftaran_siswa` and `orang_tua_siswa` in single transaction with `status_pendaftaran=menunggu_verifikasi`, `status_berkas=belum_dicek`, `is_active=1`, `jalur_daftar=online`
- **FR-010**: System MUST enforce server-side validation: phone normalization in `prepareForValidation`, exactly 16 digits for NIK/KK, NIK uniqueness across waves per academic year (respecting soft-delete re-registration), minimum age 48 months as of July 1 reference date, no maximum age, class availability check
- **FR-011**: System MUST implement rate limiting: 30 requests/minute/IP shared across `POST /daftar`, `POST /cek-status`, and `GET /cek-status/token/{no}`, returning HTTP 429 when exceeded
- **FR-012**: System MUST mask personal data in status check responses: NIK (middle 8 digits), phone (middle digits), address (truncated to kelurahan/kecamatan); uniform error "Data tidak ditemukan" for invalid credentials
- **FR-013**: System MUST generate unique registration number format `PPDB-YYYY-XXXXX` (5-digit sequence per academic year)
- **FR-014**: System MUST NOT modify `resources/views/public/` if views exist; if missing, provide minimal fallback HTML in same directory with same variable names
- **FR-015**: All code changes MUST be confined to `app/`, `database/`, `routes/`, `resources/views/public/`, and test directories
- **FR-016**: System MUST provide automated tests covering BB-05, BB-06, BB-07, BB-08, BB-13
- **FR-017**: System MUST treat soft-deleted registrations as withdrawn: both the NIK+phone lookup and the token lookup return the uniform "Data tidak ditemukan" message and never expose their data
- **FR-018**: System MUST record consent acceptance from stage 3 without a new table: mandatory server-side validation plus an application audit log entry (no schema change, 12-table limit preserved)
- **FR-019**: `jumlah_saudara` MUST accept 0 as a valid value (only-child applicants can register)

### Key Entities

- **PublicHomeController**: Serves `GET /` with all public data
- **PublicRegistrationController**: Handles `GET /daftar` (eligibility + form), `POST /daftar` (validation + storage)
- **PublicStatusController**: Handles `POST /cek-status`, `GET /cek-status/token/{no}` with masking
- **StorePendaftaranRequest**: FormRequest with `prepareForValidation` for phone normalization, all validation rules
- **RegistrationNumberService**: Generates unique `no_pendaftaran` format `PPDB-YYYY-XXXXX`
- **MaskingService**: Centralized data masking for NIK, phone, address
- **PendaftaranSiswaObserver**: Sets `is_active=NULL` on soft delete to allow re-registration

### Success Criteria *(mandatory)*

#### Measurable Outcomes

- **SC-017**: `GET /` returns all required data (profil, kurikulum aktif, fasilitas, guru, berita published, prestasi, tahun ajaran aktif, gelombang berlangsung, sisa kuota A/B)
- **SC-018**: `GET /daftar` accessible only when: active tahun ajaran exists, at least one wave with `status_buka=true` and today within date range, at least one class open
- **SC-019**: `POST /daftar` creates registration with unique `no_pendaftaran`, correct initial statuses, linked orang tua, in transaction; quota unchanged
- **SC-020**: Phone normalization works for all formats (`'08`, spaces, hyphens, `+62`, `62` → `08`)
- **SC-021**: Age validation: rejects <48 months as of July 1, accepts any age ≥48 months
- **SC-022**: NIK validation: exactly 16 digits, rejects active duplicate across waves same year, allows re-registration after soft delete
- **SC-023**: Rate limiting: 30 req/min/IP shared across all three public routes (form submit, status check by NIK+phone, status detail by token) returns 429
- **SC-024**: Status check masks NIK (middle 8), phone (middle), address; uniform error "Data tidak ditemukan"
- **SC-025**: BB-05, BB-06, BB-07, BB-08, BB-13 test suites pass
- **SC-026**: Zero modifications to existing `resources/views/public/` if present; fallback views only if missing
- **SC-027**: All implementation code in `app/`, `database/`, `routes/`, `resources/views/public/`

## Assumptions

- Feature 1 (12 tables, auth, RBAC) and Feature 2 (CMS, academic years, waves, QuotaService) are complete and functional
- `tahun_ajaran` has `kelas_a_buka`, `kelas_b_buka` boolean columns with defaults `true`
- `gelombang_ppdb` has `status_buka`, `tanggal_mulai`, `tanggal_selesai`
- `pendaftaran_siswa` has composite unique index on `nik_anak`, `tahun_ajaran_id`, `is_active`
- `pendaftaran_siswa` uses soft deletes; `is_active` set NULL on delete via observer
- Reference date for age calculation: July 1 of the academic year start year (e.g., for 2027/2028 → July 1, 2027)
- Rate limit: shared counter 30 requests per minute per IP across all public routes (configurable via throttle middleware)
- Test framework: Pest PHP
- PHP 8.2, Laravel 12, MySQL 8.0+ InnoDB

## Acceptance Test Mapping

| Black-Box Scenario | User Story | Key Acceptance Criteria |
|---|---|---|
| BB-05 | US2 | Unique registration number, phone normalization |
| BB-06 | US2 | Age validation (reject <48 months, accept ≥48 months, class choice freedom) |
| BB-07 | US2 | 16-digit NIK/KK validation, active duplicate rejection, soft-delete re-registration |
| BB-08 | US3 | Status check with NIK+phone, data masking, uniform error |
| BB-13 | US4 | Rate limiting 429 on `/daftar` and `/cek-status` |

---

## Notes

- All checklist items to be completed before planning phase.
- No [NEEDS CLARIFICATION] markers remain — all requirements sufficiently detailed.
- Feature builds on Feature 1 (12 tables) and Feature 2 (academic year/wave/quota management).
- Five distinct user stories identified with clear independent testability.
- Success criteria are measurable and technology-agnostic.
- Constitution I (boundary), II (12 tables), III (public routes), IV (registration rules), V (UU 27/2022), VI (test-first) all respected.