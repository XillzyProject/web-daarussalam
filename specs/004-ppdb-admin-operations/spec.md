# Feature Specification: PPDB Admin Operations & Kepsek Reporting

**Feature Branch**: `004-ppdb-admin-operations`

**Created**: 2026-12-16

**Status**: Draft

**Input**: User description: "Bangun Fitur 4 (tahap terakhir) yaitu modul administrasi operasional PPDB untuk Admin (TU) dan pelaporan hanya-baca untuk Kepala Sekolah (Kepsek), meliputi manajemen data pendaftar (termasuk input jalur luring/offline), verifikasi berkas, pencatatan dan verifikasi pembayaran 3 tahap dengan penguncian kuota transaksi, penghapusan lunak (soft delete) yang melepas kursi, serta integrasi penuh dasbor statistik dan cetak laporan PDF/Excel (memenuhi skenario pengujian kotak hitam BB-09, BB-10, BB-11, dan BB-12)."

## Clarifications

### Session 2026-12-16

- Q: Apakah akun Kepsek tetap murni hanya-baca, atau perlu hak tulis khusus untuk menyetujui status `diterima` dan menetapkan kelas? → A: Kepsek hanya-baca untuk operasional, tetapi tetap memegang satu aksi tulis: mengubah status menjadi `diterima` dan menetapkan kelas (Konstitusi V.3 dipertahankan penuh); seluruh aksi tulis lain ditolak `403`.
- Q: Apakah pencatatan pembayaran dan verifikasi status pendaftaran dilakukan sebagai dua langkah terpisah, atau satu langkah yang langsung memotong kursi? → A: Dua langkah hanya untuk `pembayaran_1` (catat baris pembayaran, lalu aksi verifikasi yang mengubah `status_pendaftaran` menjadi `terverifikasi` dan memotong kursi); `cicilan_2` dan `pelunasan` hanya dicatat dan tidak mengubah status pendaftaran maupun kursi.
- Q: Apakah Admin TU dapat menolak pendaftar dengan status `ditolak`, atau penarikan pendaftar hanya lewat hapus lunak? → A: Admin TU dapat menolak pendaftar (`ditolak` + alasan wajib) dan kursi dilepas bila sempat terpakai, dalam satu transaksi; riwayat pembayaran tetap tersimpan.
- Q: Angka "total penerimaan pembayaran" di dasbor dihitung dari semua baris `pembayaran_ppdb`, atau hanya baris milik pendaftar `terverifikasi`/`diterima`? → A: Dua angka sekaligus — "total diterima" (semua baris `pembayaran_ppdb` tahun ajaran aktif) dan "total terverifikasi" (hanya baris milik pendaftar `terverifikasi`/`diterima`).
- Q: Apakah daftar pendaftar admin perlu opsi menampilkan pendaftar terhapus lunak, atau data terhapus harus tidak dapat diakses dari antarmuka? → A: Tidak ada opsi tampil-terhapus dan tidak ada fitur pulihkan (restore); daftar, pencarian, filter, dan ekspor selalu mengabaikan pendaftar dengan `deleted_at` terisi.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Pendaftar Management & Offline Entry (Priority: P1)

Admin TU mengelola seluruh data pendaftar: mencari dan menyaring daftar, melihat rincian lengkap (data anak, orang tua, riwayat pembayaran), menambah pendaftaran jalur luring untuk wali murid yang datang langsung, mengubah data, dan memindahkan kelas A <-> B dengan sinkronisasi kursi yang aman.

**Why this priority**: Tanpa manajemen pendaftar, tidak ada objek yang bisa diverifikasi, dibayar, atau dilaporkan. Jalur luring juga wajib untuk wali murid yang tidak mendaftar daring.

**Independent Test**: Login sebagai Admin TU, tambah pendaftar luring dengan data valid, cari dan saring daftar, buka rincian, ubah kelas pendaftar yang sudah menempati kursi, lalu pastikan sisa kursi kelas asal dan tujuan ikut terbarui.

**Acceptance Scenarios**:

1. **Given** Admin TU terautentikasi, **When** membuka halaman daftar pendaftar, **Then** tampil tabel yang dapat dicari dengan nama, nomor pendaftaran, atau NIK dan disaring dengan tahun ajaran, gelombang, kelas (A/B), jalur daftar (`online`/`offline`), status berkas, dan status pendaftaran; filter terpilih dipertahankan pada hasil.
2. **Given** Admin TU membuka rincian satu pendaftar, **When** halaman dimuat, **Then** tampil seluruh data pendaftaran, data orang tua (`orang_tua_siswa`), dan riwayat pembayaran (`pembayaran_ppdb`).
3. **Given** formulir tambah luring, **When** Admin TU mengirim data wali murid dengan nomor WA berformat `+62`, NIK/KK 16 angka, dan tanggal lahir yang berusia minimal 48 bulan per 1 Juli, **Then** pendaftaran tersimpan dengan `jalur_daftar = 'offline'`, nomor WA ternormalisasi, dan nomor pendaftaran unik `PPDB-YYYY-XXXXX`.
4. **Given** NIK anak yang masih aktif pada tahun ajaran yang sama (lintas gelombang), **When** Admin TU mencoba menambah pendaftaran, **Then** sistem menolak dengan pesan validasi dan tidak ada data tersimpan.
5. **Given** pendaftar yang sudah menempati kursi Kelas A, **When** Admin TU memindahkannya ke Kelas B yang masih tersedia, **Then** kursi Kelas A dilepas, kursi Kelas B diambil, dan status buka/tutup kedua kelas terbarui dalam satu transaksi.
6. **Given** pendaftar yang sudah menempati kursi, **When** Admin TU memindahkannya ke kelas yang kursinya habis, **Then** perpindahan ditolak dan kursi asal tetap utuh.

---

### User Story 2 - Berkas & Payment Verification with Seat Locking (Priority: P1)

Admin TU memperbarui status pemeriksaan berkas fisik beserta catatannya, mencatat pembayaran PPDB (3 tahap: `pembayaran_1`, `cicilan_2`, `pelunasan`), dan memverifikasi `pembayaran_1`. Verifikasi `pembayaran_1` mengubah status pendaftaran menjadi `terverifikasi` dan memotong kursi lewat transaksi terkunci baris; `cicilan_2` dan `pelunasan` hanya dicatat sebagai riwayat tanpa mengubah status atau kursi. Admin TU juga dapat menolak pendaftar (`ditolak` + alasan), yang melepas kursi bila sempat terpakai.

**Why this priority**: Inti keputusan penerimaan dan pengamanan kuota. Tanpa ini status pendaftaran tidak pernah berubah dari `menunggu_verifikasi`.

**Independent Test**: Catat `pembayaran_1` Rp100.000 untuk satu pendaftar, tekan verifikasi, lalu cek kursi kelas berkurang satu; catat `cicilan_2` dan pastikan status serta kursi tidak berubah; coba catat kategori pembayaran yang sama dua kali dan pastikan ditolak; isi kelas sampai kursi terakhir, verifikasi pendaftar lain dan pastikan ditolak tanpa melebihi kuota.

**Acceptance Scenarios**:

1. **Given** pendaftar dengan `status_berkas = 'belum_dicek'`, **When** Admin TU memperbarui status berkas menjadi `lengkap` atau `kurang_berkas` dengan catatan kekurangan, **Then** status dan catatan tersimpan dan tampil di rincian pendaftar.
2. **Given** pendaftar tanpa pembayaran, **When** Admin TU mencatat `pembayaran_1` sebesar Rp100.000, **Then** baris `pembayaran_ppdb` tersimpan dengan kategori, tahap, nominal, metode, tanggal bayar, dan pengelola tercatat.
3. **Given** pendaftar sudah memiliki `pembayaran_1`, **When** Admin TU mencatat kategori `pembayaran_1` lagi, **Then** sistem menolak (indeks unik gabungan `(pendaftaran_id, kategori_pembayaran)`).
4. **Given** `pembayaran_1` tercatat, **When** Admin TU menekan verifikasi sehingga status pendaftaran menjadi `terverifikasi`, **Then** satu kursi kelas target terpakai lewat transaksi terkunci dan `sisa kuota` berkurang satu.

5. **Given** pendaftar sudah menempati kursi setelah `pembayaran_1` terverifikasi, **When** Admin TU mencatat `cicilan_2` atau `pelunasan`, **Then** baris pembayaran tersimpan sebagai riwayat sementara `status_pendaftaran` dan jumlah kursi terpakai tidak berubah.
6. **Given** kelas target dengan kursi tersisa tepat 1, **When** dua permintaan verifikasi berjalan berurutan untuk kelas yang sama, **Then** yang pertama berhasil dan yang kedua ditolak dengan pesan kuota penuh; jumlah kursi terpakai tidak pernah melebihi kuota.
7. **Given** pembayaran `pembayaran_1` Rp100.000 sudah lunas, **When** Admin TU mencatat `cicilan_2` dengan nominal melebihi sisa tagihan, **Then** sistem menolak; `pelunasan` wajib tepat sama dengan sisa tagihan; pembayaran keempat ditolak.
8. **Given** pendaftar berstatus `terverifikasi` yang sudah menempati kursi, **When** Admin TU menolaknya dengan alasan wajib, **Then** `status_pendaftaran` menjadi `ditolak`, alasan tersimpan, kursi dilepas lewat `releaseSeat()` dalam transaksi yang sama, dan riwayat pembayaran tetap utuh.

---

### User Story 3 - Soft Delete with Seat Release (Priority: P2)

Admin TU menghapus lunak pendaftar. Jika pendaftar menempati kursi, kursi otomatis dilepas dalam transaksi yang sama. NIK anak dapat dipakai mendaftar ulang setelahnya.

**Why this priority**: Penarikan pendaftar harus membuka kursi kembali tanpa menghapus riwayat pembayaran, dan membebaskan NIK untuk daftar ulang.

**Independent Test**: Verifikasi satu pendaftar sampai menempati kursi, hapus lunak, lalu cek `deleted_at` terisi, `is_active` NULL, kursi bertambah satu, dan NIK yang sama dapat didaftarkan lagi.

**Acceptance Scenarios**:

1. **Given** pendaftar aktif, **When** Admin TU menghapus lunak, **Then** `deleted_at` terisi, `is_active` menjadi NULL, dan pendaftar hilang dari daftar default.
2. **Given** pendaftar yang menempati kursi (`terverifikasi`/`diterima`), **When** dihapus lunak, **Then** `releaseSeat()` dipanggil dalam transaksi yang sama, kursi bertambah satu, dan status buka/tutup kelas terbarui.
3. **Given** pendaftar yang sudah dihapus lunak, **When** wali murid mendaftar lagi dengan NIK anak yang sama pada tahun ajaran yang sama, **Then** pendaftaran baru diterima tanpa galat indeks unik.
4. **Given** pendaftar yang sudah dihapus lunak, **When** dicari lewat halaman cek status publik atau daftar admin, **Then** tidak ditampilkan dan dijawab "Data tidak ditemukan".

---

### User Story 4 - Statistics Dashboard, Kepsek Read-Only Access & Report Exports (Priority: P2)

Admin TU dan Kepsek melihat dasbor statistik tahun ajaran aktif dan mengunduh laporan PDF/Excel. Kepsek hanya dapat membaca operasional; satu-satunya aksi tulisnya adalah menyetujui `diterima` dan menetapkan kelas, sedangkan seluruh aksi tulis operasional lainnya ditolak 403.

**Why this priority**: Memberi kepala sekolah visibilitas penuh tanpa hak mengubah data, dan menyediakan keluaran laporan wajib (Konstitusi VI).

**Independent Test**: Login sebagai Kepsek, buka dasbor, daftar, rincian, unduh PDF formulir dan Excel rekap, setujui satu pendaftar menjadi `diterima`; lalu coba akses tambah/ubah/verifikasi berkas/catat pembayaran/hapus lunak/perpindahan kelas dan pastikan 403.

**Acceptance Scenarios**:

1. **Given** tahun ajaran aktif dengan data pendaftar, **When** Admin TU atau Kepsek membuka dasbor, **Then** tampil total pendaftar, rincian per gelombang (Gelombang 1-3), sisa kuota Kelas A dan Kelas B, rekap status berkas dan status pendaftaran, serta dua angka keuangan: "total diterima" (semua baris `pembayaran_ppdb`) dan "total terverifikasi" (hanya baris milik pendaftar `terverifikasi`/`diterima`).
2. **Given** daftar pendaftar dengan filter terpilih, **When** menekan ekspor PDF, **Then** terunduh PDF lanskap berisi baris sesuai filter; ekspor Excel menghasilkan berkas `.xlsx` dengan isi yang sama.
3. **Given** rincian satu pendaftar, **When** menekan unduh formulir, **Then** terunduh PDF tepat 1 halaman A4 berisi data pendaftar dan orang tua.
4. **Given** akun Kepsek, **When** mengakses URL tambah, ubah, verifikasi berkas, catat/verifikasi pembayaran, hapus lunak, atau perpindahan kelas (baik lewat menu maupun langsung), **Then** selalu dijawab `403`; satu-satunya aksi tulis yang diizinkan adalah mengubah status menjadi `diterima` dan menetapkan kelas.
5. **Given** akun Kepsek, **When** membuka dasbor, daftar, rincian, rekap pembayaran, mengunduh laporan, dan menyetujui pendaftar menjadi `diterima`, **Then** semua diizinkan tanpa aksi tulis operasional lain yang tampil.

---

### Edge Cases

- Verifikasi dilakukan saat pendaftar sudah menempati kursi (status naik `terverifikasi` -> `diterima`): kursi TIDAK boleh terpotong dua kali.
- Verifikasi `pembayaran_1` saat pendaftar sudah menempati kursi: status tetap `terverifikasi`, kursi tidak dipotong ulang.
- Pencatatan `cicilan_2`/`pelunasan` untuk pendaftar yang belum menempati kursi: baris pembayaran tersimpan, kursi dan `status_pendaftaran` tidak berubah (kursi hanya terpotong lewat verifikasi `pembayaran_1`).
- Perpindahan kelas pendaftar yang sudah menempati kursi ke kelas penuh: transaksi dibatalkan seluruhnya; status dan kursi asal tidak berubah.
- Pembayaran dengan nominal 0 atau negatif: ditolak validasi.
- `cicilan_2` melebihi sisa tagihan, `pelunasan` tidak sama dengan sisa tagihan, atau pembayaran keempat: ditolak.
- Hapus lunak pendaftar yang belum membayar: tidak memanggil `releaseSeat()`; `is_active` tetap NULL.
- Menolak pendaftar tanpa alasan: ditolak validasi; alasan wajib.
- Menolak pendaftar yang belum menempati kursi: `ditolak` tersimpan tanpa memanggil `releaseSeat()`.
- Menolak pendaftar yang sudah berstatus `ditolak`: permintaan kedua ditolak tanpa melepas kursi dua kali (kursi tidak pernah bertambah melebihi kuota).
- Hapus lunak ganda pada pendaftar yang sama: permintaan kedua dijawab "data tidak ditemukan" (sudah tidak terlihat).
- Tidak ada filter atau tombol pemulihan pendaftar terhapus; seluruh statistik dasbor dan ekspor mengabaikan baris ber-`deleted_at`.
- Ekspor saat tahun ajaran aktif tidak memiliki data: tetap menghasilkan berkas valid dengan header kolom dan tanpa baris data.
- Dua permintaan verifikasi bersamaan pada kursi terakhir: hanya satu yang sukses, satunya menerima pesan kuota penuh; tidak ada kursi negatif.
- Unduh formulir PDF untuk pendaftaran milik tahun ajaran lain atau yang sudah dihapus lunak: ditolak 404.
- Kepsek mengakses rute tulis dengan metode selain GET langsung (POST/PUT/PATCH/DELETE): ditolak 403, KECUALI rute aksi tulis satu-satunya (ubah status menjadi `diterima` + tetapkan kelas).

## Requirements *(mandatory)*

### Functional Requirements

**Manajemen pendaftar**

- **FR-001**: Sistem MUST menyediakan halaman daftar pendaftar untuk Admin TU dengan pencarian nama, nomor pendaftaran, dan NIK, serta penyaringan tahun ajaran, gelombang, kelas, jalur daftar, status berkas, dan status pendaftaran.
- **FR-002**: Sistem MUST menyediakan halaman rincian pendaftar yang menampilkan data pendaftaran, data orang tua, dan riwayat pembayaran.
- **FR-003**: Sistem MUST mengizinkan Admin TU menambah pendaftaran jalur luring dengan aturan validasi identik dengan pendaftaran daring: normalisasi nomor WA, NIK/KK tepat 16 angka, usia minimal 48 bulan per 1 Juli tanpa batas atas, dan penolakan NIK aktif ganda lintas gelombang pada tahun ajaran yang sama.
- **FR-004**: Sistem MUST mengizinkan Admin TU mengubah data pendaftar dan memindahkan kelas A <-> B; bila pendaftar sudah menempati kursi, pemindahan MUST melepas kursi asal dan mengambil kursi tujuan dalam satu transaksi, dan MUST ditolak bila kursi tujuan habis.

**Verifikasi berkas & pembayaran**

- **FR-005**: Sistem MUST mengizinkan Admin TU memperbarui `status_berkas` dan catatan kekurangan berkas.
- **FR-006**: Sistem MUST mengizinkan pencatatan pembayaran pada `pembayaran_ppdb` dengan kategori `pembayaran_1`, `cicilan_2`, `pelunasan`, menyimpan tahap, nominal, metode bayar, tanggal bayar, catatan, dan pengguna pengelola, serta MUST menolak kategori yang sama untuk pendaftar yang sama (indeks unik gabungan). Pencatatan dan verifikasi adalah dua aksi terpisah: hanya verifikasi `pembayaran_1` yang mengubah `status_pendaftaran` menjadi `terverifikasi` dan memotong kursi; `cicilan_2` dan `pelunasan` hanya menambah riwayat pembayaran tanpa mengubah status maupun kursi.
- **FR-007**: Sistem MUST menerapkan rincian biaya RA Daarussalam: total Rp1.300.000, `pembayaran_1` minimal Rp100.000, `cicilan_2` tidak melebihi sisa, `pelunasan` tepat sama dengan sisa, dan percobaan pembayaran keempat ditolak.
- **FR-008**: Sistem MUST memotong kursi (`takeSeat()`) dalam transaksi terkunci baris hanya ketika verifikasi `pembayaran_1` mengubah status menjadi `terverifikasi`, atau ketika Kepsek menyetujui `diterima` untuk pendaftar yang belum menempati kursi, dan MUST menolak dengan pesan kuota penuh bila kursi kelas target habis; pencatatan `cicilan_2`/`pelunasan` MUST NOT memotong kursi, dan kursi MUST NOT pernah terpotong dua kali untuk pendaftar yang sama.
- **FR-009**: Sistem MUST mencatat pengelola verifikasi (`user_id`/`verifikator`) dan waktu verifikasi pada catatan pembayaran/pendaftaran.

**Hapus lunak**

- **FR-010**: Sistem MUST mendukung hapus lunak pendaftar: `deleted_at` terisi dan `is_active` menjadi NULL. Pendaftar terlunak MUST tidak pernah muncul di daftar, hasil pencarian, filter, dasbor, maupun ekspor, dan MUST NOT tersedia aksi pulihkan (restore) di antarmuka.
- **FR-011**: Bila pendaftar yang dihapus lunak menempati kursi, sistem MUST memanggil `releaseSeat()` dalam transaksi yang sama dan menyinkronkan status buka/tutup kelas.
- **FR-012**: NIK anak dari pendaftar yang sudah dihapus lunak MUST dapat dipakai mendaftar ulang pada tahun ajaran yang sama.

**Dasbor, akses, dan pelaporan**

- **FR-013**: Dasbor Admin TU dan Kepsek MUST menampilkan statistik tahun ajaran aktif: total pendaftar, per gelombang 1-3, sisa kuota A/B, rekap status berkas/pendaftaran, serta dua angka keuangan — "total diterima" (jumlah nominal seluruh baris `pembayaran_ppdb` tahun ajaran aktif) dan "total terverifikasi" (jumlah nominal baris pembayaran milik pendaftar berstatus `terverifikasi`/`diterima`).
- **FR-014**: Sistem MUST menyediakan unduh formulir pendaftaran per siswa sebagai PDF tepat 1 halaman A4, ekspor rekap daftar pendaftar sebagai PDF lanskap dan Excel `.xlsx`, serta ekspor rekap pembayaran sebagai PDF dan Excel, menghormati filter yang dipilih.
- **FR-015**: Sistem MUST menegakkan otorisasi berbasis Policy/Gate: akun `kepsek` hanya boleh membaca dasbor, daftar, rincian, rekap pembayaran, dan mengunduh laporan, PLUS satu aksi tulis, yaitu mengubah `status_pendaftaran` menjadi `diterima` dan menetapkan kelas (Konstitusi V.3); seluruh aksi tulis lain (tambah, ubah, verifikasi berkas, catat/verifikasi pembayaran, hapus lunak, perpindahan kelas, tolak pendaftaran) MUST dijawab `403`.
- **FR-016**: Sistem MUST mengizinkan Admin TU menolak pendaftar dengan menetapkan `status_pendaftaran = 'ditolak'` beserta alasan wajib; bila pendaftar menempati kursi (`terverifikasi`/`diterima`), kursi MUST dilepas lewat `releaseSeat()` dalam transaksi yang sama, dan baris `pembayaran_ppdb` MUST tetap tersimpan sebagai riwayat (tidak dihapus).

### Key Entities *(include if feature involves data)*

- **PendaftaranSiswa**: Data anak yang mendaftar (identitas, NIK/KK, kelas, gelombang, jalur daftar, status berkas, status pendaftaran, penanda hapus lunak `is_active`/`deleted_at`).
- **OrangTuaSiswa**: Data ayah/ibu/wali untuk satu pendaftaran (nama, NIK, pekerjaan, nomor WA).
- **PembayaranPpdb**: Baris pembayaran per pendaftar (kategori, tahap ke-, nominal, metode, tanggal bayar, catatan, pengelola).
- **TahunAjaran**: Tahun ajaran aktif, kuota Kelas A/B, status buka/tutup kelas.
- **GelombangPpdb**: Gelombang pendaftaran milik satu tahun ajaran.
- **User**: Akun Admin TU (`admin`) dan Kepala Sekolah (`kepsek`).

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: Admin TU dapat menambah satu pendaftar luring lengkap dan melihatnya di daftar dalam sekali alur tanpa galat validasi yang salah.
- **SC-002**: Daftar pendaftar dapat dicari dan disaring dengan kombinasi filter apa pun dan hasilnya selalu konsisten dengan data tersimpan.
- **SC-003**: Pencatatan kategori pembayaran ganda 100% ditolak; total nominal tercatat tidak pernah melebihi Rp1.300.000 per pendaftar.
- **SC-004**: Jumlah kursi terpakai tidak pernah melebihi kuota, termasuk pada permintaan verifikasi beruntun untuk kursi terakhir (0 kelebihan).
- **SC-005**: Setelah hapus lunak pendaftar yang menempati kursi, sisa kursi bertambah tepat satu dan NIK yang sama dapat mendaftar ulang.
- **SC-006**: Dasbor menampilkan 6 kelompok statistik yang diminta (termasuk "total diterima" dan "total terverifikasi" sebagai dua angka terpisah) dan nilainya sama dengan data tersimpan pada saat halaman dibuka.
- **SC-007**: Setiap upaya Kepsek melakukan aksi tulis operasional dijawab `403` (100% ditolak), sementara semua halaman baca, unduhan laporan, dan satu aksi tulis `diterima` + penetapan kelas berhasil.
- **SC-008**: PDF formulir pendaftaran tepat 1 halaman A4; ekspor daftar PDF lanskap dan Excel `.xlsx` terunduh dan isinya cocok dengan filter yang dipilih.
- **SC-009**: Empat skenario uji kotak hitam BB-09, BB-10, BB-11, dan BB-12 tercakup otomatis dan lulus.

## Assumptions

- Fitur 1 (fondasi 12 tabel, autentikasi, peran `admin`/`kepsek`) dan Fitur 2 (layanan `QuotaService`, `PdfExportService`, `ExcelExportService`, `ExportController`) sudah tersedia dan dipakai ulang, bukan diduplikasi.
- Tepat 12 tabel inti dipertahankan; Fitur 4 tidak menambah tabel atau file migrasi baru (Konstitusi II). Penyesuaian kolom bila perlu dilakukan lewat edit migrasi yang ada.
- Seluruh tampilan baru berada di `resources/views/admin/`; `resources/views/public/` tidak disentuh (Konstitusi I).
- Pembayaran dicatat manual oleh Admin TU setelah menerima uang tunai/transfer; tidak ada gateway pembayaran daring pada tahap ini.
- `pembayaran_ppdb` tidak memiliki kolom status terpisah; verifikasi pembayaran direpresentasikan oleh perubahan `status_pendaftaran` pada pendaftaran plus baris pembayaran yang tersimpan (sesuai skema 12 tabel).
- Saat `pembayaran_1` pertama dicatat dan diverifikasi, kursi langsung terpotong walaupun berkas fisik belum lengkap (Konstitusi IV.5).
- Angka keuangan dasbor terdiri dari "total diterima" = jumlah nominal seluruh baris `pembayaran_ppdb` tahun ajaran aktif, dan "total terverifikasi" = jumlah nominal baris pembayaran milik pendaftar `terverifikasi`/`diterima`; keduanya dihitung saat halaman dibuka tanpa cache.
- Pembatasan jumlah permintaan (rate limit) publik tetap hanya pada rute publik; rute admin dilindungi autentikasi dan otorisasi peran.
