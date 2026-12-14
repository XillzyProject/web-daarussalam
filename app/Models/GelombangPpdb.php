<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GelombangPpdb extends Model
{
    use HasFactory;

    protected $table = 'gelombang_ppdb';
    protected $fillable = [
        'tahun_ajaran_id',
        'nama_gelombang',
        'nomor_gelombang',
        'tanggal_mulai',
        'tanggal_selesai',
        'status_buka',
    ];

    protected $casts = [
        'nomor_gelombang' => 'integer',
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'status_buka' => 'boolean',
    ];

    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_id');
    }

    public function pendaftaran()
    {
        return $this->hasMany(PendaftaranSiswa::class, 'gelombang_id');
    }
}