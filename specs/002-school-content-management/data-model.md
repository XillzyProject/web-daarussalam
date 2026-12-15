# Data Model: Fitur 2

## Entitas

### TahunAjaran
- id, nama_tahun unique, kuota_kelas_a default 25, kuota_kelas_b default 55, total_biaya default 1300000, is_active default false, kelas_a_buka default true, kelas_b_buka default true, timestamps.
- Relasi: hasMany GelombangPpdb, hasMany PendaftaranSiswa.
- Status kelas dihitung ulang, tidak disalin sebagai jumlah siswa.

### GelombangPpdb
- id, tahun_ajaran_id (cascade delete), nama_gelombang, nomor_gelombang, tanggal_mulai, tanggal_selesai, status_buka default false, timestamps.
- Relasi: belongsTo TahunAjaran, hasMany PendaftaranSiswa.

### CMS
- ProfilSekolah: satu baris, field identitas sekolah, visi, misi, sejarah, kontak, jam operasional.
- KurikulumMateri: kategori enum, judul, deskripsi, jadwal_atau_usia, urutan, is_active.
- Fasilitas: nama_fasilitas, deskripsi, kondisi default baik, foto_path nullable.
- Guru: nama_lengkap, jabatan, pendidikan_terakhir, tugas_kelas, urutan, foto_path.
- BeritaAgenda: jenis enum, judul, slug unique, ringkasan, isi_konten, tanggal_kegiatan, gambar_path, is_published, user_id nullable.
- PrestasiSiswa: nama_kegiatan, tingkat, peringkat, tahun, nama_peraih, deskripsi, foto_path.

## Aturan

- Upload: mimes jpg,jpeg,png,webp, maks 2048 KB, disk public, nama unik.
- Hapus berkas lama setelah commit atau kompensasi jika gagal.
- Tahun aktif tunggal.
- Gelombang 1–3 urutan tanpa irisan inklusif.
- Tahun aktif atau beriwayat pendaftaran tidak dapat dihapus.
- QuotaService: active = status_pendaftaran in (terverifikasi,diterima) dan deleted_at null.
- Validasi: kuota baru >= active. Status kelas true jika kuota > active.
- Locking: SELECT ... FOR UPDATE pada tahun_ajaran sebelum hitung, validasi, update.
