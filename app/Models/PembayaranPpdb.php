<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PembayaranPpdb extends Model
{
    use HasFactory;

    protected $table = 'pembayaran_ppdb';
    protected $fillable = [
        'pendaftaran_id',
        'user_id',
        'kategori_pembayaran',
        'tahap_ke',
        'nominal',
        'metode_bayar',
        'tanggal_bayar',
        'catatan',
    ];

    protected $casts = [
        'tahap_ke' => 'integer',
        'nominal' => 'integer',
        'tanggal_bayar' => 'date',
    ];

    public function pendaftaran()
    {
        return $this->belongsTo(PendaftaranSiswa::class, 'pendaftaran_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}