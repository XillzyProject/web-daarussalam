---

description: "Task list — PPDB Admin Operations & Kepsek Reporting"
---

# Tasks: PPDB Admin Operations & Kepsek Reporting

**Input**: Design documents from `specs/004-ppdb-admin-operations/`

**Prerequisites**: `plan.md`, `spec.md`, `research.md`, `data-model.md`, `contracts/http-routes.md`, `quickstart.md`, `.specify/memory/constitution.md`

**Tests**: WAJIB. Konstitusi VI dan SC-009 meminta skenario BB-09..BB-12 tercakup otomatis, jadi setiap user story punya task test yang ditulis lebih dulu (harus MERAH sebelum implementasi).

**Organization**: task dikelompokkan per user story agar tiap cerita bisa diimplementasikan & diuji sendiri.

## Format: `[ID] [P?] [Story] Deskripsi dengan path file`

- **[P]**: boleh paralel (file berbeda, tanpa dependensi task lain yang belum selesai)
- **[Story]**: US1/US2/US3/US4 sesuai `spec.md`
- Semua path relatif dari root repo `C:/Users/User/OneDrive/Documents/web-daarussalam`

## Path Conventions

Proyek single-app Laravel: `app/`, `routes/`, `database/`, `resources/views/admin/`. Tidak ada `frontend/` atau `backend/` terpisah.

---

## Phase 1: Setup (Shared Infrastructure)

**Purpose**: menyiapkan skema & fondasi query yang dipakai semua cerita.

- [X] T001 Jalankan baseline `php vendor/bin/pest` dan catat hasilnya (harus hijau sebelum perubahan apa pun)
- [X] T002 Tambah kolom nullable `alasan_penolakan` (TEXT) pada `Schema::create('pendaftaran_siswa')` di `database/migrations/2026_12_14_000010_create_pendaftaran_siswa_table.php` **tanpa membuat file migrasi baru**, lalu tambahkan `'alasan_penolakan'` ke `$fillable` di `app/Models/PendaftaranSiswa.php` — batasan kolom: `data-model.md` → `pendaftaran_siswa.alasan_penolakan` (nullable; wajib hanya saat status `ditolak`)
- [X] T003 [P] Tambah `scopeFiltered(array $filters)` di `app/Models/PendaftaranSiswa.php` yang menangani `q` (nama_lengkap/no_pendaftaran/nik_anak), `status`, `status_berkas`, `gelombang_id`, `jalur_daftar`, `tahun_ajaran_id`, `kelas`; selalu mengabaikan baris terhapus — rujukan: `data-model.md` → `pendaftaran_siswa.status_pendaftaran`, `pendaftaran_siswa.status_berkas`, `pendaftaran_siswa.jalur_daftar`, `pendaftaran_siswa.gelombang_id`, `pendaftaran_siswa.deleted_at`

**Checkpoint**: kolom & query filter tersedia; belum ada rute/UI.

---

## Phase 2: Foundational (Blocking Prerequisites)

**Purpose**: otorisasi dua peran yang dipakai keempat cerita.

**⚠️ CRITICAL**: tidak ada user story yang boleh dimulai sebelum fase ini selesai.

- [X] T004 Tambah Gate `view-registrations` (admin **atau** kepsek), `update-registrations`, `delete-registrations` di `app/Providers/AppServiceProvider.php` yang memanggil `AdminPolicy::viewRegistrations/updateRegistrations/deleteRegistrations` dan `KepsekPolicy::viewRegistrations`; `KepsekPolicy` tetap tanpa method tulis agar Gate menolak (kontrak: `contracts/http-routes.md` bagian B)
- [X] T005 [P] Tambah tautan navigasi "Pendaftaran" + "Dasbor" sesuai peran (admin vs kepsek) di `resources/views/admin/layouts/app.blade.php`

**Checkpoint**: matriks Gate dapat diuji sebelum ada halaman.

---

## Phase 3: User Story 1 - Pendaftar Management & Offline Entry (Priority: P1) 🎯 MVP

**Goal**: Admin TU dapat mencari/menyaring daftar, melihat rincian, menambah pendaftaran luring, mengubah data, dan memindahkan kelas A↔B dengan kursi tersinkron.

**Independent Test**: login Admin TU → tambah pendaftar luring valid → cari & saring daftar → buka rincian → pindahkan kelas pendaftar yang menempati kursi → sisa kursi kelas asal & tujuan berubah benar; pindah ke kelas penuh ditolak tanpa perubahan data.

### Tests for User Story 1 ⚠️

> Tulis lebih dulu; jalankan `php vendor/bin/pest --group=bb09` dan pastikan MERAH.

- [X] T006 [US1] Buat `database/tests/Feature/Feature4/PendaftaranManagementTest.php` (`->group('bb09')`) mencakup skenario 1–6 US1: filter & pencarian, rincian memuat `orangTua`+`pembayaran`, input luring `jalur_daftar='offline'` dengan normalisasi `+62`, NIK ganda aktif ditolak, nomor `PPDB-YYYY-XXXXX`, pindah kelas menyesuaikan kursi, pindah ke kelas penuh gagal utuh — rujukan constraint: `data-model.md` → `pendaftaran_siswa.nik_anak`, `pendaftaran_siswa.jalur_daftar`, `pendaftaran_siswa.kelompok_belajar`, `orang_tua_siswa.no_hp_wa`

### Implementation for User Story 1

- [X] T007 [P] [US1] Buat `app/Http/Requests/Admin/StorePendaftaranAdminRequest.php` yang **extends** `StorePendaftaranRequest` (mewarisi normalisasi WA + messages), override `rules()` untuk `tahun_ajaran_id`, `gelombang_id`, tanggal acuan usia dari tahun ajaran terpilih, dan unik `nik_anak` per tahun ajaran terpilih; `jalur_daftar` tidak diterima dari input — rujukan: `data-model.md` → `pendaftaran_siswa.tahun_ajaran_id`, `pendaftaran_siswa.gelombang_id`, `pendaftaran_siswa.nik_anak`, `orang_tua_siswa.no_kk`, `orang_tua_siswa.nik_ayah`, `orang_tua_siswa.nik_ibu`, `orang_tua_siswa.no_hp_wa`
- [X] T008 [P] [US1] Buat `app/Http/Requests/Admin/UpdatePendaftaranRequest.php` (aturan sama tanpa field tahun ajaran/gelombang; unik NIK mengabaikan baris yang sedang diubah) — rujukan: `data-model.md` → `pendaftaran_siswa.nik_anak`, `pendaftaran_siswa.kelompok_belajar`
- [X] T009 [US1] Buat `app/Services/PendaftaranService.php` dengan `createOffline(array $data, int $userId)` (transaksi: nomor via `RegistrationNumberService`, simpan pendaftaran + `orang_tua_siswa`) dan `update(PendaftaranSiswa $pendaftaran, array $data)` (transaksi: tolak pindah ke kelas penuh dengan `QuotaService::remainingSeats()`, lalu `save()` agar hook model menyinkronkan kedua kelas) — rujukan keputusan: `research.md` → D1, D2
- [X] T010 [US1] Buat `app/Http/Controllers/Admin/PendaftaranController.php` method `index`, `show`, `create`, `store`, `edit`, `update` (tipis: `Gate::authorize(...)`, panggil service, kirim data ke view); `orangTua` & `pembayaran` di-eager-load di `show` dan `scopeFiltered`+`paginate(25)` di `index`
- [X] T011 [US1] Daftarkan rute baca (`admin.pendaftaran.index`, `.show`) di grup `prefix('admin')->middleware(['auth'])` dan rute tulis (`create/store/edit/update`) di grup `['auth','role:admin']` pada `routes/web.php` sesuai `contracts/http-routes.md` A.1/A.2
- [X] T012 [P] [US1] Buat `resources/views/admin/pendaftaran/index.blade.php`: tabel + form filter (q, status, status_berkas, gelombang, jalur, tahun ajaran) mempertahankan nilai filter, tombol aksi per baris
- [X] T013 [P] [US1] Buat `resources/views/admin/pendaftaran/show.blade.php`: data anak, data orang tua, ringkasan tagihan (`tahun_ajaran.total_biaya` − total `pembayaran_ppdb`), riwayat pembayaran
- [X] T014 [P] [US1] Buat `resources/views/admin/pendaftaran/create.blade.php`, `edit.blade.php`, dan partial `form.blade.php` (dipakai keduanya) — rujukan `data-model.md` → `pendaftaran_siswa.ukuran_seragam`, `pendaftaran_siswa.alamat_lengkap`, `orang_tua_siswa.penghasilan_ayah`, `orang_tua_siswa.penghasilan_ibu`
- [X] T015 [US1] Jalankan `php vendor/bin/pest --group=bb09` sampai HIJAU, lalu `php vendor/bin/pest` untuk memastikan tidak ada regresi

**Checkpoint**: US1 selesai & dapat didemokan sendiri (MVP).

---

## Phase 4: User Story 2 - Berkas & Payment Verification with Seat Locking (Priority: P1)

**Goal**: status berkas, pencatatan 3 tahap pembayaran, verifikasi `pembayaran_1` yang memotong kursi, dan penolakan pendaftar dengan alasan.

**Independent Test**: catat `pembayaran_1` Rp100.000 → verifikasi → kursi −1; catat `cicilan_2` → status & kursi tetap; kategori ganda ditolak; kelas penuh → verifikasi ditolak tanpa melebihi kuota; tolak pendaftar → kursi kembali & riwayat pembayaran utuh.

### Tests for User Story 2 ⚠️

- [X] T016 [US2] Buat `database/tests/Feature/Feature4/PembayaranVerificationTest.php` (`->group('bb10')`) mencakup skenario 1–8 US2 dan edge case kursi/kuota — rujukan constraint: `data-model.md` → `pembayaran_ppdb.kategori_pembayaran`, `pembayaran_ppdb.tahap_ke`, `pembayaran_ppdb.nominal`, `pembayaran_ppdb.tanggal_bayar`, `pembayaran_ppdb.metode_bayar`, `pendaftaran_siswa.status_berkas`, `pendaftaran_siswa.catatan_kekurangan`, `pendaftaran_siswa.status_pendaftaran`, `pendaftaran_siswa.alasan_penolakan`

### Implementation for User Story 2

- [X] T017 [P] [US2] Buat `app/Http/Requests/Admin/UpdateStatusBerkasRequest.php` (`status_berkas` enum, `catatan_kekurangan` wajib saat `kurang_berkas`) — rujukan: `data-model.md` → `pendaftaran_siswa.status_berkas`, `pendaftaran_siswa.catatan_kekurangan`
- [X] T018 [P] [US2] Buat `app/Http/Requests/Admin/StorePembayaranRequest.php` dengan `withValidator` yang membandingkan `nominal` terhadap `tahun_ajaran.total_biaya` dan `SUM(pembayaran_ppdb)` pendaftar (batas `cicilan_2` < sisa, `pelunasan` = sisa, tahap ke-4 mustahil) serta `tanggal_bayar` tidak di masa depan — rujukan: `data-model.md` bagian "Tahapan pembayaran", `pembayaran_ppdb.kategori_pembayaran`, `pembayaran_ppdb.nominal`, `pembayaran_ppdb.tanggal_bayar`
- [X] T019 [P] [US2] Buat `app/Http/Requests/Admin/RejectPendaftaranRequest.php` (`alasan_penolakan` wajib, 10..500 karakter) — rujukan: `data-model.md` → `pendaftaran_siswa.alasan_penolakan`
- [X] T020 [US2] Buat `app/Services/PembayaranService.php`: `record(PendaftaranSiswa $p, array $data, int $userId)` (turunkan `tahap_ke` dari kategori, simpan baris), `verify(PendaftaranSiswa $p, int $userId)` (`DB::transaction` → `QuotaService::takeSeat()` **sebelum** ubah status, lalu `status_pendaftaran='terverifikasi'` + `verified_by`), `sisaTagihan(PendaftaranSiswa $p)` — rujukan keputusan: `research.md` → D1, D3
- [X] T021 [US2] Tambah `PendaftaranService::reject(PendaftaranSiswa $p, string $alasan, int $userId)` di `app/Services/PendaftaranService.php`: set `status_pendaftaran='ditolak'` + `alasan_penolakan` dalam `DB::transaction`; kursi dilepas oleh hook `saved` model (jalur `syncSeats`, bukan pemanggilan `releaseSeat()` ganda — `research.md` D2)
- [X] T022 [US2] Buat `app/Http/Controllers/Admin/PembayaranController.php`: `store`, `verify` (tangkap `RuntimeException` kuota → `back()->withErrors`), `rekap`
- [X] T023 [US2] Tambah `updateBerkas` dan `reject` ke `app/Http/Controllers/Admin/PendaftaranController.php`
- [X] T024 [US2] Daftarkan rute `admin.pendaftaran.berkas`, `.pembayaran.store`, `.verifikasi`, `.tolak`, `admin.pembayaran.rekap` pada `routes/web.php` (grup tulis `role:admin`; rekap di grup baca `auth`) sesuai `contracts/http-routes.md`
- [X] T025 [P] [US2] Buat partial `resources/views/admin/pendaftaran/form-berkas.blade.php`, `form-pembayaran.blade.php`, `form-tolak.blade.php` (semua `@csrf`, tampilkan error validasi)
- [X] T026 [US2] Sisipkan ketiga partial + tombol "Verifikasi" ke `resources/views/admin/pendaftaran/show.blade.php` (hanya untuk admin; Kepsek tidak melihat tombol tulis — FR-015)
- [X] T027 [US2] Jalankan `php vendor/bin/pest --group=bb10` sampai HIJAU + suite penuh tanpa regresi

**Checkpoint**: US1 + US2 berfungsi; kursi tidak pernah melebihi kuota.

---

## Phase 5: User Story 3 - Soft Delete with Seat Release (Priority: P2)

**Goal**: hapus lunak melepas kursi, menyembunyikan pendaftar dari semua tampilan/ekspor, dan membebaskan NIK untuk daftar ulang.

**Independent Test**: verifikasi pendaftar sampai menempati kursi → hapus → `deleted_at` terisi, `is_active` NULL, sisa kursi +1, hilang dari daftar/pencarian, NIK sama bisa didaftarkan lagi, hapus kedua → "data tidak ditemukan".

### Tests for User Story 3 ⚠️

- [X] T028 [US3] Buat `database/tests/Feature/Feature4/SoftDeleteSeatReleaseTest.php` (`->group('bb11')`) mencakup skenario 1–4 US3 + edge case hapus ganda & hapus pendaftar tanpa pembayaran — rujukan constraint: `data-model.md` → `pendaftaran_siswa.is_active`, `pendaftaran_siswa.deleted_at`, `pendaftaran_siswa.nik_anak`

### Implementation for User Story 3

- [X] T029 [US3] Tambah `PendaftaranService::softDelete(PendaftaranSiswa $p)` (transaksi + `delete()`; hook model & observer mengisi `is_active = NULL` dan menyinkronkan kursi) serta `destroy` di `app/Http/Controllers/Admin/PendaftaranController.php` (404 bila sudah terhapus)
- [X] T030 [US3] Daftarkan rute `DELETE admin.pendaftaran.destroy` di grup `['auth','role:admin']` pada `routes/web.php`
- [X] T031 [US3] Tambah tombol hapus berkonfirmasi di `resources/views/admin/pendaftaran/index.blade.php` dan `show.blade.php` (tanpa tombol/opsi restore, tanpa filter tampil-terhapus)
- [X] T032 [US3] Jalankan `php vendor/bin/pest --group=bb11` sampai HIJAU + suite penuh

**Checkpoint**: penarikan pendaftar membuka kursi tanpa menghapus riwayat pembayaran.

---

## Phase 6: User Story 4 - Statistics Dashboard, Kepsek Access & Report Exports (Priority: P2)

**Goal**: dasbor 6 kelompok statistik untuk dua peran, akses baca Kepsek + satu aksi tulis `diterima`, ekspor PDF/Excel yang menghormati filter.

**Independent Test**: login Kepsek → dasbor, daftar, rincian, rekap, unduh laporan, setujui satu pendaftar `diterima`; semua aksi tulis lain 403; PDF formulir 1 halaman A4; PDF/Excel berisi baris sesuai filter.

### Tests for User Story 4 ⚠️

- [X] T033 [US4] Buat `database/tests/Feature/Feature4/ReportingDashboardAccessTest.php` (`->group('bb12')`) mencakup skenario 1–5 US4: 6 kelompok statistik & dua angka uang, ekspor sesuai filter, PDF formulir 1 halaman A4 (hitung `/Type /Page`), matriks 403 Kepsek, dan setujui `diterima` oleh Kepsek — rujukan constraint: `data-model.md` → `pendaftaran_siswa.status_pendaftaran`, `pendaftaran_siswa.kelompok_belajar`

### Implementation for User Story 4

- [X] T034 [P] [US4] Buat `app/Services/PpdbStatisticsService.php`: `forYear(TahunAjaran $year): array` berisi total pendaftar, per status, per gelombang, per kelas, `sisa_kursi` (via `QuotaService::remainingSeats`), `total_diterima`, `total_terverifikasi` — rujukan keputusan: `research.md` → D8
- [X] T035 [P] [US4] Buat `app/Http/Requests/Admin/ApprovePendaftaranRequest.php` (`kelompok_belajar` required `A|B`; tolak bila kursi kelas tujuan habis)
- [X] T036 [US4] Buat `app/Http/Controllers/Kepsek/PendaftaranApprovalController.php` + `PendaftaranService::approve(PendaftaranSiswa $p, string $kelas, int $userId)`: bila belum menempati kursi → `takeSeat()` sebelum update; bila sudah → jangan potong kursi lagi; isi `approved_by`; daftarkan `POST kepsek/pendaftaran/{pendaftaran}/setujui` di grup `['auth','role:kepsek']` — rujukan: `research.md` → D1, `data-model.md` → state machine
- [X] T037 [US4] Isi `app/Http/Controllers/Admin/DashboardController.php` dan `app/Http/Controllers/Kepsek/DashboardController.php` dengan `PpdbStatisticsService` (Kepsek: hanya baca)
- [X] T038 [P] [US4] Perbarui `resources/views/admin/admin/dashboard.blade.php` dan `resources/views/admin/kepsek/dashboard.blade.php`: kartu 6 kelompok statistik + dua angka uang berformat rupiah
- [X] T039 [US4] Perluas `app/Services/PdfExportService.php` dan `app/Services/ExcelExportService.php`: signature daftar menjadi `array $filters` (pakai `scopeFiltered`), tambah `generatePaymentRecap()`/`downloadPaymentRecap()`; PDF daftar tetap lanskap — rujukan keputusan: `research.md` → D6, D7
- [X] T040 [US4] Perbarui `app/Http/Controllers/Admin/ExportController.php`: normalisasi `Request` → `array $filters`, otorisasi dua method daftar menjadi `view-registrations`, tambah `paymentRecapPdf`/`paymentRecapExcel`; pindahkan rute ekspor daftar ke grup baca `['auth']` + tambah rute rekap pembayaran di `routes/web.php` sesuai `contracts/http-routes.md` A.1
- [X] T041 [P] [US4] Buat `resources/views/admin/exports/pembayaran-rekap.blade.php` (PDF) dan `resources/views/admin/pembayaran/rekap.blade.php` (tabel rekap + tombol ekspor)
- [X] T042 [US4] Tambah tombol ekspor PDF/Excel (membawa filter aktif) di `resources/views/admin/pendaftaran/index.blade.php`, tombol unduh formulir di `show.blade.php`, dan tombol "Setujui & tetapkan kelas" khusus Kepsek di `show.blade.php`
- [X] T043 [US4] Jalankan `php vendor/bin/pest --group=bb12` sampai HIJAU + suite penuh

**Checkpoint**: seluruh 4 cerita berfungsi; SC-001..SC-009 terpenuhi.

---

## Phase 7: Polish & Cross-Cutting Concerns

- [X] T044 [P] Jalankan `php -l` pada setiap file PHP baru/berubah di `app/`, `routes/`, `database/` (tidak ada formatter di composer.json)
- [X] T045 Jalankan `php artisan migrate:fresh --seed` lalu validasi langkah `quickstart.md` bagian 3 (11 langkah manual) dan pastikan 12 tabel tanpa file migrasi baru
- [X] T046 [P] Verifikasi batas workspace: `git status --short` hanya menyentuh `app/`, `database/`, `routes/`, `resources/views/admin/`, dan `routes/web.php` masih memuat 5 rute publik persis seperti semula
- [X] T047 Review akhir: pastikan tidak ada `if ($user->peran === …)` di controller (otorisasi lewat Gate), tidak ada query N+1 di daftar/rincian, dan pesan error berbahasa Indonesia

---

## Dependencies & Execution Order

### Phase Dependencies

- **Setup (Phase 1)**: tanpa dependensi — T002 harus selesai sebelum test apa pun yang menyentuh `alasan_penolakan`
- **Foundational (Phase 2)**: butuh Setup — MEMBLOKIR semua user story (T004)
- **US1 (Phase 3)**: butuh T001–T005; T009 butuh T007/T008; T010 butuh T009; T011 butuh T010; T012–T014 butuh T010
- **US2 (Phase 4)**: butuh Foundational; T020 butuh T018; T021/T023 butuh T009 (service & controller US1); T022 butuh T020; T026 butuh T013
- **US3 (Phase 5)**: butuh US1 (T009/T010); T031 butuh T012/T013
- **US4 (Phase 6)**: butuh US1 (daftar & rincian untuk ekspor); T036 butuh T009 (`takeSeat` ordering), T040 butuh T039
- **Polish (Phase 7)**: butuh semua cerita yang ingin dikirim

### User Story Dependencies

- **US1 (P1)**: mandiri setelah Fase 2 — MVP
- **US2 (P1)**: setelah Fase 2; memakai service/controller US1 tetapi skenario test-nya berdiri sendiri
- **US3 (P2)**: setelah Fase 2 + US1 (butuh daftar/rincian untuk membuktikan baris hilang)
- **US4 (P2)**: setelah Fase 2; ekspor daftar baru bermakna setelah US1 ada, approval butuh status `terverifikasi` dari US2

### Within Each User Story

- Test ditulis lebih dulu dan harus MERAH
- Request/Service sebelum Controller; Controller sebelum rute & view
- Jalankan `--group=bbNN` sebelum lanjut ke cerita berikutnya

### Parallel Opportunities

- T002 & T003 paralel (file berbeda: migrasi vs `app/Models/PendaftaranSiswa.php`)
- T004 & T005 [P] paralel (provider vs layout)
- T007, T008, T012, T013, T014 paralel (file berbeda)
- T017, T018, T019, T025 paralel
- T034, T035, T038, T041 paralel

---

## Parallel Example: User Story 1

```bash
# Request classes + view daftar/rincian bisa dibuat bersamaan:
Task: "T007 StorePendaftaranAdminRequest.php"
Task: "T008 UpdatePendaftaranRequest.php"
Task: "T012 resources/views/admin/pendaftaran/index.blade.php"
Task: "T013 resources/views/admin/pendaftaran/show.blade.php"
Task: "T014 create.blade.php + edit.blade.php + form.blade.php"
```

## Parallel Example: User Story 2

```bash
Task: "T017 UpdateStatusBerkasRequest.php"
Task: "T018 StorePembayaranRequest.php"
Task: "T019 RejectPendaftaranRequest.php"
Task: "T025 form-berkas/form-pembayaran/form-tolak partials"
```

---

## Implementation Strategy

### MVP First (User Story 1)

1. Selesaikan Phase 1 + Phase 2
2. Selesaikan Phase 3 (US1)
3. **STOP & VALIDASI**: `php vendor/bin/pest --group=bb09` hijau → demo daftar/rincian/input luring/pindah kelas
4. Lanjut US2 (inti keputusan penerimaan), lalu US3, lalu US4

### Incremental Delivery

1. Setup + Foundational → fondasi otorisasi siap
2. US1 → demo manajemen pendaftar (MVP)
3. US2 → demo verifikasi berkas/pembayaran + penguncian kursi
4. US3 → demo penarikan pendaftar & NIK bisa daftar ulang
5. US4 → demo dasbor, akses Kepsek, ekspor PDF/Excel
6. Polish → `migrate:fresh --seed` + validasi quickstart

---

## Notes

- [P] = file berbeda, tanpa dependensi
- Label [Story] menjaga keterlacakan FR/SC → task
- `migrate:fresh --seed` wajib sekali setelah T002 (kolom `alasan_penolakan`)
- FR-011/FR-016 menyebut `releaseSeat()`; mekanismenya dijalankan lewat hook `saved`/`deleted` `PendaftaranSiswa` → `QuotaService::syncSeats` (`research.md` D2) — perilaku yang diuji adalah jumlah kursi, bukan nama pemanggilan
- Rute publik (`/`, `/daftar`, `/cek-status`, `/cek-status/token/{no}`) tidak boleh berubah sama sekali


---

## Phase 8: Convergence

- [X] T048 Tambahkan agregat rekap status berkas (`belum_dicek`/`kurang_berkas`/`lengkap`) ke `PpdbStatisticsService::forYear()` sebagai key `per_status_berkas`, tampilkan sebagai kelompok statistik tersendiri di `resources/views/admin/partials/ppdb-stats.blade.php`, dan tambahkan assertion kelompok tersebut di `database/tests/Feature/Feature4/ReportingDashboardAccessTest.php` (group `bb12`) per FR-013 (partial)
- [X] T049 Catat waktu verifikasi: tambahkan kolom nullable `verified_at` pada `Schema::create('pendaftaran_siswa')` di `database/migrations/2026_12_14_000010_create_pendaftaran_siswa_table.php` dan `approved_at` pada migrasi yang sama, masukkan ke `$fillable`/`$casts` `app/Models/PendaftaranSiswa.php`, isi `verified_at` di `PembayaranService::verify()` serta `approved_at` di `PendaftaranService::approve()`, tampilkan kedua waktu itu di `resources/views/admin/pendaftaran/show.blade.php`, lalu jalankan `migrate:fresh --seed` dan tambah assertion di test `bb10`/`bb12` per FR-009 (partial)
- [X] T050 Tambahkan test ekspor kosong (tahun ajaran tanpa pendaftar/pembayaran) yang memastikan `generateRegistrationList()`/`generatePaymentRecap()` tetap menghasilkan PDF valid dan `.xlsx` valid di `database/tests/Feature/Feature4/ReportingDashboardAccessTest.php` (group `bb12`) per Edge Cases "ekspor kosong tetap valid" (partial)
