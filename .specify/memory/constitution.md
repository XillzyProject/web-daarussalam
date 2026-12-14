# RA Daarussalam PPDB Constitution

## Core Principles

### I. Workspace Boundary Enforcement
All code changes MUST be confined to the following directories: `app/`, `database/`, `routes/`, and `resources/views/admin/`. The `resources/views/public/` directory belongs to the public frontend developer and MUST NOT be modified except for creating a single simple backup page for independent testing. This boundary ensures clear separation of concerns between backend service logic and public presentation layer.

### II. Database Schema Integrity
The database MUST consist of exactly twelve (12) MySQL tables in Third Normal Form (3NF), created and managed exclusively through Laravel migrations. The tables are: `users`, `profil_sekolah`, `kurikulum_materi`, `fasilitas`, `guru`, `berita_agenda`, `prestasi_siswa`, `tahun_ajaran`, `gelombang_ppdb`, `pendaftaran_siswa`, `orang_tua_siswa`, and `pembayaran_ppdb`. No additional tables, schema changes outside migrations, or denormalization are permitted without constitutional amendment.

### III. Public Route Contract Stability
The five public-facing routes MUST use the exact agreed-upon variable names and signatures:
- Home: `/` (GET)
- Registration list: `/daftar` (GET)
- Submit registration: `/daftar` (POST)
- Submit status check: `/cek-status` (POST)
- Check registration by token: `/cek-status/token/{no}` (GET)
These contracts are immutable and serve as the integration boundary with the public frontend.

### IV. Registration Business Rules (NON-NEGOTIABLE)
The admission process MUST enforce the following rules without exception:

1. **Four-stage online registration without account creation** — Applicants progress through four stages without creating user accounts. Walk-in applicants are entered by TU Operators via a "direct" registration path.

2. **Server-side phone number normalization** — Before validation, phone numbers MUST be cleaned automatically: remove leading single quote before `08`, remove spaces, remove hyphens, and convert `+62` prefix to `08`.

3. **NIK validation** — Child NIK, Family Card Number (KK), Father NIK, and Mother NIK MUST be exactly 16 digits. A child NIK that is still active MUST NOT register twice in the same academic year across all waves.

4. **Age requirements** — Minimum age is 4 years (applicants under 48 months as of July 1 reference date are automatically rejected). No maximum age limit (7-year-olds are accepted). Learning Group A or B selection is free based on child readiness.

5. **Payment status separation from document completeness** — Upon first payment of minimum Rp100,000, the seat quota decreases immediately and status becomes "verified" even if physical documents are incomplete. Document shortfalls are recorded for follow-up submission.

6. **Payment installment limits** — Total fee Rp1,300,000 with maximum three (3) payments: first payment minimum Rp100,000 (may pay full Rp1,300,000 for paid-in-full); second payment any amount not exceeding remaining balance; third payment MUST equal exact remaining balance; fourth payment attempt is rejected.

7. **Concurrent seat management** — Quota reduction MUST use database row-level locking on the academic year row to prevent double-booking the last seat. Classes auto-close when remaining seats reach zero. TU Operators may manually adjust quota with a floor of active student count. Withdrawals use soft delete to reopen seats without erasing payment history.

### V. Security & Personal Data Protection (Law 27/2022 Compliance)
The system MUST implement the following protections in accordance with UU No. 27 Tahun 2022:

1. **Form protection** — All forms MUST include CSRF tokens and server-side validation.

2. **Password security** — Passwords MUST be hashed using Laravel's built-in hashing (bcrypt/argon2); plaintext storage is forbidden.

3. **Strict role-based access control** — TU Operators may verify registrations up to "verified" status. ONLY the Principal (Kepala Sekolah) may approve "accepted" status and assign classes. No other role may perform these actions.

4. **Rate limiting** — Registration and status-check pages MUST enforce request rate limits per IP address.

5. **Public status check privacy** — Status lookup uses 16-digit NIK + last 4 digits of phone number. Returned data MUST be masked (partial hiding). Error messages MUST be generic (no information leakage about existence of records).

### VI. Test-First & Reporting Requirements (NON-NEGOTIABLE)
Every functional component MUST be accompanied by automated tests covering all sixteen (16) black-box scenarios (BB-01 through BB-16). Additionally, the system MUST generate:
- A single-page A4 PDF registration form for printing
- PDF report downloads
- Excel report downloads
Test coverage and report generation are mandatory deliverables for each feature.

## Technology Stack Constraints

The project MUST use:
- **PHP 8.2** — Minimum version, no downgrades
- **Laravel 12** — Framework version, all features via Laravel ecosystem
- **MySQL** — Database engine, InnoDB for transactional integrity
No alternative languages, frameworks, or databases are permitted.

## Development Workflow

1. **Migration-first development** — Schema changes only via `php artisan make:migration`; direct SQL schema edits forbidden.
2. **Controller/Service separation** — Business logic resides in Service classes; Controllers handle HTTP concerns only.
3. **Request validation via FormRequest** — All input validation in dedicated FormRequest classes, not in controllers.
4. **Policy-based authorization** — Gates and Policies for all permission checks; no inline `if ($user->role === ...)` in controllers.
5. **Feature testing with Pest/PHPUnit** — Each feature has corresponding test file; black-box scenarios mapped to test methods.
6. **No public view modifications** — Frontend developer owns `resources/views/public/`; backend provides API/data only.

## Governance

This constitution supersedes all other development practices for the RA Daarussalam PPDB project. Amendments require:
1. Written proposal describing the change and rationale
2. Impact assessment on existing principles, schema, routes, and tests
3. Approval by project stakeholders (backend lead, frontend lead, school administration)
4. Migration plan for any breaking changes (schema, routes, contracts)
5. Version bump according to semantic versioning:
   - **MAJOR**: Backward-incompatible principle removal/redefinition, schema table count change, public route contract change
   - **MINOR**: New principle added, new table (if justified), new test scenario, new report format
   - **PATCH**: Clarifications, typo fixes, non-semantic refinements

All pull requests and code reviews MUST verify compliance with this constitution. Complexity must be justified against the principles. Runtime development guidance follows this constitution and the Laravel 12 documentation.

**Version**: 1.0.0 | **Ratified**: TODO(RATIFICATION_DATE): Project inception date unknown, set at first stakeholder sign-off | **Last Amended**: 2026-12-14