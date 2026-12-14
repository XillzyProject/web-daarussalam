<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrestasiSiswa extends Model
{
    use HasFactory;

    protected $table = 'prestasi_siswa';
    protected $fillable = [
        'nama_kegiatan',
        'tingkat',
        'peringkat',
        'tahun',
        'nama_peraih',
        'deskripsi',
        'foto_path',
    ];

    protected $casts = [
        'tahun' => 'integer',
    ];
}