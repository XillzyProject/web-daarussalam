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
        Schema::create('kurikulum_materi', function (Blueprint $table) {
            $table->id();
            $table->enum('kategori', ['kurikulum', 'program_harian', 'ekstrakurikuler']);
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->string('jadwal_atau_usia', 255)->nullable();
            $table->integer('urutan')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kurikulum_materi');
    }
};