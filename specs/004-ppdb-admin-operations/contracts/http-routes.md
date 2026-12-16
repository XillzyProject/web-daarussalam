# Interface Contract — HTTP Routes & Authorization

**Feature**: `004-ppdb-admin-operations` | **Date**: 2026-12-16

Kontrak yang mengikat fitur ini ada dua: **(A)** rute HTTP yang dipakai layar/ekspor/tombol, dan **(B)** matriks kemampuan Gate. Keduanya adalah batas integrasi antara Blade, controller, dan service; test BB-09..BB-12 menguji keduanya.

Rute publik (Konstitusi III) **tidak berubah** dan tidak tercantum di sini.

---

## A. Rute baru di `routes/web.php`

### A.1 Grup baca bersama — `prefix('admin')`, middleware `['auth']`, nama `admin.pendaftaran.*`

Dapat diakses **admin dan kepsek** (dibatasi Gate `view-registrations`).

| Method | URI | Nama | Controller@method | Sukses | Gagal |
|---|---|---|---|---|---|
| GET | `/admin/pendaftaran` | `admin.pendaftaran.index` | `Admin\PendaftaranController@index` | 200 daftar (filter: `q`, `status`, `status_berkas`, `gelombang_id`, `jalur_daftar`, `tahun_ajaran_id`) | 403 tamu/tanpa izin |
| GET | `/admin/pendaftaran/{pendaftaran}` | `admin.pendaftaran.show` | `@show` | 200 rincian + pembayaran + tombol sesuai peran | 404 bila terhapus lunak |
| GET | `/admin/pendaftaran/rekap-pembayaran` | `admin.pembayaran.rekap` | `Admin\PembayaranController@rekap` | 200 rekap semua pembayaran tahun aktif | 403 |
| GET | `/admin/tahun-ajaran/{tahun_ajaran}/pendaftaran/pdf` | `admin.tahun-ajaran.pendaftaran.list.pdf` | `Admin\ExportController@registrationListPdf` (**ada**, otorisasi diubah ke `view-registrations` + filter baru) | 200 `application/pdf`, lanskap | 403 |
| GET | `/admin/tahun-ajaran/{tahun_ajaran}/pendaftaran/excel` | `admin.tahun-ajaran.pendaftaran.list.excel` | `@registrationListExcel` (**ada**, idem) | 200 `.xlsx` | 403 |
| GET | `/admin/tahun-ajaran/{tahun_ajaran}/pendaftaran/{pendaftaran}/pdf` | `admin.tahun-ajaran.pendaftaran.pdf` | `@registrationForm` (**ada**, dipakai ulang dari rincian) | 200 `application/pdf`, 1 halaman A4 | 403 |
| GET | `/admin/pembayaran/rekap/pdf` | `admin.pembayaran.rekap.pdf` | `Admin\ExportController@paymentRecapPdf` | 200 `application/pdf` lanskap | 403 |
| GET | `/admin/pembayaran/rekap/excel` | `admin.pembayaran.rekap.excel` | `@paymentRecapExcel` | 200 `.xlsx` | 403 |

Parameter filter ekspor = query string yang sama dengan daftar layar (`kelas`, `status`, `status_berkas`, `gelombang_id`, `jalur_daftar`, `q`), dinormalkan `ExportController` menjadi `array $filters` untuk service.

### A.2 Grup tulis Admin TU — `prefix('admin')`, middleware `['auth','role:admin']`, nama `admin.pendaftaran.*`

| Method | URI | Nama | Controller@method | Sukses | Gagal |
|---|---|---|---|---|---|
| GET | `/admin/pendaftaran/create` | `admin.pendaftaran.create` | `@create` | 200 form luring | 403 kepsek |
| POST | `/admin/pendaftaran` | `admin.pendaftaran.store` | `@store` | 302 ke `show` + flash | 422 validasi (NIK ganda, usia, WA), 403 |
| GET | `/admin/pendaftaran/{pendaftaran}/edit` | `admin.pendaftaran.edit` | `@edit` | 200 form ubah | 404 terhapus |
| PUT | `/admin/pendaftaran/{pendaftaran}` | `admin.pendaftaran.update` | `@update` | 302 ke `show` | 422 (kelas penuh → rollback), 404, 403 |
| PATCH | `/admin/pendaftaran/{pendaftaran}/berkas` | `admin.pendaftaran.berkas` | `@updateBerkas` | 302 ke `show` | 422, 403 |
| POST | `/admin/pendaftaran/{pendaftaran}/pembayaran` | `admin.pendaftaran.pembayaran.store` | `Admin\PembayaranController@store` | 302 ke `show` | 422 (nominal/tahap), 403 |
| POST | `/admin/pendaftaran/{pendaftaran}/verifikasi` | `admin.pendaftaran.verifikasi` | `Admin\PembayaranController@verify` | 302 ke `show` + status `terverifikasi` | 422 kuota penuh (`RuntimeException` → pesan), 403 |
| POST | `/admin/pendaftaran/{pendaftaran}/tolak` | `admin.pendaftaran.tolak` | `Admin\PendaftaranController@reject` | 302 + status `ditolak` | 422 alasan kosong, 403 |
| DELETE | `/admin/pendaftaran/{pendaftaran}` | `admin.pendaftaran.destroy` | `@destroy` | 302 ke `index` + kursi dilepas | 404 bila sudah terhapus, 403 |

### A.3 Grup setujui Kepsek — `prefix('kepsek')`, middleware `['auth','role:kepsek']`, nama `kepsek.pendaftaran.*`

| Method | URI | Nama | Controller@method | Sukses | Gagal |
|---|---|---|---|---|---|
| POST | `/kepsek/pendaftaran/{pendaftaran}/setujui` | `kepsek.pendaftaran.setujui` | `Kepsek\PendaftaranApprovalController@approve` | 302 ke `admin.pendaftaran.show` + status `diterima` | 403 admin (hanya Kepsek, Konstitusi V.3), 422 kelas penuh, 404 |

**Catatan**: seluruh rute memakai `{pendaftaran}` yang di-resolve lewat `no_pendaftaran` (`getRouteKeyName()`), bukan `id`. Model terhapus lunak tidak ditemukan (`404`), termasuk untuk percobaan hapus kedua (FR-005).

---

## B. Matriks kemampuan (Gate/Policy)

Gate didefinisikan di `App\Providers\AppServiceProvider::boot()`, memanggil method Policy (Konstitusi V). Tidak ada `if ($user->peran === …)` di controller.

| Gate | Admin TU | Kepsek | Policy method | Dipakai pada |
|---|---|---|---|---|
| `view-registrations` **baru** | ✅ | ✅ | `AdminPolicy::viewRegistrations`, `KepsekPolicy::viewRegistrations` | semua rute A.1 |
| `update-registrations` **baru** | ✅ | ❌ | `AdminPolicy::updateRegistrations` | store/update/berkas |
| `verify-registrations` (ada) | ✅ | ❌ | `AdminPolicy::verifyRegistrations` | verifikasi pembayaran |
| `manage-payments` (ada) | ✅ | ❌ | `AdminPolicy::managePayments` | pencatatan pembayaran, rekap |
| `delete-registrations` **baru** | ✅ | ❌ | `AdminPolicy::deleteRegistrations` | hapus lunak |
| `approve-registrations` (ada) | ❌ | ✅ | `KepsekPolicy::approveRegistrations` | setujui `diterima` |
| `manage-academic-years` (ada) | ✅ | ❌ | `AdminPolicy::manageAcademicYears` | dikeluarkan dari dua method ekspor daftar (diganti `view-registrations`) |

Ekspektasi respons yang diuji:

| Skenario | Hasil |
|---|---|
| Kepsek `GET /admin/pendaftaran` | 200 |
| Kepsek `POST /admin/pendaftaran/{no}/verifikasi` | 403 |
| Kepsek `DELETE /admin/pendaftaran/{no}` | 403 |
| Admin `POST /kepsek/pendaftaran/{no}/setujui` | 403 |
| Tamu (`guest`) ke semua rute di atas | 302 ke login |
| Kepsek `GET` ekspor PDF/Excel | 200 (isi = baris yang sama dengan layar) |

---

## C. Kontrak data antar-lapisan

| Dari | Ke | Bentuk |
|---|---|---|
| `Request` | FormRequest | field HTML: data anak + orang tua + `tahun_ajaran_id`, `gelombang_id` (admin), `kelompok_belajar`, `alasan_penolakan`, `status_berkas`, `catatan_kekurangan`, `kategori_pembayaran`, `nominal`, `metode_bayar`, `tanggal_bayar`, `catatan` |
| FormRequest | Service | `$request->validated()` (array asosiatif) + `auth()->id()` untuk `verified_by`/`user_id`/`approved_by` |
| Service | Controller | hasil `PendaftaranSiswa`/`PembayaranPpdb`; kegagalan bisnis → `RuntimeException` dengan pesan Indonesia (ditangkap controller → `back()->withErrors`) |
| Controller | View | `PendaftaranSiswa` (paginator), `array $stats`, `array $filters` |
| ExportController | Service | `array $filters`, objek `TahunAjaran`, `PendaftaranSiswa` |
| Service | Response | `Illuminate\Http\Response` (dompdf) / `Symfony\Component\HttpFoundation\BinaryFileResponse` (xlsx) |
