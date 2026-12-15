# Quickstart: Fitur 2

## Prasyarat
- PHP 8.2, Laravel 12, MySQL 8 InnoDB.
- Migrasi 12 tabel dan migrasi alter tahun_ajaran.
- Disk public tersedia.

## Validasi
- Jalankan PHPUnit/Pest dengan jalur `tests/Feature/Feature2`.
- Gunakan `Storage::fake('public')` untuk uji unggah.
- Pastikan DB uji terisolasi sebelum migrasi.
- Uji BB-02, BB-03, BB-04 sampai lulus.
- Verifikasi `resources/views/public/` tidak berubah.
