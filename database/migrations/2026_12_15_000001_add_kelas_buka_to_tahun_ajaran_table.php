<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tahun_ajaran', function (Blueprint $table) {
            $table->boolean('kelas_a_buka')->default(true)->after('is_active');
            $table->boolean('kelas_b_buka')->default(true)->after('kelas_a_buka');
        });
    }

    public function down(): void
    {
        Schema::table('tahun_ajaran', function (Blueprint $table) {
            $table->dropColumn(['kelas_a_buka', 'kelas_b_buka']);
        });
    }
};
