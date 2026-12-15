<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TahunAjaran extends Model
{
    use HasFactory;

    protected $table = 'tahun_ajaran';
    protected $fillable = [
        'nama_tahun',
        'kuota_kelas_a',
        'kuota_kelas_b',
        'total_biaya',
        'is_active',
        'kelas_a_buka',
        'kelas_b_buka',
    ];

    protected $casts = [
        'kuota_kelas_a' => 'integer',
        'kuota_kelas_b' => 'integer',
        'total_biaya' => 'integer',
        'is_active' => 'boolean',
        'kelas_a_buka' => 'boolean',
        'kelas_b_buka' => 'boolean',
    ];

    public function gelombang()
    {
        return $this->hasMany(GelombangPpdb::class, 'tahun_ajaran_id');
    }

    public function pendaftaran()
    {
        return $this->hasMany(PendaftaranSiswa::class, 'tahun_ajaran_id');
    }
}