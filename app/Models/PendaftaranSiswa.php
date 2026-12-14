<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PendaftaranSiswa extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pendaftaran_siswa';
    protected $fillable = [
        'no_pendaftaran',
        'tahun_ajaran_id',
        'gelombang_id',
        'jalur_daftar',
        'kelompok_belajar',
        'ukuran_seragam',
        'nama_lengkap',
        'nama_panggilan',
        'nik_anak',
        'no_akta_lahir',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'anak_ke',
        'jumlah_saudara',
        'alamat_lengkap',
        'status_berkas',
        'catatan_kekurangan',
        'status_pendaftaran',
        'verified_by',
        'approved_by',
        'is_active',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'anak_ke' => 'integer',
        'jumlah_saudara' => 'integer',
        'is_active' => 'boolean',
        'verified_by' => 'integer',
        'approved_by' => 'integer',
    ];

    protected $dates = ['deleted_at'];

    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_id');
    }

    public function gelombang()
    {
        return $this->belongsTo(GelombangPpdb::class, 'gelombang_id');
    }

    public function orangTua()
    {
        return $this->hasOne(OrangTuaSiswa::class, 'pendaftaran_id');
    }

    public function pembayaran()
    {
        return $this->hasMany(PembayaranPpdb::class, 'pendaftaran_id');
    }

    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }

    public function getRouteKeyName(): string
    {
        return 'no_pendaftaran';
    }
}