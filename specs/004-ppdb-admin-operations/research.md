# Phase 0 — Research: PPDB Admin Operations

**Feature**: `004-ppdb-admin-operations` | **Date**: 2026-12-16

Tidak ada `NEEDS CLARIFICATION` tersisa di Technical Context: seluruh ambiguitas bisnis sudah diselesaikan pada `/speckit-clarify` (5 klarifikasi, `spec.md` → `## Clarifications`). Riset di bawah memutuskan **cara** memakai ulang kode yang sudah ada, bukan memilih teknologi baru.

---

## D1. Urutan alokasi kursi saat verifikasi `pembayaran_1`

- **Decision**: `QuotaService::takeSeat()` dipanggil **sebelum** kolom `status_pendaftaran` diubah, keduanya di dalam satu `DB::transaction()` di `PembayaranService::verify()`.
- **Rationale**: `takeSeat()` menghitung pemakaian dengan `countActiveStudents()` (query `COUNT`, bukan kolom penghitung). Bila status diubah lebih dulu, baris pendaftar baru ikut terhitung sehingga `takeSeat()` melempar `RuntimeException` saat sisa kursi tepat 1 — pendaftar ke-25/55 akan selalu gagal. Memanggil lebih dulu membuat `takeSeat()` menilai kondisi sebelum perubahan; perubahan status setelahnya memicu hook `saved` model yang menyinkronkan flag `kuota_*_tersedia` lewat `syncSeats()`.
- **Alternatives considered**:
  - Tambah kolom penghitung kursi → dilarang Konstitusi II (tanpa perubahan skema).
  - `lockForUpdate()` manual di service → menduplikasi logika yang sudah ada di `QuotaService`.
  - Ubah `takeSeat()` agar menerima parameter "abaikan baris X" → mengubah kontrak service yang dipakai Fitur 2/3.

## D2. Pelepasan kursi pada hapus lunak & tolak pendaftaran

- **Decision**: Tidak memanggil `releaseSeat()` eksplisit. Cukup `$pendaftaran->delete()` (soft delete) atau `update(['status_pendaftaran' => 'ditolak'])` di dalam `DB::transaction()`; hook model yang sudah ada menangani pelepasan.
- **Rationale**: `PendaftaranSiswa::booted()` sudah memasang `saved` (bandingkan `getRawOriginal()` vs `getAttributes()`, hitung `seat()`) dan `deleted` (panggil `syncSeats()`), sementara `PendaftaranSiswaObserver` mengisi `is_active = NULL` saat soft delete. Memanggil `releaseSeat()` tambahan akan menghitung ulang dua kali pada transaksi yang sama dan berpotensi menurunkan flag `kuota_*_tersedia` secara keliru bila status belum berubah.
- **Alternatives considered**: memanggil `releaseSeat()` lalu `delete()` → sinkronisasi ganda; mematikan hook dan mengelola manual → memecah satu sumber kebenaran.
- **Catatan**: `releaseSeat()` tetap dipakai apa adanya (tidak diubah) sebagai API publik `QuotaService`, mis. dipakai test/operasi manual.

## D3. Status pembayaran tanpa kolom baru

- **Decision**: Verifikasi pembayaran direpresentasikan oleh `status_pendaftaran = 'terverifikasi'` (kolom yang sudah ada) plus `verified_by`; tiga tahap pembayaran disimpan di `pembayaran_ppdb` dengan `kategori_pembayaran` + `tahap_ke` unik gabungan.
- **Rationale**: Tabel `pembayaran_ppdb` tidak punya kolom status dan Konstitusi II melarang penambahan kolom di luar migrasi/tabel. Klarifikasi C menetapkan hanya `pembayaran_1` yang punya langkah verifikasi.
- **Alternatives considered**: kolom `status_verifikasi` baru → butuh perubahan skema; tabel `verifikasi_pembayaran` baru → melanggar batas 12 tabel.

## D4. Alasan penolakan pada kolom baru di migrasi yang sudah ada

- **Decision**: Tambahkan satu kolom nullable `alasan_penolakan` (TEXT) ke `database/migrations/2026_12_14_000010_create_pendaftaran_siswa_table.php` — tidak membuat file migrasi baru.
- **Rationale**: FR-016 mewajibkan alasan penolakan tersimpan dan tampil di rincian. Kolom `catatan_kekurangan` sudah dipakai untuk kekurangan berkas; memakainya ulang membuat alasan penolakan tertimpa saat Admin memperbarui status berkas (kehilangan data). Konstitusi II mengizinkan perubahan skema **di dalam migrasi**; larangan hanya untuk tabel tambahan dan migrasi di luar mekanisme.
- **Alternatives considered**: pakai ulang `catatan_kekurangan` (risiko timpa data), simpan di `pembayaran_ppdb.catatan` (salah domain), tabel riwayat baru (dilarang).
- **Konsekuensi**: `php artisan migrate:fresh --seed` dijalankan saat implementasi; tidak ada data produksi pada branch ini.

## D5. Otorisasi: satu grup rute `auth` + Gate, bukan duplikasi controller/view

- **Decision**: Rute baca (`index`, `show`, ekspor) berada di grup `prefix('admin')` dengan middleware `['auth']` saja dan otorisasi lewat Gate `view-registrations` (admin **atau** kepsek). Rute tulis tetap di grup `['auth','role:admin']` (Gate `update-registrations`, `verify-registrations`, `manage-payments`, `delete-registrations`). Persetujuan `diterima` di grup `['auth','role:kepsek']` dengan Gate `approve-registrations` yang sudah ada.
- **Rationale**: Satu set controller + satu set view dipakai dua peran; duplikasi controller "Kepsek\PendaftaranController" akan menyalin seluruh logika tampilan. `role:admin` di middleware akan memblokir Kepsek dari halaman baca sehingga grup baca harus terpisah dari grup tulis.
- **Alternatives considered**: `role:admin,kepsek` (butuh mengubah `RoleMiddleware` dan tetap tidak membedakan tulis/baca), `Gate::before` bypass (melemahkan RBAC), menyalin view ke `kepsek/` (duplikasi).
- **Konsekuensi**: `AdminPolicy` mendapat `viewRegistrations()`, `updateRegistrations()`, `deleteRegistrations()`; `KepsekPolicy` mendapat `viewRegistrations()` (true) dan **tidak** mendapat method tulis sehingga Gate menolak. `ExportController` mengubah otorisasi dari `manage-academic-years` → `view-registrations` (hanya-baca, kini boleh Kepsek) dan pindah ke grup `auth` bersama rute baca pendaftaran.

## D6. Pemakaian ulang ekspor PDF/Excel

- **Decision**: Perluas signature yang ada dengan parameter filter asosiatif opsional, tanpa mengubah pemanggil lama: `PdfExportService::generateRegistrationList(TahunAjaran $tahunAjaran, array $filters = [])` (menggantikan dua parameter `?string $kelas, ?string $status`, dengan `$filters['kelas']`, `$filters['status']`, `$filters['gelombang_id']`, `$filters['jalur_daftar']`, `$filters['status_berkas']`, `$filters['q']`), dan method baru `generatePaymentRecap()`/`downloadPaymentRecap()` di kedua service.
- **Rationale**: Filter baru (gelombang, jalur, status berkas, pencarian) tidak bisa ditampung dua parameter lama. Mengganti ke array filter lebih kecil daripada menambah empat parameter posisional, dan satu sumber query dipakai bersama daftar layar + ekspor (tidak ada duplikasi `where`).
- **Alternatives considered**: parameter posisional tambahan (panjang, mudah tertukar), query builder terpisah per ekspor (duplikasi), paket ekspor baru (dependency tak perlu — `phpoffice/phpspreadsheet` dan `dompdf` sudah terpasang).
- **Konsekuensi**: `ExportController` menormalkan `Request` → `array $filters`; tidak ada test lama yang memanggil signature ini (diverifikasi: 0 hasil grep `downloadRegistrationList|registrationListPdf` di `database/tests`).

## D7. Filter daftar yang dipakai bersama layar dan ekspor

- **Decision**: Satu query scope di `PendaftaranSiswa` (`scopeFiltered(array $filters)`) dipakai `PendaftaranController::index`, `PdfExportService`, dan `ExcelExportService`.
- **Rationale**: Menjamin baris PDF/Excel identik dengan yang tampil di layar (SC-008) dan mencegah dua implementasi filter yang menyimpang. `scopeActive()` yang sudah ada tetap dipakai untuk mengabaikan `deleted_at`.
- **Alternatives considered**: filter di service ekspor saja (risiko berbeda hasil), filter di controller lalu dioper sebagai `Collection` ke service (memuat semua baris ke memori, bukan agregat SQL).

## D8. Agregat dasbor

- **Decision**: `PpdbStatisticsService` mengembalikan satu array: `total_pendaftar`, `per_status` (4 status), `per_gelombang`, `per_kelas`, `sisa_kursi` (dari `QuotaService::remainingSeats()`), `total_diterima` (SUM semua `pembayaran_ppdb` tahun ajaran aktif), `total_terverifikasi` (SUM untuk pendaftar `terverifikasi`/`diterima`).
- **Rationale**: Klarifikasi C-Q4 meminta dua angka uang; `QuotaService` sudah jadi sumber kebenaran kursi sehingga tidak dihitung ulang dengan `COUNT` manual. Semua agregat memakai `selectRaw`/`groupBy` sehingga jumlah query tetap (≤8) walau baris bertambah.
- **Alternatives considered**: hitung di Blade (logika di view, dilarang Konstitusi I), satu query UNION (lebih rumit tanpa manfaat pada skala 500 baris).

## D9. Strategi pengujian BB-09..BB-12

- **Decision**: Empat file Pest di `database/tests/Feature/Feature4/`, masing-masing `->group('bb09'..'bb12')`, mengikuti pola `database/tests/Feature/Feature2/QuotaServiceTest.php` (`uses(TestCase::class, RefreshDatabase::class)`, factory, `expect()`).
- **Rationale**: Konvensi repo sudah memakai `database/tests/Feature/FeatureN/` + group `bbNN`, dan `phpunit.xml` sudah memasukkan `database/tests` ke suite Feature; menaruh test di tempat lain akan menyimpang dari pola.
- **Alternatives considered**: `tests/Feature/` (di luar folder fitur), PHPUnit class-based (bukan konvensi repo).
- **Cakupan**: BB-09 (input luring + validasi + NIK ganda), BB-10 (catat/verifikasi pembayaran + kuota terkunci + tolak tahap ke-4), BB-11 (hapus lunak melepas kursi + NIK bisa daftar ulang), BB-12 (hak Kepsek: baca boleh, tulis 403, setujui boleh; ekspor PDF/Excel dengan filter; PDF formulir 1 halaman).

---

## Ringkasan keputusan yang memengaruhi `tasks.md`

| # | Keputusan | Artefak yang tersentuh |
|---|---|---|
| D1 | `takeSeat()` sebelum ubah status, satu transaksi | `PembayaranService` |
| D2 | Kursi dilepas lewat hook model, tanpa `releaseSeat()` eksplisit | `PendaftaranService` |
| D3 | Verifikasi = perubahan `status_pendaftaran` | `PembayaranService`, view rincian |
| D4 | Kolom `alasan_penolakan` di migrasi existing | migrasi `000010`, form tolak |
| D5 | Grup baca `auth` + Gate, grup tulis `role:admin`, setujui `role:kepsek` | `routes/web.php`, `AppServiceProvider`, kedua Policy |
| D6 | Signature ekspor → `array $filters` | `PdfExportService`, `ExcelExportService`, `ExportController` |
| D7 | `scopeFiltered()` bersama layar + ekspor | `PendaftaranSiswa`, controller, service ekspor |
| D8 | `PpdbStatisticsService` untuk dasbor dua peran | service baru, dua dashboard view |
| D9 | Test Pest `Feature4/` group `bb09..bb12` | `database/tests/Feature/Feature4/` |
