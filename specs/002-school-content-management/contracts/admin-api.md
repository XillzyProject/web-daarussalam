# Contracts: Fitur 2

## Admin routes (role admin)

- `/admin/profil-sekolah/edit` GET, `/admin/profil-sekolah` PUT (tanpa create/delete).
- Resource CRUD untuk kurikulum-materi, fasilitas, guru, berita-agenda, prestasi-siswa.
- Resource tahun-ajaran dan gelombang (tanpa show, tanpa manual create/delete gelombang).
- Quota adjustment via service-bound controller endpoint.
- Upload fields: foto/gambar untuk fasilitas, guru, berita-agenda, prestasi-siswa.

## Kepsek routes (role kepsek)

- Read-only index/list views and profil edit? Spec says read-only summary. Write routes return 403.

## Public routes

- Tidak diubah: `/`, `/daftar`, `/cek-status`, `/cek-status/token/{no}`.
