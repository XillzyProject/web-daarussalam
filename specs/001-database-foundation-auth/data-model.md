# Data Model: Database Foundation & Authentication

**Feature**: 001-database-foundation-auth
**Date**: 2026-12-14

---

## Entities Overview

| # | Entity | Table | Description |
|---|--------|-------|-------------|
| 1 | User | `users` | Admin users (Operator TU, Kepala Sekolah) |
| 2 | ProfilSekolah | `profil_sekolah` | Single school profile record |
| 3 | KurikulumMateri | `kurikulum_materi` | Curriculum, daily programs, extracurriculars |
| 4 | Fasilitas | `fasilitas` | School facilities |
| 5 | Guru | `guru` | Educators and staff |
| 6 | BeritaAgenda | `berita_agenda` | News and annual events |
| 7 | PrestasiSiswa | `prestasi_siswa` | Student achievements |
| 8 | TahunAjaran | `tahun_ajaran` | Academic years with quotas |
| 9 | GelombangPpdb | `gelombang_ppdb` | Registration waves per academic year |
| 10 | PendaftaranSiswa | `pendaftaran_siswa` | Student registrations (soft deletes) |
| 11 | OrangTuaSiswa | `orang_tua_siswa` | Parent/guardian info (1:1 with registration) |
| 12 | PembayaranPpdb | `pembayaran_ppdb` | Payment records per registration |

---

## 1. User

**Table**: `users`

| Field | Type | Constraints | Default | Description |
|-------|------|-------------|---------|-------------|
| id | bigint | PK, auto-increment | - | Primary key |
| nama | varchar(255) | NOT NULL | - | Full name |
| email | varchar(255) | UNIQUE, NOT NULL | - | Login email |
| password | varchar(255) | NOT NULL | - | Hashed password |
| peran | enum('admin','kepsek') | NOT NULL | - | Role: admin (Operator TU) or kepsek (Principal) |
| email_verified_at | timestamp | NULLABLE | NULL | Email verification timestamp |
| remember_token | varchar(100) | NULLABLE | NULL | Remember me token |
| created_at | timestamp | NULLABLE | CURRENT_TIMESTAMP | Created timestamp |
| updated_at | timestamp | NULLABLE | CURRENT_TIMESTAMP | Updated timestamp |

**Relationships**:
- `hasMany(BeritaAgenda::class, 'user_id')` - authored news/events
- `hasMany(PembayaranPpdb::class, 'user_id')` - recorded payments
- `hasMany(PendaftaranSiswa::class, 'verified_by')` - verified registrations
- `hasMany(PendaftaranSiswa::class, 'approved_by')` - approved registrations

**Validation Rules**:
- `nama`: required, string, max:255
- `email`: required, email, unique:users, max:255
- `password`: required, string, min:8, confirmed (on create)
- `peran`: required, in:admin,kepsek

---

## 2. ProfilSekolah

**Table**: `profil_sekolah`

| Field | Type | Constraints | Default | Description |
|-------|------|-------------|---------|-------------|
| id | bigint | PK, auto-increment | - | Primary key |
| nama_sekolah | varchar(255) | NOT NULL | - | School name |
| nsm | varchar(50) | NOT NULL | - | Nomor Statistik Madrasah |
| npsn | varchar(50) | NOT NULL | - | Nomor Pokok Sekolah Nasional |
| akreditasi | varchar(10) | NOT NULL | - | Accreditation (A/B/C) |
| alamat | text | NOT NULL | - | Full address |
| visi | text | NULLABLE | NULL | Vision statement |
| misi | text | NULLABLE | NULL | Mission statement |
| sejarah | text | NULLABLE | NULL | History |
| no_telepon | varchar(20) | NULLABLE | NULL | Phone number |
| email | varchar(255) | NULLABLE | NULL | School email |
| jam_operasional | varchar(100) | NULLABLE | NULL | Operating hours |
| created_at | timestamp | NULLABLE | CURRENT_TIMESTAMP | Created timestamp |
| updated_at | timestamp | NULLABLE | CURRENT_TIMESTAMP | Updated timestamp |

**Relationships**: None (singleton)

**Validation Rules**:
- `nama_sekolah`: required, string, max:255
- `nsm`: required, string, max:50
- `npsn`: required, string, max:50
- `akreditasi`: required, string, max:10
- `alamat`: required, string

---

## 3. KurikulumMateri

**Table**: `kurikulum_materi`

| Field | Type | Constraints | Default | Description |
|-------|------|-------------|---------|-------------|
| id | bigint | PK, auto-increment | - | Primary key |
| kategori | enum('kurikulum','program_harian','ekstrakurikuler') | NOT NULL | - | Category |
| judul | varchar(255) | NOT NULL | - | Title |
| deskripsi | text | NULLABLE | NULL | Description |
| jadwal_atau_usia | varchar(255) | NULLABLE | NULL | Schedule or target age |
| urutan | int | NOT NULL | 0 | Display order |
| is_active | boolean | NOT NULL | true | Active status |
| created_at | timestamp | NULLABLE | CURRENT_TIMESTAMP | Created timestamp |
| updated_at | timestamp | NULLABLE | CURRENT_TIMESTAMP | Updated timestamp |

**Relationships**: None

**Validation Rules**:
- `kategori`: required, in:kurikulum,program_harian,ekstrakurikuler
- `judul`: required, string, max:255
- `urutan`: integer, min:0
- `is_active`: boolean

---

## 4. Fasilitas

**Table**: `fasilitas`

| Field | Type | Constraints | Default | Description |
|-------|------|-------------|---------|-------------|
| id | bigint | PK, auto-increment | - | Primary key |
| nama_fasilitas | varchar(255) | NOT NULL | - | Facility name |
| deskripsi | text | NULLABLE | NULL | Description |
| kondisi | varchar(50) | NOT NULL | 'baik' | Condition: baik/rusak/perbaikan |
| foto_path | varchar(500) | NULLABLE | NULL | Photo storage path |
| created_at | timestamp | NULLABLE | CURRENT_TIMESTAMP | Created timestamp |
| updated_at | timestamp | NULLABLE | CURRENT_TIMESTAMP | Updated timestamp |

**Relationships**: None

**Validation Rules**:
- `nama_fasilitas`: required, string, max:255
- `kondisi`: required, in:baik,rusak,perbaikan

---

## 5. Guru

**Table**: `guru`

| Field | Type | Constraints | Default | Description |
|-------|------|-------------|---------|-------------|
| id | bigint | PK, auto-increment | - | Primary key |
| nama_lengkap | varchar(255) | NOT NULL | - | Full name |
| jabatan | varchar(100) | NOT NULL | - | Position/title |
| pendidikan_terakhir | varchar(100) | NULLABLE | NULL | Highest education |
| tugas_kelas | varchar(50) | NULLABLE | NULL | Assigned class (A, B1, B2, B3, B4) |
| urutan | int | NOT NULL | 0 | Display order |
| foto_path | varchar(500) | NULLABLE | NULL | Photo storage path |
| created_at | timestamp | NULLABLE | CURRENT_TIMESTAMP | Created timestamp |
| updated_at | timestamp | NULLABLE | CURRENT_TIMESTAMP | Updated timestamp |

**Relationships**: None

**Validation Rules**:
- `nama_lengkap`: required, string, max:255
- `jabatan`: required, string, max:100
- `tugas_kelas`: nullable, in:A,B1,B2,B3,B4

---

## 6. BeritaAgenda

**Table**: `berita_agenda`

| Field | Type | Constraints | Default | Description |
|-------|------|-------------|---------|-------------|
| id | bigint | PK, auto-increment | - | Primary key |
| jenis | enum('berita','agenda') | NOT NULL | - | Type: news or event |
| judul | varchar(255) | NOT NULL | - | Title |
| slug | varchar(255) | UNIQUE, NOT NULL | - | URL-friendly slug |
| ringkasan | text | NULLABLE | NULL | Summary/excerpt |
| isi_konten | longtext | NULLABLE | NULL | Full content |
| tanggal_kegiatan | date | NULLABLE | NULL | Event date (for agenda) |
| gambar_path | varchar(500) | NULLABLE | NULL | Image storage path |
| is_published | boolean | NOT NULL | false | Publication status |
| user_id | bigint | FK → users.id | NULL | Author |
| created_at | timestamp | NULLABLE | CURRENT_TIMESTAMP | Created timestamp |
| updated_at | timestamp | NULLABLE | CURRENT_TIMESTAMP | Updated timestamp |

**Relationships**:
- `belongsTo(User::class, 'user_id')` - author

**Indexes**:
- Unique: `slug`

**Validation Rules**:
- `jenis`: required, in:berita,agenda
- `judul`: required, string, max:255
- `slug`: required, string, max:255, unique:berita_agenda
- `tanggal_kegiatan`: required_if:jenis,agenda, date
- `is_published`: boolean

---

## 7. PrestasiSiswa

**Table**: `prestasi_siswa`

| Field | Type | Constraints | Default | Description |
|-------|------|-------------|---------|-------------|
| id | bigint | PK, auto-increment | - | Primary key |
| nama_kegiatan | varchar(255) | NOT NULL | - | Event/competition name |
| tingkat | varchar(50) | NOT NULL | - | Level: sekolah/kecamatan/kabupaten/provinsi/nasional/internasional |
| peringkat | varchar(50) | NOT NULL | - | Rank: 1, 2, 3, harapan, partisipasi |
| tahun | year | NOT NULL | - | Year of achievement |
| nama_peraih | varchar(255) | NOT NULL | - | Recipient name |
| deskripsi | text | NULLABLE | NULL | Description |
| foto_path | varchar(500) | NULLABLE | NULL | Photo storage path |
| created_at | timestamp | NULLABLE | CURRENT_TIMESTAMP | Created timestamp |
| updated_at | timestamp | NULLABLE | CURRENT_TIMESTAMP | Updated timestamp |

**Relationships**: None

**Validation Rules**:
- `nama_kegiatan`: required, string, max:255
- `tingkat`: required, string, max:50
- `peringkat`: required, string, max:50
- `tahun`: required, integer, min:2000, max:2100
- `nama_peraih`: required, string, max:255

---

## 8. TahunAjaran

**Table**: `tahun_ajaran`

| Field | Type | Constraints | Default | Description |
|-------|------|-------------|---------|-------------|
| id | bigint | PK, auto-increment | - | Primary key |
| nama_tahun | varchar(20) | UNIQUE, NOT NULL | - | Academic year name (e.g., 2027/2028) |
| kuota_kelas_a | int | NOT NULL | 25 | Class A quota |
| kuota_kelas_b | int | NOT NULL | 55 | Class B quota |
| total_biaya | bigint | NOT NULL | 1300000 | Total fee in rupiah |
| is_active | boolean | NOT NULL | false | Active academic year |
| created_at | timestamp | NULLABLE | CURRENT_TIMESTAMP | Created timestamp |
| updated_at | timestamp | NULLABLE | CURRENT_TIMESTAMP | Updated timestamp |

**Relationships**:
- `hasMany(GelombangPpdb::class, 'tahun_ajaran_id')` - registration waves
- `hasMany(PendaftaranSiswa::class, 'tahun_ajaran_id')` - registrations

**Indexes**:
- Unique: `nama_tahun`

**Validation Rules**:
- `nama_tahun`: required, string, max:20, unique:tahun_ajaran
- `kuota_kelas_a`: required, integer, min:0
- `kuota_kelas_b`: required, integer, min:0
- `total_biaya`: required, integer, min:0
- `is_active`: boolean

---

## 9. GelombangPpdb

**Table**: `gelombang_ppdb`

| Field | Type | Constraints | Default | Description |
|-------|------|-------------|---------|-------------|
| id | bigint | PK, auto-increment | - | Primary key |
| tahun_ajaran_id | bigint | FK → tahun_ajaran.id, NOT NULL | - | Academic year |
| nama_gelombang | varchar(100) | NOT NULL | - | Wave name (e.g., Gelombang 1) |
| nomor_gelombang | tinyint | NOT NULL | - | Wave number (1, 2, 3) |
| tanggal_mulai | date | NOT NULL | - | Registration open date |
| tanggal_selesai | date | NOT NULL | - | Registration close date |
| status_buka | boolean | NOT NULL | false | Wave currently open |
| created_at | timestamp | NULLABLE | CURRENT_TIMESTAMP | Created timestamp |
| updated_at | timestamp | NULLABLE | CURRENT_TIMESTAMP | Updated timestamp |

**Relationships**:
- `belongsTo(TahunAjaran::class, 'tahun_ajaran_id')`
- `hasMany(PendaftaranSiswa::class, 'gelombang_id')`

**Validation Rules**:
- `tahun_ajaran_id`: required, exists:tahun_ajaran,id
- `nama_gelombang`: required, string, max:100
- `nomor_gelombang`: required, integer, between:1,3
- `tanggal_mulai`: required, date
- `tanggal_selesai`: required, date, after:tanggal_mulai
- `status_buka`: boolean

---

## 10. PendaftaranSiswa

**Table**: `pendaftaran_siswa`

| Field | Type | Constraints | Default | Description |
|-------|------|-------------|---------|-------------|
| id | bigint | PK, auto-increment | - | Primary key |
| no_pendaftaran | varchar(30) | UNIQUE, NOT NULL | - | Registration number |
| tahun_ajaran_id | bigint | FK → tahun_ajaran.id, NOT NULL | - | Academic year |
| gelombang_id | bigint | FK → gelombang_ppdb.id, NOT NULL | - | Registration wave |
| jalur_daftar | enum('online','offline') | NOT NULL | - | Registration path |
| kelompok_belajar | enum('A','B') | NOT NULL | - | Learning group |
| ukuran_seragam | enum('S','M','L','XL') | NOT NULL | - | Uniform size |
| nama_lengkap | varchar(255) | NOT NULL | - | Full name |
| nama_panggilan | varchar(100) | NULLABLE | NULL | Nickname |
| nik_anak | char(16) | NOT NULL | - | Child NIK (16 digits) |
| no_akta_lahir | varchar(50) | NULLABLE | NULL | Birth certificate number |
| tempat_lahir | varchar(100) | NULLABLE | NULL | Birth place |
| tanggal_lahir | date | NOT NULL | - | Birth date |
| jenis_kelamin | enum('L','P') | NOT NULL | - | Gender: Laki-laki/Perempuan |
| anak_ke | tinyint | NULLABLE | NULL | Birth order |
| jumlah_saudara | tinyint | NULLABLE | NULL | Number of siblings |
| alamat_lengkap | text | NOT NULL | - | Full address |
| status_berkas | enum('belum_dicek','kurang_berkas','lengkap') | NOT NULL | 'belum_dicek' | Document status |
| catatan_kekurangan | text | NULLABLE | NULL | Missing document notes |
| status_pendaftaran | enum('menunggu_verifikasi','terverifikasi','diterima','ditolak') | NOT NULL | 'menunggu_verifikasi' | Registration status |
| verified_by | bigint | FK → users.id, NULLABLE | NULL | Verified by Operator TU |
| approved_by | bigint | FK → users.id, NULLABLE | NULL | Approved by Kepala Sekolah |
| is_active | tinyint | NOT NULL | 1 | Active flag (0/1) |
| created_at | timestamp | NULLABLE | CURRENT_TIMESTAMP | Created timestamp |
| updated_at | timestamp | NULLABLE | CURRENT_TIMESTAMP | Updated timestamp |
| deleted_at | timestamp | NULLABLE | NULL | Soft delete timestamp |

**Relationships**:
- `belongsTo(TahunAjaran::class, 'tahun_ajaran_id')`
- `belongsTo(GelombangPpdb::class, 'gelombang_id')`
- `hasOne(OrangTuaSiswa::class, 'pendaftaran_id')` - parent info
- `hasMany(PembayaranPpdb::class, 'pendaftaran_id')` - payments
- `belongsTo(User::class, 'verified_by')` - verifier
- `belongsTo(User::class, 'approved_by')` - approver

**Indexes**:
- Unique: `no_pendaftaran`
- **Composite Unique**: `(nik_anak, tahun_ajaran_id, is_active)` - prevents duplicate active registration per year
- Foreign keys with cascade: none (preserve history)

**Soft Deletes**: Enabled via `SoftDeletes` trait. Restoring preserves `orang_tua_siswa` and `pembayaran_ppdb` relationships.

**Validation Rules**:
- `no_pendaftaran`: required, string, max:30, unique:pendaftaran_siswa
- `tahun_ajaran_id`: required, exists:tahun_ajaran,id
- `gelombang_id`: required, exists:gelombang_ppdb,id
- `jalur_daftar`: required, in:online,offline
- `kelompok_belajar`: required, in:A,B
- `ukuran_seragam`: required, in:S,M,L,XL
- `nama_lengkap`: required, string, max:255
- `nik_anak`: required, string, size:16, regex:/^\d{16}$/
- `tanggal_lahir`: required, date, before:today
- `jenis_kelamin`: required, in:L,P
- `alamat_lengkap`: required, string
- `status_berkas`: in:belum_dicek,kurang_berkas,lengkap
- `status_pendaftaran`: in:menunggu_verifikasi,terverifikasi,diterima,ditolak
- `is_active`: boolean

---

## 11. OrangTuaSiswa

**Table**: `orang_tua_siswa`

| Field | Type | Constraints | Default | Description |
|-------|------|-------------|---------|-------------|
| id | bigint | PK, auto-increment | - | Primary key |
| pendaftaran_id | bigint | FK → pendaftaran_siswa.id, UNIQUE, NOT NULL | - | Registration (1:1) |
| no_kk | char(16) | NOT NULL | - | Family card number (16 digits) |
| nama_ayah | varchar(255) | NOT NULL | - | Father name |
| nik_ayah | char(16) | NOT NULL | - | Father NIK (16 digits) |
| pekerjaan_ayah | varchar(100) | NULLABLE | NULL | Father occupation |
| penghasilan_ayah | varchar(50) | NULLABLE | NULL | Father income |
| nama_ibu | varchar(255) | NOT NULL | - | Mother name |
| nik_ibu | char(16) | NOT NULL | - | Mother NIK (16 digits) |
| pekerjaan_ibu | varchar(100) | NULLABLE | NULL | Mother occupation |
| penghasilan_ibu | varchar(50) | NULLABLE | NULL | Mother income |
| no_hp_wa | varchar(20) | NOT NULL | - | WhatsApp phone number |
| created_at | timestamp | NULLABLE | CURRENT_TIMESTAMP | Created timestamp |
| updated_at | timestamp | NULLABLE | CURRENT_TIMESTAMP | Updated timestamp |

**Relationships**:
- `belongsTo(PendaftaranSiswa::class, 'pendaftaran_id')` - cascade delete

**Indexes**:
- Unique: `pendaftaran_id` (enforces 1:1)
- Foreign key: `pendaftaran_id` → `pendaftaran_siswa.id` **ON DELETE CASCADE**

**Validation Rules**:
- `pendaftaran_id`: required, exists:pendaftaran_siswa,id
- `no_kk`: required, string, size:16, regex:/^\d{16}$/
- `nama_ayah`: required, string, max:255
- `nik_ayah`: required, string, size:16, regex:/^\d{16}$/
- `nama_ibu`: required, string, max:255
- `nik_ibu`: required, string, size:16, regex:/^\d{16}$/
- `no_hp_wa`: required, string, max:20

---

## 12. PembayaranPpdb

**Table**: `pembayaran_ppdb`

| Field | Type | Constraints | Default | Description |
|-------|------|-------------|---------|-------------|
| id | bigint | PK, auto-increment | - | Primary key |
| pendaftaran_id | bigint | FK → pendaftaran_siswa.id, NOT NULL | - | Registration |
| user_id | bigint | FK → users.id, NOT NULL | - | Recording operator |
| kategori_pembayaran | enum('pembayaran_1','cicilan_2','pelunasan') | NOT NULL | - | Payment category |
| tahap_ke | tinyint | NOT NULL | - | Installment number (1, 2, 3) |
| nominal | bigint | NOT NULL | - | Amount in rupiah |
| metode_bayar | enum('tunai','transfer') | NOT NULL | - | Payment method |
| tanggal_bayar | date | NOT NULL | - | Payment date |
| catatan | text | NULLABLE | NULL | Notes |
| created_at | timestamp | NULLABLE | CURRENT_TIMESTAMP | Created timestamp |
| updated_at | timestamp | NULLABLE | CURRENT_TIMESTAMP | Updated timestamp |

**Relationships**:
- `belongsTo(PendaftaranSiswa::class, 'pendaftaran_id')`
- `belongsTo(User::class, 'user_id')` - recorder

**Indexes**:
- **Composite Unique**: `(pendaftaran_id, kategori_pembayaran)` - max 3 payments per registration

**Validation Rules**:
- `pendaftaran_id`: required, exists:pendaftaran_siswa,id
- `user_id`: required, exists:users,id
- `kategori_pembayaran`: required, in:pembayaran_1,cicilan_2,pelunasan
- `tahap_ke`: required, integer, between:1,3
- `nominal`: required, integer, min:100000
- `metode_bayar`: required, in:tunai,transfer
- `tanggal_bayar`: required, date

---

## State Transitions: PendaftaranSiswa

```
menunggu_verifikasi 
    → (Operator TU verifies + payment ≥ 100k) → terverifikasi
    → (Kepala Sekolah approves) → diterima
    → (rejected) → ditolak

terverifikasi 
    → (Kepala Sekolah approves) → diterima
    → (rejected) → ditolak

diterima 
    → (final state, class assigned)

ditolak 
    → (final state)
```

**Notes**:
- `verified_by` set on transition to `terverifikasi`
- `approved_by` set on transition to `diterima`
- `is_active` = 1 for active registrations; 0 for withdrawn (soft delete alternative)

---

## Relationship Diagram (Text)

```
User (1) ──────< BeritaAgenda
User (1) ──────< PembayaranPpdb
User (1) ──────< PendaftaranSiswa (verified_by)
User (1) ──────< PendaftaranSiswa (approved_by)

TahunAjaran (1) ──────< GelombangPpdb
TahunAjaran (1) ──────< PendaftaranSiswa

GelombangPpdb (1) ──────< PendaftaranSiswa

PendaftaranSiswa (1) ──────< OrangTuaSiswa (1:1, cascade delete)
PendaftaranSiswa (1) ──────< PembayaranPpdb (1:3 max, unique per category)
```

---

## Composite Unique Indexes Summary

| Table | Columns | Purpose |
|-------|---------|---------|
| `pendaftaran_siswa` | `(nik_anak, tahun_ajaran_id, is_active)` | Prevent duplicate active registration per child per year |
| `pembayaran_ppdb` | `(pendaftaran_id, kategori_pembayaran)` | Enforce max 3 payments (pembayaran_1, cicilan_2, pelunasan) |
| `orang_tua_siswa` | `pendaftaran_id` (unique FK) | Enforce 1:1 parent info per registration |

---

## Seed Data Status

| Entity | Seeding | Status |
|--------|---------|--------|
| ProfilSekolah | 1 record | Immediate |
| Guru | 3 core + 9 deferred | Partial (3 now) |
| KurikulumMateri (ekstrakurikuler) | 4 records | Immediate |
| BeritaAgenda (agenda) | 0 of 11 | Deferred |
| TahunAjaran | 1 record (2027/2028) | Immediate |
| GelombangPpdb | 3 records | Immediate |
| User | 0 of 2 | Deferred (awaiting credentials) |