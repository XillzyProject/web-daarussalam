# Public Route Contracts: Fitur 3 — Public Registration Services

**Date**: 2026-12-15
**Status**: Immutable per Constitution III

## Public Routes (Integration Boundary with Frontend)

These **5 routes** are the **sole integration boundary** between backend (this feature) and the public frontend. Their signatures, variable names, and HTTP methods **MUST NOT CHANGE** without constitutional amendment.

---

### 1. Home Page
**GET /** → `PublicHomeController@index`
**Route Name**: `public.home`

**Response Variables** (passed to view):
```php
[
    'profil' => ProfilSekolah|null,           // Single profile row
    'kurikulum' => Collection<KurikulumMateri>, // Active only (is_active=1)
    'fasilitas' => Collection<Fasilitas>,     // All
    'guru' => Collection<Guru>,               // Ordered by urutan
    'berita' => Collection<BeritaAgenda>,     // Published only (is_published=1, jenis=berita)
    'agenda' => Collection<BeritaAgenda>,     // Published only (is_published=1, jenis=agenda)
    'prestasi' => Collection<PrestasiSiswa>,  // Latest 10
    'tahunAjaran' => TahunAjaran|null,        // Active year (is_active=1)
    'gelombang' => GelombangPpdb|null,        // Current open wave (status_buka=1, today in range)
    'sisaKuotaA' => int,                      // QuotaService->remainingSeats(tahunAjaran, 'A')
    'sisaKuotaB' => int,                      // QuotaService->remainingSeats(tahunAjaran, 'B')
]
```

---

### 2. Registration Form (GET)
**GET /daftar** → `PublicRegistrationController@create`
**Route Name**: `public.daftar.index`

**Eligibility Checks** (redirect to `/` with message if failed):
1. Active `tahun_ajaran` exists (`is_active=1`)
2. At least one `gelombang_ppdb` with `status_buka=1` AND `tanggal_mulai ≤ today ≤ tanggal_selesai`
3. At least one of `kelas_a_buka=true` OR `kelas_b_buka=true`

**Response Variables** (if eligible):
```php
[
    'tahunAjaran' => TahunAjaran,             // Active year
    'gelombang' => GelombangPpdb,             // Current open wave
    'kelasAEnabled' => bool,                  // kelas_a_buka
    'kelasBEnabled' => bool,                  // kelas_b_buka
    'ukuranSeragamOptions' => ['S','M','L','XL','XXL'],
    'penghasilanOptions' => ['<1jt','1-2jt','2-3jt','3-5jt','>5jt'],
]
```

**Redirect Messages**:
- No active year: `"Tidak ada tahun ajaran aktif"`
- No open wave: `"Belum ada gelombang pendaftaran yang dibuka"`
- Both classes full: `"Kuota Kelas A dan Kelas B telah penuh"`

---

### 3. Registration Submit (POST)
**POST /daftar** → `PublicRegistrationController@store`
**Route Name**: `public.daftar.store`
**Rate Limit**: `throttle:public` — shared limiter, 30 requests/minute/IP combined with `/cek-status` and `/cek-status/token/{no}`

**Request Body** (all fields required unless noted):
```php
[
    // Stage 1: Child Data
    'kelompok_belajar' => 'A|B',              // required, in:A,B
    'nama_lengkap' => 'string',               // required, max:255
    'nama_panggilan' => 'string',             // required, max:50
    'nik_anak' => '16 digits',                // required, digits:16
    'no_akta_lahir' => 'string',              // required, max:50
    'tempat_lahir' => 'string',               // required, max:100
    'tanggal_lahir' => 'YYYY-MM-DD',          // required, date, before:ref_date
    'jenis_kelamin' => 'L|P',                 // required, in:L,P
    'anak_ke' => 'integer',                   // required, min:1
    'jumlah_saudara' => 'integer',            // required, min:0
    'alamat_lengkap' => 'string',             // required
    'ukuran_seragam' => 'S|M|L|XL|XXL',       // required, in:S,M,L,XL,XXL
    
    // Stage 2: Parent Data
    'no_kk' => '16 digits',                   // required, digits:16
    'nama_ayah' => 'string',                  // required, max:255
    'nik_ayah' => '16 digits',                // required, digits:16
    'pekerjaan_ayah' => 'string',             // required, max:100
    'penghasilan_ayah' => '<1jt|1-2jt|2-3jt|3-5jt|>5jt',
    'nama_ibu' => 'string',                   // required, max:255
    'nik_ibu' => '16 digits',                 // required, digits:16
    'pekerjaan_ibu' => 'string',              // required, max:100
    'penghasilan_ibu' => '<1jt|1-2jt|2-3jt|3-5jt|>5jt',
    'no_hp_wa' => 'string',                   // required, normalized to 08xxx
    'alamat_ortu' => 'string',                // optional
    
    // Stage 3: Agreement (implicit in submit)
    'persetujuan_data' => 'boolean',          // required, accepted (audit log entry only; no column/table)
]

```

**Phone Normalization** (auto in `prepareForValidation`):
- Remove leading `'`, spaces, hyphens
- Convert `+62` or `62` prefix to `08`
- Example: `'0812-3456-7890` → `081234567890`

**Success Response** (redirect):
- Route: `public.daftar.success` (or back to `/daftar` with success data)
- Session flash: `no_pendaftaran` (format `PPDB-YYYY-XXXXX`)

**Error Responses**:
- Validation errors → redirect back with errors (standard Laravel)
- NIK duplicate active: `"NIK anak sudah terdaftar pada tahun ajaran ini"`
- Class closed: `"Kelas {A|B} sudah penuh"`
- Age under 48 months: `"Usia minimal 4 tahun per 1 Juli {startYear}"`
- Rate limit (429): `"Terlalu banyak permintaan. Silakan coba lagi nanti."`

**Database Changes** (single transaction):
- `pendaftaran_siswa`: created with `status_pendaftaran=menunggu_verifikasi`, `status_berkas=belum_dicek`, `is_active=1`, `jalur_daftar=online`
- `orang_tua_siswa`: created linked to pendaftaran
- **Quota NOT reduced** (happens in Fitur 4 on payment verification)

---

### 4. Status Check (POST)
**POST /cek-status** → `PublicStatusController@check`
**Route Name**: `public.cek-status.store`
**Rate Limit**: `throttle:public` — shared limiter, 30 requests/minute/IP combined with registration submit and token detail

**Request Body**:
```php
[
    'nik_anak' => '16 digits',                // required, digits:16
    'no_hp_wa_last4' => '4 digits',           // required, digits:4
]
```

**Success Response** (JSON or view with masked data):
```php
[
    'no_pendaftaran' => 'PPDB-2027-00042',
    'nama_lengkap' => 'Ahmad Rizki',          // Not masked
    'kelompok_belajar' => 'A',
    'status_pendaftaran' => 'menunggu_verifikasi',
    'status_berkas' => 'belum_dicek',
    'gelombang' => 'Gelombang 1',
    'tahun_ajaran' => '2027/2028',
    'nik_anak' => '3201XXXXXX0123',           // MASKED
    'no_hp_wa' => '0812XXXX7890',             // MASKED
    'alamat_lengkap' => 'Jl. Merdeka, Kel. ...', // MASKED (truncated)
    'pembayaran' => [                         // If any
        ['kategori' => 'DP', 'jumlah' => 500000, 'status' => 'lunas'],
    ],
]
```

**Error Response** (uniform — NEVER reveal if NIK exists):
- HTTP 404 or redirect with flash: `"Data tidak ditemukan"`
- Applies equally to soft-deleted registrations: they are treated as not found

---

### 5. Status Detail by Token (GET)
**GET /cek-status/token/{no}** → `PublicStatusController@token`
**Route Name**: `public.cek-status.token`
**Rate Limit**: `throttle:public` — shared limiter, 30 requests/minute/IP combined with the other public routes (anti-enumeration)
**Parameter**: `{no}` = `no_pendaftaran` (regex: `[0-9]+` for ID, but we use full string)

**Visibility Rule**: Soft-deleted registrations (`deleted_at` set, `is_active` NULL) are never returned — always the uniform `"Data tidak ditemukan"` response.

**Success Response** (view with masked data — same masking as POST /cek-status):
```php
[
    'pendaftaran' => PendaftaranSiswa,        // With masked accessors or pre-masked
    'orangTua' => OrangTuaSiswa,              // With masked accessors
]
```

**Error Response** (uniform):
- `"Data tidak ditemukan"` (404)

---

## Masking Rules (Implemented in MaskingService)

| Field | Method | Rule | Example |
|-------|--------|------|---------|
| NIK | `maskNik()` | First 4 + Last 4, 8 X's middle | `3201XXXXXX0123` |
| Phone | `maskPhone()` | First 4 + Last 4, X's middle | `0812XXXX7890` |
| Address | `maskAddress()` | Truncate at first comma or "Kec."/"Kel." | `Jl. Merdeka, Kel. ...` |

---

## Rate Limiting Headers

All rate-limited routes return standard headers:
- `X-RateLimit-Limit`: 30
- `X-RateLimit-Remaining`: N
- `Retry-After`: seconds until reset (on 429)

---

## Constitution III Compliance

✅ **Exact route signatures maintained**
✅ **Variable names documented and immutable**
✅ **No breaking changes without amendment**
✅ **Frontend owns `resources/views/public/`; backend provides data only**