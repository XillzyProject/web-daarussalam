# Research: Database Foundation & Authentication

**Feature**: 001-database-foundation-auth
**Date**: 2026-12-14

---

## 1. Laravel 12 Migration Best Practices

**Decision**: Use `Schema::create()` with explicit column definitions, `foreignId()->constrained()->cascadeOnDelete()` for FKs, `unique()` for composite indexes, `softDeletes()` trait on PendaftaranSiswa migration.

**Rationale**: Laravel 12's schema builder provides fluent API for all required constraints. Composite unique indexes via `$table->unique(['nik_anak', 'tahun_ajaran_id', 'is_active'])` and `$table->unique(['pendaftaran_id', 'kategori_pembayaran'])`. Foreign keys with cascade delete on `orang_tua_siswa.pendaftaran_id`.

**Alternatives considered**: 
- Raw SQL in migrations - rejected (violates migration-first principle)
- Doctrine DBAL for complex indexes - rejected (unnecessary dependency)

---

## 2. Laravel 12 Authentication Scaffolding

**Decision**: Custom `LoginController` + `LogoutController` with `LoginRequest` FormRequest, using Laravel's built-in `Auth::attempt()` and session guard. Rate limiting via `RateLimiter::for('login', ...)` in `RouteServiceProvider` or middleware.

**Rationale**: Laravel 12 removed legacy UI scaffolding (Breeze/Jetstream are separate packages). Custom controllers give full control over role-based redirects and 403 handling. Password hashing automatic via `Hash::make()` / `Auth::attempt()`.

**Alternatives considered**:
- Laravel Breeze - rejected (adds views in resources/views/auth, conflicts with admin-only views)
- Laravel Fortify - rejected (API-focused, overkill)
- Manual session management - rejected (reinventing framework features)

---

## 3. Role-Based Middleware Patterns

**Decision**: Single `RoleMiddleware` accepting role parameter: `middleware('role:admin')` or `middleware('role:kepsek')`. Returns 403 via `abort(403)` on mismatch. Registered in `bootstrap/app.php` or `Kernel.php` (Laravel 12 uses `bootstrap/app.php` for middleware registration).

**Rationale**: Simple, reusable, testable. Parameterized middleware avoids duplicate classes. Laravel 12's middleware registration via `->middleware()` on route groups.

**Alternatives considered**:
- Separate `AdminMiddleware` + `KepsekMiddleware` - rejected (code duplication)
- Gates/Policies only - rejected (middleware needed for route-level protection before controller)
- Spatie Laravel Permission - rejected (external package, overkill for 2 roles)

---

## 4. Pest Testing for Laravel Auth

**Decision**: Pest with `uses()->group('bb01')` for organization. Tests use `actingAs($user)` for authenticated requests, `post(route('login'), [...])` for login, `get(route('kepsek.dashboard'))->assertStatus(403)` for forbidden access. Database transactions via `RefreshDatabase` trait.

**Rationale**: Pest is preferred per constitution. `RefreshDatabase` ensures clean state per test. `actingAs()` simulates authenticated sessions. Route names via `route()` helper for maintainability.

**Alternatives considered**:
- PHPUnit native - rejected (constitution prefers Pest)
- Dusk for browser tests - rejected (overkill for BB-01 API-level tests)

---

## 5. Seeder Idempotency Patterns

**Decision**: Use `updateOrCreate()` with unique key fields for all seeders. For deferred seeders (Guru 9 educators, BeritaAgenda 11 agenda, User 2 accounts), create placeholder seeder files with `// TODO: Seed when school provides data` comments and empty `run()` methods that return early.

**Rationale**: `updateOrCreate` prevents duplicates on re-run. Placeholder seeders maintain structure without failing. `DatabaseSeeder` calls all seeders in dependency order.

**Alternatives considered**:
- `firstOrCreate` - rejected (doesn't update existing)
- Truncate + insert - rejected (destroys data on re-seed)
- Separate "dev" vs "prod" seeders - rejected (adds complexity)

---

## 6. MySQL 8.0 + Laravel 12 Compatibility

**Decision**: Use `utf8mb4` charset, `utf8mb4_unicode_ci` collation (Laravel default). InnoDB engine explicit in migrations. Composite indexes within MySQL 8.0 limits (max 16 columns, 3072 bytes). No reserved word conflicts (table/column names validated).

**Rationale**: Laravel 12 defaults match MySQL 8.0 best practices. Explicit engine ensures transactional integrity for row-locking (Principle IV.7). Charset supports Indonesian characters.

**Alternatives considered**:
- `utf8mb4_0900_ai_ci` - rejected (MySQL 8.0 default but less compatible with older clients)
- MyISAM - rejected (no FK support, no transactions)

---

## Summary of Decisions

| Area | Decision |
|------|----------|
| Migrations | Fluent schema, explicit FKs, composite unique, softDeletes |
| Auth | Custom Login/Logout controllers, LoginRequest, rate limiting |
| RBAC | Parameterized RoleMiddleware (role:admin / role:kepsek) |
| Testing | Pest + RefreshDatabase, actingAs, route() helpers |
| Seeding | updateOrCreate, placeholder seeders for deferred data |
| MySQL | utf8mb4, InnoDB, explicit engine |