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
        Schema::create('pembayaran_ppdb', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftaran_id')->constrained('pendaftaran_siswa')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->enum('kategori_pembayaran', ['pembayaran_1', 'cicilan_2', 'pelunasan']);
            $table->unsignedTinyInteger('tahap_ke');
            $table->bigInteger('nominal');
            $table->enum('metode_bayar', ['tunai', 'transfer']);
            $table->date('tanggal_bayar');
            $table->text('catatan')->nullable();
            $table->timestamps();

            // Composite unique index: pendaftaran_id + kategori_pembayaran
            $table->unique(['pendaftaran_id', 'kategori_pembayaran'], 'pembayaran_ppdb_pendaftaran_kategori_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayaran_ppdb');
    }
};