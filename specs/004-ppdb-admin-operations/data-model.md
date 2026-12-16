# Phase 1 — Data Model: PPDB Admin Operations

**Feature**: `004-ppdb-admin-operations` | **Date**: 2026-12-16 | **Plan**: [plan.md](./plan.md)

Fitur ini **tidak membuat tabel baru**. Semua entitas di bawah sudah ada (12 tabel, Konstitusi II). Yang berubah hanya satu kolom nullable pada migrasi `pendaftaran_siswa` (D4 di `research.md`) dan view/turunan (query agregat), bukan struktur baru.

---

## Entitas yang dipakai

### `pendaftaran_siswa` (inti)

| Kolom | Tipe | Dipakai untuk |
|---|---|---|
| `id` | bigint PK | kunci internal |
| `no_pendaftaran` | varchar(30) unik | **route key** (`getRouteKeyName()`), format `PPDB-YYYY-XXXXX`, dibuat `RegistrationNumberService` |
| `tahun_ajaran_id` | FK `tahun_ajaran` (restrict) | tahun ajaran pendaftaran; sumber `total_biaya` & kuota |
| `gelombang_id` | FK `gelombang_ppdb` (restrict) | filter gelombang, rekap dasbor |
| `jalur_daftar` | enum `online`/`offline` | input luring diisi `offline` (FR-001) |
| `kelompok_belajar` | enum `A`/`B` | kuota per kelas, pindah kelas (FR-003) |
| `ukuran_seragam` | enum `S`/`M`/`L`/`XL` | tampil di rincian/ekspor (layanan seragam) |
| `nama_lengkap`, `nama_panggilan`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `anak_ke`, `jumlah_saudara`, `alamat_lengkap`, `nik_anak`, `no_akta_lahir` | — | data anak; `nik_anak` jadi kunci anti-duplikat |
| `status_berkas` | enum `belum_dicek`/`kurang_berkas`/`lengkap` | verifikasi berkas (FR-004) |
| `catatan_kekurangan` | text nullable | alasan `kurang_berkas` |
| `status_pendaftaran` | enum `menunggu_verifikasi`/`terverifikasi`/`diterima`/`ditolak` | alur status (lihat state machine) |
| `verified_by` | FK `users` nullable | Admin TU yang memverifikasi pembayaran |
| `approved_by` | FK `users` nullable | Kepsek yang menyetujui `diterima` |
| **`alasan_penolakan`** | **text nullable — KOLOM BARU (D4)** | alasan wajib saat `ditolak` (FR-016) |
| `is_active` | tinyint nullable (1 live, NULL terhapus) | sentinel hapus lunak, bagian indeks unik |
| `deleted_at` | timestamp nullable | hapus lunak (FR-005) |
| `created_at`, `updated_at` | timestamp | urutan daftar, rentang laporan |

**Indeks/constraint yang mengikat fitur**: `unique(no_pendaftaran)`, `unique(nik_anak, tahun_ajaran_id, is_active)` — NIK boleh daftar ulang setelah baris lama terhapus (`is_active = NULL`), tetapi dua baris aktif dengan NIK sama pada tahun ajaran sama ditolak.

### `orang_tua_siswa` (1:1 dengan pendaftaran)

`no_kk`, `nama_ayah`, `nik_ayah`, `pekerjaan_ayah`, `penghasilan_ayah`, `nama_ibu`, `nik_ibu`, `pekerjaan_ibu`, `penghasilan_ibu`, `no_hp_wa` (20). Semua wajib saat input; `no_hp_wa` tersimpan sudah dinormalisasi ke `08…`.

### `pembayaran_ppdb` (0..3 baris per pendaftaran)

| Kolom | Tipe | Aturan |
|---|---|---|
| `pendaftaran_id` | FK (restrict) | dengan `kategori_pembayaran` unik gabungan |
| `user_id` | FK `users` (restrict) | pencatat (Admin TU) |
| `kategori_pembayaran` | enum `pembayaran_1`/`cicilan_2`/`pelunasan` | tepat satu baris per kategori per pendaftaran |
| `tahap_ke` | tinyint | 1 / 2 / 3, diturunkan dari kategori di server (bukan input) |
| `nominal` | bigint rupiah | batas per tahap (lihat aturan validasi) |
| `metode_bayar` | enum `tunai`/`transfer` | — |
| `tanggal_bayar` | date | tidak boleh masa depan |
| `catatan` | text nullable | referensi transfer dsb. |

**Tidak ada kolom status** — verifikasi direpresentasikan oleh `pendaftaran_siswa.status_pendaftaran = 'terverifikasi'` (D3).

### `tahun_ajaran`

`nama_tahun` (unik, `YYYY/YYYY`), `kuota_kelas_a` (default 25), `kuota_kelas_b` (default 55), `total_biaya` (default 1.300.000), `is_active`, dan flag ketersediaan `kelas_a_buka`/`kelas_b_buka`/`kuota_kelas_a_tersedia`… (dikelola `QuotaService`). `total_biaya` adalah **satu-satunya** sumber angka tagihan; tidak ada konstanta uang di kode fitur.

### `gelombang_ppdb` / `users`

- `gelombang_ppdb`: `nama_gelombang`, `nomor_gelombang`, `tanggal_mulai`, `tanggal_selesai`, `status_buka` — dipakai filter & rekap.
- `users`: `nama`, `peran` (`admin`/`kepsek`) — dasar Gate; tidak berubah.

---

## Turunan (bukan tabel)

| Turunan | Definisi | Dipakai |
|---|---|---|
| Sisa kursi | `kuota − count(pendaftaran aktif dengan status ∈ {terverifikasi, diterima} pada tahun & kelas)` via `QuotaService::remainingSeats()` | dasbor, validasi pindah kelas, `takeSeat()` |
| Total tagihan | `tahun_ajaran.total_biaya` | validasi tahap pembayaran |
| Total dibayar | `SUM(pembayaran_ppdb.nominal)` milik pendaftaran | tampil rincian, sisa tagihan |
| Sisa tagihan | `total_biaya − total_dibayar` | batas `cicilan_2`/`pelunasan` |
| Total diterima | `SUM(nominal)` semua baris `pembayaran_ppdb` pada tahun ajaran aktif | dasbor FR-013 (angka 1) |
| Total terverifikasi | `SUM(nominal)` hanya untuk pendaftar `terverifikasi`/`diterima` | dasbor FR-013 (angka 2) |

---

## State machine `status_pendaftaran`

```text
            (input luring / pendaftaran online)
                          │
                          ▼
              menunggu_verifikasi ────────────┐
                    │  verifikasi pembayaran_1│ tolak (+alasan)
                    │  (takeSeat, verifikasi) │
                    ▼                        ▼
               terverifikasi ──────────────► ditolak
                    │  setujui (Kepsek)       (kursi dilepas
                    ▼                          bila sempat terpakai)
                 diterima
```

| Transisi | Aktor | Efek kursi | Efek lain |
|---|---|---|---|
| `menunggu_verifikasi → terverifikasi` | Admin TU (FR-006) | `takeSeat()` **sebelum** update (D1) | isi `verified_by`; bisa walau berkas belum lengkap (Konstitusi IV.5) |
| `menunggu_verifikasi → ditolak` | Admin TU (FR-016) | tidak ada kursi terpakai | `alasan_penolakan` wajib |
| `terverifikasi → diterima` | Kepsek (FR-010) | **tidak** memotong kursi lagi | tetapkan `kelompok_belajar` bila belum sesuai; isi `approved_by` |
| `terverifikasi → ditolak` | Admin TU (FR-016) | kursi dilepas (hook model, D2) | `alasan_penolakan` wajib |
| `diterima → ditolak` | Admin TU (FR-016) | kursi dilepas (hook model, D2) | `alasan_penolakan` wajib |
| `ditolak → *` | — | — | tidak ada transisi balik; daftar ulang = baris baru (setelah baris lama dihapus lunak) |
| hapus lunak (status apa pun) | Admin TU (FR-005) | kursi dilepas bila status pemakai kursi | `deleted_at` terisi, `is_active = NULL` |
| pindah kelas A↔B (status pemakai kursi) | Admin TU (FR-003) | kelas tujuan harus punya sisa ≥1, lalu hook `saved` menyinkronkan kedua kelas | rollback penuh bila gagal |

**Aturan tanpa pengecualian**: kursi hanya terpakai untuk `terverifikasi` dan `diterima` (konstanta `SEAT_STATUSES` di model); `cicilan_2`/`pelunasan` **tidak** mengubah status maupun kursi (klarifikasi C).

---

## Tahapan pembayaran (validasi)

`total = tahun_ajaran.total_biaya` (1.300.000), `dibayar = SUM(nominal)`:

| Kategori | Urutan | Nominal |
|---|---|---|
| `pembayaran_1` | hanya bila `dibayar = 0` | `1 ≤ nominal ≤ total` (min Rp100.000 menurut Konstitusi IV.5; sistem menerima hingga `total`) |
| `cicilan_2` | hanya bila `pembayaran_1` ada, `cicilan_2` belum | `1 ≤ nominal < sisa` (bila `= sisa` arahkan ke `pelunasan`) |
| `pelunasan` | hanya bila dua tahap sebelumnya ada | `nominal = sisa` tepat |
| tahap ke-4 | — | ditolak: `kategori_pembayaran` hanya 3 nilai dan indeks unik gabungan menolak duplikat |

Tambahan: `tanggal_bayar ≤ hari ini`, `metode_bayar ∈ {tunai, transfer}`, `nominal` bilangan bulat rupiah.

---

## Aturan validasi input (luring = online)

`StorePendaftaranAdminRequest` **mewarisi** `StorePendaftaranRequest` publik: `prepareForValidation()` (pembersihan `'`, spasi, `-`, `+62`/`62` → `08`), `messages()`, dan set aturan per field. Yang di-override hanya:

- `tahun_ajaran_id` (required, exists) dan `gelombang_id` (required, exists, milik tahun ajaran terpilih) — gelombang **tidak** wajib sedang buka, karena input luring mencatat pendaftar yang datang langsung;
- `jalur_daftar` dipaksa `offline` di server (bukan input pengguna);
- tanggal acuan usia dihitung dari tahun ajaran **terpilih**, bukan tahun aktif;
- `nik_anak` unik terhadap `(nik_anak, tahun_ajaran_id, is_active = 1)` untuk tahun ajaran terpilih — mencegah NIK aktif ganda lintas gelombang (Konstitusi IV.3);
- `persetujuan_data` tidak diminta (pendaftar luring menyetujui form fisik; dicatat di catatan berkas bila perlu).

Batas usia: `tanggal_lahir ≤ 1 Juli (tahun awal tahun ajaran) − 48 bulan`, tanpa batas atas (Konstitusi IV.4).

`UpdatePendaftaranRequest` memakai aturan yang sama tanpa field tahun ajaran/gelombang (tidak boleh dipindah tahun ajaran), dan menambah `kelompok_belajar` dengan validasi sisa kursi kelas tujuan (FR-003).

`UpdateStatusBerkasRequest`: `status_berkas` required enum; `catatan_kekurangan` wajib bila `kurang_berkas`.

`RejectPendaftaranRequest`: `alasan_penolakan` required string 10..500.

`ApprovePendaftaranRequest` (Kepsek): `kelompok_belajar` required `A|B` + validasi sisa kursi bila kelas berubah.

---

## Query yang dipakai (semua agregat, tanpa N+1)

| Kebutuhan | Query |
|---|---|
| Daftar + filter | `scopeFiltered()` pada `PendaftaranSiswa` dengan `with('orangTua','gelombang')`, `whereNull('deleted_at')`, paginate 25 |
| Rincian | satu `PendaftaranSiswa::with('orangTua','pembayaran','tahunAjaran','gelombang','verifiedBy','approvedBy')` |
| Rekap status | `groupBy('status_pendaftaran')->selectRaw('status_pendaftaran, count(*)')` |
| Rekap gelombang | `join gelombang_ppdb` + `groupBy('nama_gelombang')` |
| Dua angka uang | dua `SUM` (lihat tabel turunan) |
| Sisa kursi | `QuotaService::remainingSeats()` untuk A dan B |

`soft delete` tidak pernah ditampilkan: semua query memakai `whereNull('deleted_at')` (scope default `SoftDeletes` + `scopeActive()`).
