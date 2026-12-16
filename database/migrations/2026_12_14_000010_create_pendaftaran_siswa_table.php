<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pendaftaran_siswa', function (Blueprint $table) {
            $table->id();
            $table->string('no_pendaftaran', 30)->unique();
            $table->foreignId('tahun_ajaran_id')->constrained('tahun_ajaran')->restrictOnDelete();
            $table->foreignId('gelombang_id')->constrained('gelombang_ppdb')->restrictOnDelete();
            $table->enum('jalur_daftar', ['online', 'offline']);
            $table->enum('kelompok_belajar', ['A', 'B']);
            $table->enum('ukuran_seragam', ['S', 'M', 'L', 'XL']);
            $table->string('nama_lengkap');
            $table->string('nama_panggilan', 100)->nullable();
            $table->char('nik_anak', 16);
            $table->string('no_akta_lahir', 50)->nullable();
            $table->string('tempat_lahir', 100)->nullable();
            $table->date('tanggal_lahir');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->unsignedTinyInteger('anak_ke')->nullable();
            $table->unsignedTinyInteger('jumlah_saudara')->nullable();
            $table->text('alamat_lengkap');
            $table->enum('status_berkas', ['belum_dicek', 'kurang_berkas', 'lengkap'])->default('belum_dicek');
            $table->text('catatan_kekurangan')->nullable();
            $table->text('alasan_penolakan')->nullable();
            $table->enum('status_pendaftaran', ['menunggu_verifikasi', 'terverifikasi', 'diterima', 'ditolak'])->default('menunggu_verifikasi');
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            // is_active PRIMARY soft-delete sentinel: 1 = live, NULL = soft-deleted.
            // NULL (not 0) keeps the composite unique index permissive: MySQL treats
            // NULLs as distinct, so several historical rows for the same NIK never collide.
            $table->unsignedTinyInteger('is_active')->nullable()->default(1);
            $table->timestamps();
            $table->softDeletes();

            // Composite unique index: nik_anak + tahun_ajaran_id + is_active
            $table->unique(['nik_anak', 'tahun_ajaran_id', 'is_active'], 'pendaftaran_siswa_nik_tahun_active_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pendaftaran_siswa');
    }
};