# Research Notes: Fitur 3 — Public Registration Services

**Date**: 2026-12-15
**Status**: Complete

## Technical Decisions

### 1. Phone Number Normalization Strategy

**Decision**: Implement in `StorePendaftaranRequest::prepareForValidation()` using regex replacements.

**Rationale**: 
- Centralizes normalization before validation runs
- Handles all specified formats: `'08`, spaces, hyphens, `+62`, `62`
- Laravel's `prepareForValidation` is the idiomatic place for input mutation

**Implementation**:
```php
protected function prepareForValidation(): void
{
    $phone = $this->input('no_hp_wa');
    if ($phone) {
        $normalized = preg_replace("/^['\s-]+/", '', $phone); // remove leading ', space, hyphen
        $normalized = str_replace([' ', '-'], '', $normalized); // remove internal spaces, hyphens
        $normalized = preg_replace('/^(\+62|62)/', '08', $normalized); // +62/62 → 08
        $this->merge(['no_hp_wa' => $normalized]);
    }
}
```

### 2. Age Validation Reference Date

**Decision**: Use July 1 of the academic year start year as reference (e.g., for 2027/2028 → 2027-07-01).

**Rationale**: 
- Matches Indonesian school enrollment standards
- Academic year 2027/2028 starts in July 2027
- Child must be 4 years old (48 months) by this date

**Implementation**: In `StorePendaftaranRequest`, compute reference date from active `tahun_ajaran`:
```php
$activeYear = TahunAjaran::where('is_active', true)->firstOrFail();
$startYear = (int) substr($activeYear->nama_tahun, 0, 4);
$referenceDate = Carbon::create($startYear, 7, 1);
$minBirthDate = $referenceDate->copy()->subMonths(48);
```

### 3. NIK Uniqueness Across Waves

**Decision**: Rely on composite unique index `pendaftaran_siswa_nik_tahun_active_unique` on `(nik_anak, tahun_ajaran_id, is_active)`.

**Rationale**:
- Database-level enforcement prevents race conditions
- `is_active=1` for active registrations, `NULL` for soft-deleted
- Allows re-registration after soft delete (NULL ≠ 1 in unique index)
- No application-level check needed beyond catching `QueryException` with code 23000

### 4. Registration Number Format

**Decision**: `PPDB-YYYY-XXXXX` where YYYY = start year of academic year, XXXXX = 5-digit sequence per year.

**Rationale**:
- Human-readable and traceable
- Year prefix enables easy sorting/filtering
- 5 digits supports up to 99,999 registrations per year
- Generated via `RegistrationNumberService` using `DB::transaction` with `lockForUpdate` on a sequence table or max query

**Implementation**: Since no new tables allowed, use `PendaftaranSiswa::whereYear('created_at', $year)->max('no_pendaftaran')` with lock.

### 5. Data Masking Rules

**Decision**: Centralized `MaskingService` with three methods.

| Data | Rule | Example |
|------|------|---------|
| NIK | Keep first 4, last 4, mask middle 8 | `3201XXXXXX0123` |
| Phone | Keep first 4, last 4, mask middle | `0812XXXX7890` |
| Address | Truncate at first comma or "Kec."/"Kel." | `Jl. Merdeka No. 10, Kel. ...` |

**Rationale**: 
- Compliant with UU 27/2022 (data minimization)
- Consistent across status check endpoints
- Reusable for future features

### 6. Rate Limiting

**Decision**: Satu named rate limiter `public` (30 permintaan/menit per IP) dipasang lewat middleware pada ketiga rute publik yang dibatasi: `POST /daftar`, `POST /cek-status`, dan `GET /cek-status/token/{no}`.

**Rationale**:
- Anggaran gabungan (bukan per rute) mencegah penyerang memakai rute berbeda untuk melipatgandakan kuota
- Rute token wajib dibatasi karena `no_pendaftaran` berurutan (`PPDB-2027-00001`, `-00002`, …) sehingga mudah ditebak; throttle adalah pengaman enumerasi
- Laravel `RateLimiter::for('public', ...)` mengembalikan 429 + header `Retry-After` otomatis
- Satu definisi limiter menjaga konsistensi: mengubah angka cukup di satu tempat (`AppServiceProvider`)

**Implementation**:
```php
// AppServiceProvider::boot()
RateLimiter::for('public', fn (Request $r) => Limit::perMinute(30)->by($r->ip()));

// routes/web.php
Route::post('/daftar', [PublicRegistrationController::class, 'store'])
    ->middleware('throttle:public')->name('public.daftar.store');
Route::post('/cek-status', [PublicStatusController::class, 'check'])
    ->middleware('throttle:public')->name('public.cek-status.store');
Route::get('/cek-status/token/{no}', [PublicStatusController::class, 'token'])
    ->middleware('throttle:public')->name('public.cek-status.token');
```

**Alternatives considered**: `throttle:30,1` inline per rute (counter terpisah per rute, ditolak karena klarifikasi meminta anggaran gabungan); counter berbasis cache manual (redundan, Laravel sudah menyediakan).

### 7. Four-Stage Form Handling

**Decision**: Single POST with all data; frontend handles staging. Backend validates all at once.

**Rationale**:
- Simpler backend (no session state between stages)
- Frontend owns UX staging
- Single transaction ensures atomicity
- `StorePendaftaranRequest` validates all fields together

### 8. Class Availability Check

**Decision**: Check `tahun_ajaran.kelas_a_buka` / `kelas_b_buka` at form load (GET `/daftar`) and submit (POST `/daftar`).

**Rationale**:
- Prevents UX issue of selecting closed class
- Double-check at submit prevents race condition
- QuotaService already manages these flags

### 9. Observer for `is_active=NULL` on Soft Delete

**Decision**: `PendaftaranSiswaObserver::deleted()` sets `is_active = null`.

**Rationale**:
- Enables re-registration via unique index (NULL ≠ 1)
- Automatic, no controller logic needed
- Registered in `EventServiceProvider`

### 10. Public Views Fallback

**Decision**: Create minimal Blade views in `resources/views/public/` only if not already present.

**Rationale**:
- Constitution I: don't modify existing public views
- Fallback enables independent testing
- Views use same variable names as controllers expect

## Dependencies on Feature 1 & 2

- Feature 1: 12 tables, auth, RBAC, `pendaftaran_siswa` with composite index, soft deletes
- Feature 2: `tahun_ajaran` with `kelas_a_buka`/`kelas_b_buka`, `gelombang_ppdb` with `status_buka`/dates, `QuotaService` for seat counts

## Open Questions (Resolved)

1. ✅ Rate limit shared or separate? → **Shared**: satu anggaran 30/menit/IP untuk ketiga rute publik (termasuk rute token)
2. ✅ Observer timing? → `deleted` event (after soft delete)
3. ✅ Reference date for age? → July 1 of academic year start year
4. ✅ NIK masking exact format? → First 4 + last 4, 8 X's in middle
5. ✅ Address masking exact rule? → Truncate at first comma or kecamatan/kelurahan keyword
6. ✅ Token route protection? → Tetap publik, selalu tersamar, dibatasi throttle yang sama (anti-enumerasi)
7. ✅ Consent (tahap 3) storage? → Tanpa tabel/kolom baru; validasi wajib + entri audit log aplikasi
8. ✅ Soft-deleted registration disclosure? → Tidak pernah; selalu "Data tidak ditemukan" di kedua jalur
9. ✅ `jumlah_saudara` minimum? → 0 (anak tunggal sah mendaftar)

## References

- Constitution: `.specify/memory/constitution.md`
- Laravel 12 docs: FormRequest, Observers, Rate Limiting, Blade
- UU 27/2022: Pasal 15 (data minimization), Pasal 46 (security measures)