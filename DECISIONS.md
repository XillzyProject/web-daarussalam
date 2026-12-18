# DECISIONS.md — Catatan Keputusan Proyek (ADR Ringan)

Dokumen ini mencatat keputusan teknis, bisnis, dan desain yang **sengaja dipilih** agar agen AI tidak membatalkan atau mengubahnya kembali pada sesi berikutnya.

---

### ADR-001: Pertahankan Skema 12 Tabel 3NF & Tolak Backend 9 Tabel dari Paket `v1`
- **Keputusan:** Tidak menimpa folder `app/`, `database/`, `routes/`, atau `tests/` dengan kode dari `ppdb-ra-daarussalam-v1.zip`. Hanya aset visual resmi (logo RA, foto gedung/hero, foto fasilitas) yang diambil secara selektif.
- **Alasan:** Paket `v1` memakai skema lama 9 tabel (`fasilitas_dan_guru` dan `tahun_ajaran_ppdb` masih digabung, tanpa `pembayaran_ppdb`, cek status masih memakai tanggal lahir, dan RBAC belum memakai Policy ketat). Backend `web-daarussalam` sudah *Converged* dengan 12 tabel 3NF dan 197 tes Pest lulus.

### ADR-002: Warna Primer Resmi adalah Deep Purple (`#593B59`), Bukan Hijau
- **Keputusan:** Mengganti palet awal *Forest Green* menjadi **Deep Purple (`#593B59`)** dengan aksen Dusty Rose (`#C98F9B`) dan latar Warm Cream (`#FBF5F0`) di atas Tailwind CSS 4.0 + Vite.
- **Alasan:** Permintaan langsung dari pihak klien (RA Daarussalam) serta keselarasan dengan warna seragam resmi sekolah dan aset visual. Warna hijau (`#1F6A3F` / `#EAF6EE`) dibatasi khusus untuk status semantik sukses/`diterima`.

### ADR-003: Gunakan `CACHE_STORE=file` dan `QUEUE_CONNECTION=sync` di `.env`
- **Keputusan:** Tidak menambahkan migrasi tabel `cache` atau `jobs` ke MySQL.
- **Alasan:** Menjaga prinsip Konstitusi II (tepat 12 tabel domain 3NF) agar `SchemaTest` tetap lulus. Driver `file` tetap mendukung penuh *rate limiting* (`throttle`) baik di lokal maupun *shared hosting*.

### ADR-004: Alur Dua Langkah Khusus `pembayaran_1` & Pemisahan 2 Metrik Keuangan
- **Keputusan:** Pencatatan nominal `pembayaran_1` dipisah dari aksi verifikasi yang memanggil `QuotaService::takeSeat()`. Dasbor menampilkan dua angka terpisah: **Total Diterima** dan **Total Terverifikasi**.
- **Alasan:** Kesalahan input nominal oleh Operator TU dapat dikoreksi sebelum kursi kuota terpotong. Pemisahan dua angka keuangan menjaga transparansi audit apabila ada pendaftar yang sudah membayar lalu ditolak atau mengundurkan diri (*soft delete*).

### ADR-005: Usia Minimal 48 Bulan Tanpa Batas Atas & Pilihan Kelas Fleksibel
- **Keputusan:** Server menolak usia < 48 bulan per 1 Juli, menerima usia ≥ 48 bulan termasuk 7+ tahun, dan tidak mengunci pilihan Kelompok A/B berdasarkan umur.
- **Alasan:** Kebijakan resmi Kepala Sekolah RA Daarussalam yang telah divalidasi dan diuji pada `PublicRegistrationSubmitTest`.

### ADR-006: Kolom `Aksi` Tetap Tampil untuk Kepala Sekolah
- **Keputusan:** Pada tabel pendaftar, kolom `Aksi` tidak disembunyikan bagi akun `kepsek`, melainkan hanya menampilkan tautan **"Lihat Detail"**.
- **Alasan:** Kepala Sekolah memegang 1 aksi tulis eksklusif (mengesahkan status `diterima` dan menetapkan `kelompok_tetap`) yang diakses dari halaman rincian pendaftar.

### ADR-007: Tanpa Pustaka QR Code & Tanpa Fitur Restore Soft Delete
- **Keputusan:** Bukti pendaftaran hanya menampilkan kode token teks `PPDB-YYYY-XXXXX` (dan PDF ringkas) tanpa generator QR code. Pendaftar yang di-*soft delete* (`deleted_at`, `is_active = NULL`) tidak memiliki tombol *restore*.
- **Alasan:** Menjaga ruang lingkup (Konstitusi I) dan memastikan keunikan indeks komposit `UNIQUE(nik_anak, tahun_ajaran_id, is_active)` tetap aman saat siswa mendaftar ulang.